<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid\Storage;

use KeilielOliveira\AutoMaid\Errors\RepositoryError;

class Repository {
    /** @var array<non-empty-string, array<non-empty-string, mixed>> */
    private array $defaultArgs = [];

    /** @var array<non-empty-string, mixed> */
    private array $generalArgs = [];

    /** @var array<class-string, object> */
    private array $instances = [];

    /** @var array<class-string, class-string> */
    private array $bindings = [];

    /**
     * @param mixed[] $args
     */
    public function setInDefaultArgs( string $classOrFunction, array $args ): void {
        $this->validateClassOrFunctionName( $classOrFunction );

        foreach ( $args as $argName => $arg ) {
            $this->validateArgName( (string) $argName );
        }

        // @phpstan-ignore assign.propertyType ( a estrutura é a mesma, mas o PHPStan identifica como outra )
        $this->defaultArgs[$classOrFunction] = $args;
    }

    /**
     * @return array{response?: mixed, found: bool}
     */
    public function findInDefaultArgs( string $classOrFunction, string $arg ): array {
        $this->validateClassOrFunctionName( $classOrFunction );
        $this->validateArgName( $arg );

        if ( isset( $this->defaultArgs[$classOrFunction] ) ) {
            $defaultArgs = $this->defaultArgs[$classOrFunction];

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

    public function setInInstances( object $object ): void {
        $this->instances[$object::class] = $object;
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $class
     *
     * @return array{response?: T, found: bool}
     */
    public function findInInstances( string $class ): array {
        // @phpstan-ignore method.alreadyNarrowedType ( class-string<T> é somente o esperado, a validação é feita aqui )
        $this->validateClassOrFunctionName( $class );

        if ( isset( $this->instances[$class] ) ) {
            $object = $this->instances[$class];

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

    public function removeFromInstances( string $class ): void {
        $this->validateClassOrFunctionName( $class );
        unset( $this->instances[$class] );
    }

    public function setInBindings( string $interface, string $class ): void {
        if ( !interface_exists( $interface ) ) {
            throw new RepositoryError( sprintf( 'Interface "%s" não encontrada.', $interface ) );
        }

        if ( !class_exists( $class ) ) {
            throw new RepositoryError( sprintf( 'Classe "%s" não encontrada.', $class ) );
        }

        if ( !in_array( $interface, class_implements( $class ) ) ) {
            throw new RepositoryError( sprintf( 'Classe "%s" não implementa a interface "%s".', $class, $interface ) );
        }

        $this->bindings[$interface] = $class;
    }

    /**
     * @param class-string $interface
     *
     * @return array{found: bool, response?: class-string}
     */
    public function findInBindings( string $interface ): array {
        if ( !interface_exists( $interface ) ) {
            throw new RepositoryError( sprintf( 'Interface "%s" não encontrada.', $interface ) );
        }

        if ( isset( $this->bindings[$interface] ) ) {
            return ['found' => true, 'response' => $this->bindings[$interface]];
        }

        return ['found' => false];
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
