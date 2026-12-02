<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid;

use KeilielOliveira\AutoMaid\Errors\HouseKeeperError;
use KeilielOliveira\AutoMaid\Errors\RepositoryError;
use KeilielOliveira\AutoMaid\Storage\Repository;
use KeilielOliveira\AutoMaid\ValueObject\ArgSchema;

class HouseKeeper {
    private Repository $repository;

    public function __construct() {
        $this->repository = new Repository();
    }

    /**
     * @param class-string $class
     * @param mixed[]      $args
     */
    public function setDefaultArgsTo( string $class, array $args ): void {
        $this->repository->setDefaultArgsTo( $class, $args );
    }

    public function setGeneralArg( string $name, mixed $value ): void {
        $this->repository->setInGeneralArgs( $name, $value );
    }

    public function removeGeneralArg( string $name ): void {
        $this->repository->removeFromGeneralArgs( $name );
    }

    public function setInstance( object $object ): void {
        $this->repository->setInstance( $object );
    }

    /**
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
     * @param class-string $class
     */
    public function removeInstance( string $class ): void {
        $this->repository->removeFromBuiltInstances( $class );
    }

    /**
     * @param class-string $class
     */
    public function findArg( string $class, ArgSchema $schema ): mixed {
        $methods = ['tryDefaultArgs', 'tryBuiltInstances', 'tryAutoResolveArg', 'tryGeneralArgs'];
        $errors = '';

        foreach ( $methods as $m ) {
            $result = $this->$m( $class, $schema );

            if ( $result['found'] ) {
                return $result['result'];
            }

            $errors .= is_string( $result['result'] ) ? $result['result'] : 'Erro desconhecido.\n';
        }

        $prev = new RepositoryError( $errors );

        throw new HouseKeeperError( sprintf( 'Argumento "%s" não encontrado, e impossível auto resolver.', $schema->name ), 0, $prev );
    }

    /**
     * @param class-string $class
     *
     * @return array{result: mixed, found: bool}
     */
    private function tryDefaultArgs( string $class, ArgSchema $schema ): array {
        try {
            $name = $schema->name;
            $result = $this->repository->findInDefaultArgs( $class, $name );

            return $this->buildResponse( $result );
        } catch ( RepositoryError $e ) {
            return $this->buildResponse( $e->getMessage(), false );
        }
    }

    /**
     * @return array{result: mixed, found: bool}
     */
    private function tryBuiltInstances( string $class, ArgSchema $schema ): array {
        $errors = '';

        foreach ( $schema->type as $type ) {
            if ( class_exists( $type ) ) {
                try {
                    $result = $this->repository->getInstance( $type );

                    return $this->buildResponse( $result );
                } catch ( RepositoryError $e ) {
                    $errors .= $e->getMessage().'\n';
                }
            }
        }

        return $this->buildResponse( $errors, false );
    }

    /**
     * @return array{result: mixed, found: bool}
     */
    private function tryAutoResolveArg( string $class, ArgSchema $schema ): array {
        $errors = '';

        foreach ( $schema->type as $type ) {
            if ( class_exists( $type ) ) {
                try {
                    $result = ( new Maid( $this ) )->new( $type );

                    return $this->buildResponse( $result );
                } catch ( \Throwable $e ) {
                    $errors .= $e->getMessage().'\n';
                }
            }
        }

        return $this->buildResponse( $errors, false );
    }

    /**
     * @return array{result: mixed, found: bool}
     */
    private function tryGeneralArgs( string $class, ArgSchema $schema ): array {
        try {
            $result = $this->repository->findInGeneralArgs( $schema->name );

            return $this->buildResponse( $result );
        } catch ( RepositoryError $e ) {
            return $this->buildResponse( $e->getMessage(), false );
        }
    }

    /**
     * @return array{result: mixed, found: bool}
     */
    private function buildResponse( mixed $result, bool $found = true ): array {
        return ['result' => $result, 'found' => $found];
    }
}
