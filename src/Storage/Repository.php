<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid\Storage;

use KeilielOliveira\AutoMaid\Errors\RepositoryError;

class Repository {
    /** @var array<string, array<non-empty-string, mixed>> */
    private array $defaultArgsTo = [];

    /** @var array<non-empty-string, mixed> */
    private array $generalArgs = [];

    /** @var array<class-string, object> */
    private array $builtInstances = [];

    /**
     * @param mixed[] $args
     */
    public function setDefaultArgsTo( string $classOrFunction, array $args ): void {
        $this->hasClassOrFunction( $classOrFunction );
        $args = $this->validateArgs( $args );

        $this->defaultArgsTo[$classOrFunction] = $args;
    }

    public function findInDefaultArgs( string $class, string $arg ): mixed {
        $this->hasClassOrFunction( $class );

        if ( !isset( $this->defaultArgsTo[$class] ) ) {
            throw new RepositoryError( sprintf( 'Nenhum argumento padrão encontrado para "%s".', $class ) );
        }

        if ( !isset( $this->defaultArgsTo[$class][$arg] ) ) {
            throw new RepositoryError( sprintf( 'Argumento "%s" não encontrado nos argumentos padrão da classe "%s".', $arg, $class ) );
        }

        return $this->defaultArgsTo[$class][$arg];
    }

    /**
     * @param mixed[] $args
     */
    public function setInGeneralArgs( array $args ): void {
        $args = $this->validateArgs( $args );

        $this->generalArgs = array_merge( $this->generalArgs, $args );
    }

    public function findInGeneralArgs( string $name ): mixed {
        $name = trim( $name );
        $this->isValidName( $name );

        if ( !isset( $this->generalArgs[$name] ) ) {
            throw new RepositoryError( sprintf( 'Argumento "%s" não encontrado nos argumentos gerais.', $name ) );
        }

        return $this->generalArgs[$name];
    }

    public function removeFromGeneralArgs( string $name ): void {
        $name = trim( $name );
        $this->isValidName( $name );

        unset( $this->generalArgs[$name] );
    }

    public function setInstance( object $object ): void {
        $this->builtInstances[$object::class] = $object;
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $class
     *
     * @return T
     */
    public function getInstance( string $class ): object {
        $this->hasClassOrFunction( $class );

        if ( !isset( $this->builtInstances[$class] ) ) {
            throw new RepositoryError( sprintf( 'Nenhuma instância encontrada para a classe "%s".', $class ) );
        }

        // @phpstan-ignore return.type ( retorna a instância da classe recebida caso encontrada )
        return $this->builtInstances[$class];
    }

    /**
     * @param class-string $class
     */
    public function removeFromBuiltInstances( string $class ): void {
        $this->hasClassOrFunction( $class );

        unset( $this->builtInstances[$class] );
    }

    private function hasClassOrFunction( string $classOrFunction ): void {
        if ( !class_exists( $classOrFunction ) && !function_exists( $classOrFunction ) ) {
            throw new RepositoryError( sprintf( 'Classe ou função "%s" não encontrada.', $classOrFunction ) );
        }
    }

    /**
     * @param mixed[] $args
     *
     * @return array<non-empty-string, mixed>
     */
    private function validateArgs( array $args ): array {
        foreach ( $args as $key => $value ) {
            $this->isValidName( $key );

            $args[trim( $key )] = $value;
        }

        return $args;
    }

    /**
     * @phpstan-assert non-empty-string $name
     */
    private function isValidName( mixed $name ): void {
        if ( !is_string( $name ) || !preg_match( '/^[a-zA-Z][a-zA-Z0-9_]*$/', trim( $name ) ) ) {
            throw new RepositoryError( sprintf( 'Nome de argumento invalido "%s".', is_string( $name ) ? trim( $name ) : var_export( $name, true ) ) );
        }
    }
}
