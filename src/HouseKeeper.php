<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid;

use KeilielOliveira\AutoMaid\Errors\HouseKeeperError;
use KeilielOliveira\AutoMaid\Storage\Repository;
use KeilielOliveira\AutoMaid\ValueObject\ArgSchema;

class HouseKeeper {
    private Repository $repository;

    /** @var array<class-string|non-empty-string> */
    private array $objectsStack = [];

    public function __construct() {
        $this->repository = new Repository();
    }

    /**
     * Define um conjunto de argumentos padrão para a função ou classe passada.
     *
     * @param class-string|non-empty-string  $classOrFunction nome da classe ou função que irá receber os argumentos padrão
     * @param array<non-empty-string, mixed> $args            os argumentos padrão que serão salvos
     */
    public function setDefaultArgsTo( string $classOrFunction, array $args ): void {
        $this->repository->setInDefaultArgs( $classOrFunction, $args );
    }

    /**
     * Define um conjunto de argumentos gerais que qualquer classe ou função poderão usar.
     *
     * @param array<non-empty-string, mixed> $args argumentos gerais a serem salvos
     */
    public function setGeneralArgs( array $args ): void {
        $this->repository->setInGeneralArgs( $args );
    }

    /**
     * Remove um argumento geral especificado.
     *
     * @param non-empty-string $arg nome do argumento geral a ser removido
     */
    public function removeGeneralArg( string $arg ): void {
        $this->repository->removeFromGeneralArgs( $arg );
    }

    /**
     * Conecta uma interface a uma classe, que será usada quando o tipo do argumento for essa interface.
     *
     * @param class-string $interface
     * @param class-string $class
     */
    public function bind( string $interface, string $class ): void {
        $this->repository->setInBindings( $interface, $class );
    }

    /**
     * @internal
     */
    public function setInstance( object $object ): void {
        $this->repository->setInInstances( $object );
    }

    /**
     * @internal
     *
     * @template T of object
     *
     * @param class-string<T> $class
     *
     * @return array{response?: T, found: bool}
     */
    public function getInstance( string $class ): array {
        return $this->repository->findInInstances( $class );
    }

    /**
     * @internal
     *
     * @param class-string $class
     */
    public function removeInstance( string $class ): void {
        $this->repository->removeFromInstances( $class );
    }

    /**
     * @internal
     *
     * @param non-empty-string $classOrFunction
     */
    public function findArg( string $classOrFunction, ArgSchema $schema ): mixed {
        $methods = ['tryDefaultArgs', 'tryBuiltInstances', 'tryAutoResolveArg', 'tryGeneralArgs'];
        $fails = [];

        $this->validateIsInLoop( $classOrFunction, $schema );
        $this->objectsStack[] = $classOrFunction;

        $schema = $this->tryFindInBindings( $schema );

        foreach ( $methods as $m ) {
            $response = $this->$m( $classOrFunction, $schema );

            if ( $response['found'] && isset( $response['response'] ) ) {
                array_pop( $this->objectsStack );

                return $response['response'];
            }
        }
        array_pop( $this->objectsStack );

        throw new HouseKeeperError( sprintf( 'Argumento "%s" não encontrado, e impossível auto resolver.', $schema->name ), $fails );
    }

    private function validateIsInLoop( string $class, ArgSchema $schema ): void {
        foreach ( $schema->type as $type ) {
            if ( in_array( $type, $this->objectsStack ) ) {
                throw new HouseKeeperError( sprintf( 'Loop detectado nas dependências da classe "%s", argumento "$%s".', $class, $schema->name ), [], true );
            }
        }
    }

    private function tryFindInBindings( ArgSchema $schema ): ArgSchema {
        $schemaTypes = [];

        foreach ( $schema->type as $type ) {
            if ( interface_exists( $type ) ) {
                $response = $this->repository->findInBindings( $type );

                if ( $response['found'] && isset( $response['response'] ) ) {
                    $schemaTypes[] = $response['response'];
                }
            } else {
                $schemaTypes[] = $type;
            }
        }

        return new ArgSchema( $schema->name, $schemaTypes, $schema->isOptional );
    }

    /**
     * @return array{response?: mixed, found: bool}
     */
    private function tryDefaultArgs( string $classOrFunction, ArgSchema $schema ): array {
        return $this->repository->findInDefaultArgs( $classOrFunction, $schema->name );
    }

    /**
     * @return array{response?: mixed, found: bool}
     */
    private function tryBuiltInstances( string $classOrFunction, ArgSchema $schema ): array {
        $fails = [];

        foreach ( $schema->type as $type ) {
            if ( class_exists( $type ) ) {
                return $this->repository->findInInstances( $type );
            }
        }

        return [
            'found' => false,
        ];
    }

    /**
     * @return array{response?: mixed, found: bool}
     */
    private function tryAutoResolveArg( string $classOrFunction, ArgSchema $schema ): array {
        $fails = [];

        foreach ( $schema->type as $type ) {
            if ( class_exists( $type ) ) {
                $object = ( new Maid( $this ) )->new( $type );

                return [
                    'response' => $object,
                    'found' => true,
                ];
            }
        }

        return [
            'found' => false,
        ];
    }

    /**
     * @return array{response?: mixed, found: bool}
     */
    private function tryGeneralArgs( string $classOrFunction, ArgSchema $schema ): array {
        return $this->repository->findInGeneralArgs( $schema->name );
    }
}
