<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid\Storage;

use KeilielOliveira\AutoMaid\Errors\RepositoryError;
use KeilielOliveira\AutoMaid\Validations\NamesValidator;
use KeilielOliveira\AutoMaid\ValueObject\ArgValue;
use KeilielOliveira\AutoMaid\ValueObject\ErrorTemplate;

class Repository {
    private NamesValidator $namesValidator;

    /** @var array<non-empty-string, array<non-empty-string, mixed>> */
    private array $defaultArgs = [];

    /** @var array<non-empty-string, mixed> */
    private array $generalArgs = [];

    /** @var array<class-string, class-string> */
    private array $bindings = [];

    /** @var array<class-string, object> */
    private array $instances = [];

    public function __construct() {
        $this->namesValidator = new NamesValidator();
    }

    /**
     * @param mixed[] $args
     */
    public function setInDefaultArgs( string $classOrFunction, array $args ): void {
        $this->validateClassOrFunction( $classOrFunction );
        $this->validateArgsNames( array_keys( $args ) );

        // @phpstan-ignore assign.propertyType ( validateArgsNames() já validou os $args )
        $this->defaultArgs[$classOrFunction] = $args;
    }

    public function removeFromDefaultArgs( string $classOrFunction, string ...$args ): void {
        $this->validateClassOrFunction( $classOrFunction );
        $this->validateArgsNames( $args );

        if ( !array_key_exists( $classOrFunction, $this->defaultArgs ) ) {
            throw new RepositoryError( sprintf( 'Classe ou função "%s" não possui argumentos pré-definidos.', $classOrFunction ) );
        }

        $defaultArgs = $this->defaultArgs[$classOrFunction];

        foreach ( $args as $argName ) {
            unset( $defaultArgs[$argName] );
        }

        $this->defaultArgs[$classOrFunction] = $defaultArgs;
    }

    public function findInDefaultArgs( string $classOrFunction, string $arg ): ArgValue {
        $this->validateClassOrFunction( $classOrFunction );
        $this->validateArgsNames( [$arg] );

        if ( array_key_exists( $classOrFunction, $this->defaultArgs ) ) {
            $defaultArgs = $this->defaultArgs[$classOrFunction];

            if ( array_key_exists( $arg, $defaultArgs ) ) {
                return new ArgValue( true, $defaultArgs[$arg] );
            }
        }

        return new ArgValue( false );
    }

    /**
     * @param mixed[] $args
     */
    public function setGeneralArgs( array $args ): void {
        $this->validateArgsNames( array_keys( $args ) );

        // @phpstan-ignore assign.propertyType ( validateArgsNames() já validou os $args )
        $this->generalArgs = array_merge( $this->generalArgs, $args );
    }

    public function removeFromGeneralArgs( string ...$args ): void {
        $this->validateArgsNames( $args );

        foreach ( $args as $argName ) {
            unset( $this->generalArgs[$argName] );
        }
    }

    public function findInGeneralArgs( string $arg ): ArgValue {
        $this->validateArgsNames( [$arg] );

        if ( array_key_exists( $arg, $this->generalArgs ) ) {
            return new ArgValue( true, $this->generalArgs[$arg] );
        }

        return new ArgValue( false );
    }

    public function setInBindings( string $classOrInterface, string $class ): void {
        $this->validateInterfaceOrAbstractClass( $classOrInterface );
        $this->validateClass( $class );

        $error = new ErrorTemplate( RepositoryError::class, 'Classe "%s" não implementa a interface ou estende a classe abstrata "%s".' );
        $this->namesValidator->isValidBinding( $classOrInterface, $class, $error );

        $this->bindings[$classOrInterface] = $class;
    }

    public function removeFromBindings( string $classOrInterface ): void {
        $this->validateInterfaceOrAbstractClass( $classOrInterface );

        if ( !array_key_exists( $classOrInterface, $this->bindings ) ) {
            throw new RepositoryError( sprintf( 'Interface ou classe abstrata "%s" não possui um bind.', $classOrInterface ) );
        }

        unset( $this->bindings[$classOrInterface] );
    }

    public function findInBindings( string $classOrInterface ): ArgValue {
        $this->validateInterfaceOrAbstractClass( $classOrInterface );

        if ( array_key_exists( $classOrInterface, $this->bindings ) ) {
            return new ArgValue( true, $this->bindings[$classOrInterface] );
        }

        return new ArgValue( false );
    }

    public function setInInstances( object $object ): void {
        $this->instances[$object::class] = $object;
    }

    public function removeFromInstances( string $class ): void {
        $this->validateClass( $class );

        if ( !array_key_exists( $class, $this->instances ) ) {
            throw new RepositoryError( sprintf( 'Classe "%s" não possui nenhuma instância salva.', $class ) );
        }

        unset( $this->instances[$class] );
    }

    public function findInInstances( string $class ): ArgValue {
        $this->validateClass( $class );

        if ( array_key_exists( $class, $this->instances ) ) {
            return new ArgValue( true, $this->instances[$class] );
        }

        return new ArgValue( false );
    }

    /**
     * @phpstan-assert non-empty-string $classOrFunction
     */
    private function validateClassOrFunction( string $classOrFunction ): void {
        $error = new ErrorTemplate( RepositoryError::class, 'Classe ou função "%s" não encontrada.' );
        $this->namesValidator->hasClassOrFunction( $classOrFunction, $error );

        $error = new ErrorTemplate( RepositoryError::class, 'Classe "%s" é abstrata.' );
        $this->namesValidator->isNonAbstractClass( $classOrFunction, $error );
    }

    /**
     * @param string[] $args
     */
    private function validateArgsNames( array $args ): void {
        $error = new ErrorTemplate( RepositoryError::class, 'Nome de argumento inválido "$%s" por não seguir o padrão de nomes de variáveis PHP.' );
        $this->namesValidator->isValidArgsNames( $args, $error );
    }

    /**
     * @phpstan-assert class-string $classOrInterface
     */
    private function validateInterfaceOrAbstractClass( string $classOrInterface ): void {
        $error = new ErrorTemplate( RepositoryError::class, 'Interface ou classe abstrata "%s" não encontrada.' );
        $this->namesValidator->hasInterfaceOrAbstractClass( $classOrInterface, $error );
    }

    /**
     * @phpstan-assert class-string $class
     */
    private function validateClass( string $class ): void {
        $error = new ErrorTemplate( RepositoryError::class, 'Classe "%s" não encontrada.' );
        $this->namesValidator->hasClass( $class, $error );
    }
}
