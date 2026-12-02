<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid;

use KeilielOliveira\AutoMaid\Errors\HouseKeeperError;
use KeilielOliveira\AutoMaid\Errors\RepositoryError;
use KeilielOliveira\AutoMaid\Storage\Repository;
use KeilielOliveira\AutoMaid\ValueObject\ArgSchema;

class HouseKeeper {
    private Repository $repository;

    /** @var string[] */
    private array $stack = [];

    public function __construct() {
        $this->repository = new Repository();
    }

    /**
     * Define um conjunto de argumentos padrão para a função ou classe passada.
     *
     * @param array<non-empty-string, mixed> $args
     */
    public function setDefaultArgsTo( string $classOrFunction, array $args ): void {
        $this->repository->setDefaultArgsTo( $classOrFunction, $args );
    }

    /**
     * Define um conjunto de argumentos gerais que qualquer classe ou função poderão usar.
     *
     * @param array<non-empty-string, mixed> $args
     */
    public function setGeneralArgs( array $args ): void {
        $this->repository->setInGeneralArgs( $args );
    }

    /**
     * Remove um argumento geral especificado.
     */
    public function removeGeneralArg( string $name ): void {
        $this->repository->removeFromGeneralArgs( $name );
    }

    /**
     * @internal
     */
    public function setInstance( object $object ): void {
        $this->repository->setInstance( $object );
    }

    /**
     * @internal
     *
     * @template T of object
     *
     * @param class-string<T> $class
     *
     * @return T
     */
    public function getInstance( string $class ): object {
        return $this->repository->getInstance( $class );
    }

    /**
     * @internal
     *
     * @param class-string $class
     */
    public function removeInstance( string $class ): void {
        $this->repository->removeFromBuiltInstances( $class );
    }

    /**
     * @internal
     */
    public function findArg( string $classOrFunction, ArgSchema $schema ): mixed {
        $methods = ['tryDefaultArgs', 'tryBuiltInstances', 'tryAutoResolveArg', 'tryGeneralArgs'];
        $fails = [];

        $this->isInLoop( $classOrFunction, $schema );
        $this->stack[] = $classOrFunction;

        foreach ( $methods as $m ) {
            try {
                return $this->$m( $classOrFunction, $schema );
            } catch ( RepositoryError $e ) {
                $fails[] = 'Fail: '.$e->getMessage();
            } catch ( HouseKeeperError $e ) {
                if ( 0 !== $e->getCode() ) {
                    throw $e;
                }

                $fails[] = 'Fail: '.$e->getMessage();
            }
        }

        throw new HouseKeeperError( sprintf( 'Argumento "%s" não encontrado, e impossível auto resolver.', $schema->name ), $fails );
    }

    private function isInLoop( string $class, ArgSchema $schema ): void {
        foreach ( $schema->type as $type ) {
            if ( in_array( $type, $this->stack ) ) {
                throw new HouseKeeperError( sprintf( 'Loop detectado nas dependências da classe "%s".', $class ), [], 1 );
            }
        }
    }

    private function tryDefaultArgs( string $classOrFunction, ArgSchema $schema ): mixed {
        $name = $schema->name;

        return $this->repository->findInDefaultArgs( $classOrFunction, $name );
    }

    private function tryBuiltInstances( string $classOrFunction, ArgSchema $schema ): mixed {
        $fails = null;

        foreach ( $schema->type as $type ) {
            if ( class_exists( $type ) ) {
                try {
                    return $this->repository->getInstance( $type );
                } catch ( RepositoryError $e ) {
                    $class = $e::class;
                    $fails = null === $fails ? $e : new $class( $e->getMessage(), $e->getCode(), $fails );
                }
            }
        }

        throw $fails ?? new HouseKeeperError( sprintf( 'Argumento "%s" não possui um tipo objeto.', $schema->name ) );
    }

    private function tryAutoResolveArg( string $classOrFunction, ArgSchema $schema ): mixed {
        $errors = null;

        foreach ( $schema->type as $type ) {
            if ( class_exists( $type ) ) {
                try {
                    return ( new Maid( $this ) )->new( $type );
                } catch ( \Throwable $e ) {
                    $class = $e::class;
                    $errors = null === $errors ? $e : new $class( $e->getMessage(), $e->getCode(), $errors );
                }
            }
        }

        throw $errors ?? new HouseKeeperError( sprintf( 'Não foi possível auto resolver o argumento "%s".', $schema->name ) );
    }

    private function tryGeneralArgs( string $classOrFunction, ArgSchema $schema ): mixed {
        return $this->repository->findInGeneralArgs( $schema->name );
    }
}
