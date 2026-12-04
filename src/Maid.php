<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid;

use KeilielOliveira\AutoMaid\Analysis\ArgumentsAnalysis;
use KeilielOliveira\AutoMaid\Errors\HouseKeeperError;
use KeilielOliveira\AutoMaid\Errors\MaidError;
use KeilielOliveira\AutoMaid\ValueObject\ArgSchema;

class Maid {
    private ArgumentsAnalysis $analyzer;

    /** @var array<non-empty-string, mixed> */
    private array $args = [];

    /**
     * @param HouseKeeper $houseKeeper instância do HouseKeeper usada por essa instância da Maid
     */
    public function __construct( private readonly HouseKeeper $houseKeeper = new HouseKeeper() ) {
        $this->analyzer = new ArgumentsAnalysis();
    }

    /**
     * Defini um conjunto de argumentos usados na criação do próximo objeto ou execução da próxima função
     * Aplicavel somente ao primeiro nível, sem persistencia.
     *
     * @param array<non-empty-string, mixed> $args argumentos que serão usados
     */
    public function use( array $args ): self {
        foreach ( $args as $argName => $arg ) {
            $this->validateArgName( (string) $argName );
        }
        $this->args = $args;

        return $this;
    }

    /**
     * Recupera uma instância da classe recebida, caso não tenha uma, tenta criar a instância.
     *
     * @template T of object
     *
     * @param class-string<T> $class
     *
     * @return T
     */
    public function get( string $class ): object {
        $this->validateClass( $class );
        $response = $this->houseKeeper->getInstance( $class );

        if ( $response['found'] && isset( $response['response'] ) ) {
            return $response['response'];
        }

        return $this->new( $class );
    }

    /**
     * Cria uma nova instância da classe recebida.
     *
     * @template T of object
     *
     * @param class-string<T> $class
     *
     * @return T
     */
    public function new( string $class ): object {
        $this->validateClass( $class );

        $schemas = $this->analyzer->analyze( $class );
        $args = $this->getArgs( $class, $schemas );

        $this->args = [];
        $object = new $class( ...$args );
        $this->houseKeeper->setInstance( $object );

        return $object;
    }

    /**
     * Executa uma função retornando seu resultado.
     */
    public function run( string|\Closure $function ): mixed {
        $this->validateFunction( $function );

        $schemas = $this->analyzer->analyze( $function );
        $args = $this->getArgs( $function, $schemas );

        $this->args = [];

        return $function( ...$args );
    }

    private function validateClass( string $class ): void {
        if ( !class_exists( $class ) ) {
            throw new MaidError( sprintf( '"%s" não é o nome de uma classe valida.', $class ) );
        }
    }

    /**
     * @phpstan-assert callable $function
     */
    private function validateFunction( string|\Closure $function ): void {
        if ( is_string( $function ) && !function_exists( $function ) ) {
            throw new MaidError( sprintf( 'Função "%s" não encontrada.', $function ) );
        }
    }

    /**
     * @param non-empty-string|\Closure $classOrFunction
     * @param ArgSchema[]               $schemas
     *
     * @return mixed[]
     */
    private function getArgs( string|\Closure $classOrFunction, array $schemas ): array {
        $classOrFunction = $classOrFunction instanceof \Closure ? 'Closure' : $classOrFunction;
        $args = [];

        foreach ( $schemas as $schema ) {
            if ( array_key_exists( $schema->name, $this->args ) ) {
                $arg = $this->args[$schema->name];
            } else {
                try {
                    $arg = $this->houseKeeper->findArg( $classOrFunction, $schema );
                } catch ( HouseKeeperError $e ) {
                    if ( !$schema->isOptional ) {
                        throw $e;
                    }

                    continue;
                }
            }

            $this->validateArgType( $classOrFunction, $arg, $schema );
            $args[$schema->name] = $arg;
        }

        return $args;
    }

    private function validateArgType( string $classOrFunction, mixed $arg, ArgSchema $schema ): void {
        if ( !in_array( 'mixed', $schema->type ) ) {
            foreach ( $schema->type as $type ) {
                if ( class_exists( $type ) && $arg instanceof $type ) {
                    return;
                }

                if ( interface_exists( $type ) && $arg instanceof $type ) {
                    return;
                }

                if ( get_debug_type( $arg ) === $type ) {
                    return;
                }
            }

            $messageArgs = [$schema->name, $classOrFunction, get_debug_type( $arg ), implode( '|', $schema->type )];

            throw new MaidError( sprintf( 'Argumento "$%s" do construtor da classe ou função "%s" possui um tipo invalido "%s", esperava-se um dos seguintes tipos (%s).', ...$messageArgs ) );
        }
    }

    private function validateArgName( string $arg ): void {
        if ( !preg_match( '/^[a-zA-Z][a-zA-Z0-9_]*$/', $arg ) ) {
            throw new MaidError( sprintf( 'Nome de argumento inválido "$%s" passado ao método use().', $arg ) );
        }
    }
}
