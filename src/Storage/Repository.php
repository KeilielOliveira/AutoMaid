<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid\Storage;

use KeilielOliveira\AutoMaid\Errors\RepositoryError;

class Repository {
    /** @var array<non-empty-string, array<non-empty-string, mixed>> */
    private array $defaultArgsTo = [];

    /** @var array<non-empty-string, mixed> */
    private array $generalArgs = [];

    /** @var array<class-string, object> */
    private array $builtInstances = [];

    /**
     * @param mixed[] $args
     */
    public function setDefaultArgsTo( string $classOrFunction, array $args ): void {
        $this->validateClassOrFunctionName( $classOrFunction );

        foreach ( $args as $argName => $arg ) {
            $this->validateArgName( (string) $argName );
        }

        // @phpstan-ignore assign.propertyType ( a estrutura é a mesma, mas o PHPStan identifica como outra )
        $this->defaultArgsTo[$classOrFunction] = $args;
    }

    /**
     * @return array{response?: mixed, found: bool}
     */
    public function findInDefaultArgs( string $classOrFunction, string $arg ): array {
        $this->validateClassOrFunctionName( $classOrFunction );
        $this->validateArgName( $arg );

        if ( isset( $this->defaultArgsTo[$classOrFunction] ) ) {
            $defaultArgs = $this->defaultArgsTo[$classOrFunction];

            if ( array_key_exists( $arg, $defaultArgs ) ) {
                return [
                    'response' => $defaultArgs[$arg],
                    'found' => true,
                ];
            }
        }

        return [
            'found' => false,
        ];
    }

    /**
     * @param mixed[] $args
     */
    public function setInGeneralArgs( array $args ): void {
        foreach ( $args as $argName => $arg ) {
            $this->validateArgName( (string) $argName );

            // @phpstan-ignore assign.propertyType ( a estrutura é a mesma, mas o PHPStan identifica como outra )
            $this->generalArgs[$argName] = $arg;
        }
    }

    /**
     * @return array{response?: mixed, found: bool}
     */
    public function findInGeneralArgs( string $arg ): array {
        $this->validateArgName( $arg );

        if ( array_key_exists( $arg, $this->generalArgs ) ) {
            return [
                'response' => $this->generalArgs[$arg],
                'found' => true,
            ];
        }

        return [
            'found' => false,
        ];
    }

    public function removeFromGeneralArgs( string $arg ): void {
        $this->validateArgName( $arg );
        unset( $this->generalArgs[$arg] );
    }

    public function setInstance( object $object ): void {
        $this->builtInstances[$object::class] = $object;
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $class
     *
     * @return array{response?: T, found: bool}
     */
    public function getInstance( string $class ): array {
        // @phpstan-ignore method.alreadyNarrowedType ( class-string<T> é somente o esperado, a validação é feita aqui )
        $this->validateClassOrFunctionName( $class );

        if ( isset( $this->builtInstances[$class] ) ) {
            $object = $this->builtInstances[$class];

            // Validação símbolica para o PHPStan
            if ( !$object instanceof $class ) {
                throw new RepositoryError( sprintf( 'Objeto salvo em "%s" não é uma instância da classe, mas sim "%s".', $class, $object::class ) );
            }

            return [
                'response' => $object,
                'found' => true,
            ];
        }

        return [
            'found' => false,
        ];
    }

    public function removeFromBuiltInstances( string $class ): void {
        $this->validateClassOrFunctionName( $class );
        unset( $this->builtInstances[$class] );
    }

    /**
     * @phpstan-assert class-string|non-empty-string $classOrFunction
     */
    private function validateClassOrFunctionName( string $classOrFunction ): void {
        if ( !class_exists( $classOrFunction ) && !function_exists( $classOrFunction ) ) {
            throw new RepositoryError( sprintf( 'Classe ou função "%s" não encontrada.', $classOrFunction ) );
        }
    }

    /**
     * @phpstan-assert non-empty-string $argName
     */
    private function validateArgName( string $argName ): void {
        if ( !preg_match( '/^[a-zA-Z][a-zA-Z0-9_]*$/', $argName ) ) {
            throw new RepositoryError( sprintf( 'Nome de argumento inválido "%s".', $argName ) );
        }
    }
}
