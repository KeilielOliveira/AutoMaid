<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid;

use KeilielOliveira\AutoMaid\Analysis\ArgsAnalysis;
use KeilielOliveira\AutoMaid\Errors\AutoMaidError;
use KeilielOliveira\AutoMaid\Errors\HouseKeeperError;
use KeilielOliveira\AutoMaid\Errors\MaidError;
use KeilielOliveira\AutoMaid\Factories\ArgsFactory;
use KeilielOliveira\AutoMaid\Validations\GeneralValidations;
use KeilielOliveira\AutoMaid\ValueObject\ErrorTemplate;

/**
 * Gerencia a injeção de dependências automatica em classes e funções.
 */
class Maid {
    private GeneralValidations $validator;
    private ArgsAnalysis $analyzer;

    /** @var array<non-empty-string, mixed> */
    private array $args = [];

    /**
     * @param HouseKeeper $houseKeeper instância do HouseKeeper usada por essa instância de Maid
     */
    public function __construct( private readonly HouseKeeper $houseKeeper = new HouseKeeper() ) {
        $this->validator = new GeneralValidations();
        $this->analyzer = new ArgsAnalysis();
    }

    /**
     * Define um conjunto de argumentos de prioridade máxima usados para a criação da próxima instância ou execução dá próxima função.
     * Esses argumentos são limpos após o uso, e devem seguir o padrão de nomenclatura de variáveis PHP.
     *
     * @param array<non-empty-string, mixed> $args
     *
     * @throws MaidError para erros no escopo da Maid
     */
    public function use( array $args ): self {
        $error = new ErrorTemplate( MaidError::class, 'Nome de argumento inválido "$%s" por não seguir o padrão de nomes de variáveis PHP.' );
        $this->validator->isValidArgsNames( array_keys( $args ), $error );

        $this->args = $args;

        return $this;
    }

    /**
     * Recupera uma instância da classe ou interface passada, caso não encontre uma, cria uma nova.
     *
     * @template T of object
     *
     * @param class-string<T> $classOrInterface
     *
     * @return T
     *
     * @throws MaidError        para erros no escopo da Maid
     * @throws HouseKeeperError para erros no escopo da HouseKeepe
     * @throws AutoMaidError    para erros gerais
     */
    public function get( string $classOrInterface ): object {
        $class = $this->getClass( $classOrInterface );
        $response = $this->houseKeeper->findInInstances( $class );

        if ( $response->found ) {
            /** @var T $object */
            $object = $response->arg;
        } else {
            $object = $this->new( $classOrInterface );
        }

        $this->args = [];
        $this->houseKeeper->setInInstances( $object );

        return $object;
    }

    /**
     * Cria uma nova instância da classe ou interface passada.
     *
     * @template T of object
     *
     * @param class-string<T> $classOrInterface
     *
     * @return T
     *
     * @throws MaidError        para erros no escopo da Maid
     * @throws HouseKeeperError para erros no escopo da HouseKeepe
     * @throws AutoMaidError    para erros gerais
     */
    public function new( string $classOrInterface ): object {
        $class = $this->getClass( $classOrInterface );

        $schemas = $this->analyzer->analyze( $class );
        $args = ( new ArgsFactory( $this->houseKeeper ) )->findArgs( $class, $schemas, $this->args );

        /** @var T */
        $object = new $class( ...$args );
        $this->houseKeeper->setInInstances( $object );
        $this->args = [];

        return $object;
    }

    /**
     * Executa a função passada e retorna o resultado.
     *
     * @param \Closure|callable-string $function
     *
     * @throws MaidError        para erros no escopo da Maid
     * @throws HouseKeeperError para erros no escopo da HouseKeepe
     * @throws AutoMaidError    para erros gerais
     */
    public function run( string|\Closure $function ): mixed {
        $error = new ErrorTemplate( MaidError::class, 'Função "%s" não encontrada.' );
        $this->validator->hasFunction( $function, $error );

        $schemas = $this->analyzer->analyze( $function );
        $args = ( new ArgsFactory( $this->houseKeeper ) )->findArgs( $function instanceof \Closure ? $function::class : $function, $schemas, $this->args );

        $this->args = [];

        return $function( ...$args );
    }

    /**
     * @return class-string
     */
    private function getClass( string $classOrInterface ): string {
        $error = new ErrorTemplate( MaidError::class, 'Classe ou interface "%s" não encontrada.' );
        $this->validator->hasClassOrInterface( $classOrInterface, $error );

        if ( interface_exists( $classOrInterface ) ) {
            $response = $this->houseKeeper->findInBindings( $classOrInterface );

            if ( !$response->found ) {
                throw new MaidError( sprintf( 'Interface "%s" não possui um bind.', $classOrInterface ) );
            }

            /** @var class-string $classOrInterface */
            $classOrInterface = $response->arg;
        }

        if ( new \ReflectionClass( $classOrInterface )->isAbstract() ) {
            $response = $this->houseKeeper->findInBindings( $classOrInterface );

            if ( !$response->found ) {
                throw new MaidError( sprintf( 'Classe abstrata "%s" não possui um bind.', $classOrInterface ) );
            }

            /** @var class-string $classOrInterface */
            $classOrInterface = $response->arg;
        }

        return $classOrInterface;
    }
}
