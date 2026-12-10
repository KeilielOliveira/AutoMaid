<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid;

use KeilielOliveira\AutoMaid\Errors\HouseKeeperError;
use KeilielOliveira\AutoMaid\Validations\GeneralValidations;
use KeilielOliveira\AutoMaid\ValueObject\ArgValue;
use KeilielOliveira\AutoMaid\ValueObject\ErrorTemplate;

class HouseKeeper {
    private GeneralValidations $validator;

    /** @var array<non-empty-string, array<non-empty-string, mixed>> */
    private array $defaultArgs = [];

    /** @var array<non-empty-string, mixed> */
    private array $generalArgs = [];

    /** @var array<class-string, class-string> */
    private array $bindings = [];

    /** @var array<class-string, object> */
    private array $instances = [];

    /** @var string[] */
    private array $trace = [];

    public function __construct() {
        $this->validator = new GeneralValidations();
    }

    /**
     * Defini um conjunto de argumentos padrão para a classe ou função passada.
     *
     * @param class-string|callable-string   $classOrFunction
     * @param array<non-empty-string, mixed> $args
     *
     * @throws HouseKeeperError para erros no escopo da HouseKeeper
     */
    public function setInDefaultArgs( string $classOrFunction, array $args ): void {
        $this->validateClassOrFunction( $classOrFunction );
        $this->validateArgsNames( array_keys( $args ) );

        $this->defaultArgs[$classOrFunction] = $args;
    }

    /**
     * Remove um conjunto de argumentos padrão da classe passada.
     *
     * @param class-string|callable-string $classOrFunction
     * @param non-empty-string             $args
     *
     * @throws HouseKeeperError para erros no escopo da HouseKeeper
     */
    public function removeFromDefaultArgs( string $classOrFunction, string ...$args ): void {
        $this->validateClassOrFunction( $classOrFunction );
        $this->validateArgsNames( $args );

        if ( !array_key_exists( $classOrFunction, $this->defaultArgs ) ) {
            throw new HouseKeeperError( sprintf( 'Classe ou função "%s" não possui argumentos pré-definidos.', $classOrFunction ) );
        }

        $defaultArgs = $this->defaultArgs[$classOrFunction];

        foreach ( $args as $argName ) {
            unset( $defaultArgs[$argName] );
        }

        $this->defaultArgs[$classOrFunction] = $defaultArgs;
    }

    /**
     * Procura o argumento passado dentro dos argumentos padrão da classe ou função passada.
     *
     * @internal
     *
     * @param class-string|callable-string $classOrFunction
     * @param non-empty-string             $arg
     *
     * @throws HouseKeeperError para erros no escopo da HouseKeeper
     */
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
     * Defini um conjunto de argumentos gerais que qualquer classe ou função pode usar.
     *
     * @param array<non-empty-string, mixed> $args
     *
     * @throws HouseKeeperError para erros no escopo da HouseKeeper
     */
    public function setInGeneralArgs( array $args ): void {
        $this->validateArgsNames( array_keys( $args ) );
        $this->generalArgs = array_merge( $this->generalArgs, $args );
    }

    /**
     * Remove um conjunto de argumentos gerais.
     *
     * @param non-empty-string $args
     *
     * @throws HouseKeeperError para erros no escopo da HouseKeeper
     */
    public function removeFromGeneralArgs( string ...$args ): void {
        $this->validateArgsNames( $args );

        foreach ( $args as $argName ) {
            unset( $this->generalArgs[$argName] );
        }
    }

    /**
     * Procura pelo argumento passado nos argumentos gerais.
     *
     * @internal
     *
     * @param non-empty-string $arg
     *
     * @throws HouseKeeperError para erros no escopo da HouseKeeper
     */
    public function findInGeneralArgs( string $arg ): ArgValue {
        $this->validateArgsNames( [$arg] );

        if ( array_key_exists( $arg, $this->generalArgs ) ) {
            return new ArgValue( true, $this->generalArgs[$arg] );
        }

        return new ArgValue( false );
    }

    /**
     * Faz um bind da interface ou classe abstrata passada com a classe passada.
     *
     * @param class-string $classOrInterface
     * @param class-string $class
     *
     * @throws HouseKeeperError para erros no escopo da HouseKeeper
     */
    public function setInBindings( string $classOrInterface, string $class ): void {
        $this->validateInterfaceOrAbstractClass( $classOrInterface );
        $this->validateClass( $class );

        $error = new ErrorTemplate( HouseKeeperError::class, 'Classe "%s" não implementa a interface ou estende a classe abstrata "%s".' );
        $this->validator->isValidBinding( $classOrInterface, $class, $error );

        $this->bindings[$classOrInterface] = $class;
    }

    /**
     * Remove o bind da classe abstrata ou interface passada.
     *
     * @param class-string $classOrInterface
     *
     * @throws HouseKeeperError para erros no escopo da HouseKeeper
     */
    public function removeFromBindings( string $classOrInterface ): void {
        $this->validateInterfaceOrAbstractClass( $classOrInterface );

        if ( !array_key_exists( $classOrInterface, $this->bindings ) ) {
            throw new HouseKeeperError( sprintf( 'Interface ou classe abstrata "%s" não possui um bind.', $classOrInterface ) );
        }

        unset( $this->bindings[$classOrInterface] );
    }

    /**
     * Procura um bind para a classe abstrata ou interface passada.
     *
     * @internal
     *
     * @param class-string $classOrInterface
     *
     * @throws HouseKeeperError para erros no escopo da HouseKeeper
     */
    public function findInBindings( string $classOrInterface ): ArgValue {
        $this->validateInterfaceOrAbstractClass( $classOrInterface );

        if ( array_key_exists( $classOrInterface, $this->bindings ) ) {
            return new ArgValue( true, $this->bindings[$classOrInterface] );
        }

        return new ArgValue( false );
    }

    /**
     * Salva a instância passada.
     *
     * @internal
     */
    public function setInInstances( object $object ): void {
        $this->instances[$object::class] = $object;
    }

    /**
     * Remove a instância da classe passada.
     *
     * @internal
     *
     * @param class-string $class
     *
     * @throws HouseKeeperError para erros no escopo da HouseKeeper
     */
    public function removeFromInstances( string $class ): void {
        $this->validateClass( $class );

        if ( !array_key_exists( $class, $this->instances ) ) {
            throw new HouseKeeperError( sprintf( 'Classe "%s" não possui nenhuma instância salva.', $class ) );
        }

        unset( $this->instances[$class] );
    }

    /**
     * Procura a instância da classe passada.
     *
     * @internal
     *
     * @param class-string $class
     *
     * @throws HouseKeeperError para erros no escopo da HouseKeeper
     */
    public function findInInstances( string $class ): ArgValue {
        $this->validateClass( $class );

        if ( array_key_exists( $class, $this->instances ) ) {
            return new ArgValue( true, $this->instances[$class] );
        }

        return new ArgValue( false );
    }

    /**
     * Salva a string passada como traço de execução.
     *
     * !AVISO! não usar esse método, risco de ocasionar erros de execução
     *
     * @internal
     */
    public function setInTrace( string $trace ): void {
        $this->trace[] = $trace;
    }

    /**
     * Remove o último traço adicionado * @internal
     *
     * !AVISO! não usar esse método, risco de ocasionar erros de execução
     * @internal
     */
    public function removeFromTrace(): void {
        array_pop( $this->trace );
    }

    /**
     * Procura pelo traço passado nos traços salvos.
     *
     * @internal
     */
    public function findInTrace( string $arg ): ArgValue {
        if ( in_array( $arg, $this->trace ) ) {
            return new ArgValue();
        }

        return new ArgValue( false );
    }

    /**
     * @phpstan-assert class-string|callable-string $classOrFunction
     */
    private function validateClassOrFunction( string $classOrFunction ): void {
        $error = new ErrorTemplate( HouseKeeperError::class, 'Classe ou função "%s" não encontrada.' );
        $this->validator->hasClassOrFunction( $classOrFunction, $error );

        $error = new ErrorTemplate( HouseKeeperError::class, 'Classe "%s" é abstrata.' );
        $this->validator->isNonAbstractClass( $classOrFunction, $error );
    }

    /**
     * @param string[] $args
     */
    private function validateArgsNames( array $args ): void {
        $error = new ErrorTemplate( HouseKeeperError::class, 'Nome de argumento inválido "$%s" por não seguir o padrão de nomes de variáveis PHP.' );
        $this->validator->isValidArgsNames( $args, $error );
    }

    /**
     * @phpstan-assert class-string $classOrInterface
     */
    private function validateInterfaceOrAbstractClass( string $classOrInterface ): void {
        $error = new ErrorTemplate( HouseKeeperError::class, 'Interface ou classe abstrata "%s" não encontrada.' );
        $this->validator->hasInterfaceOrAbstractClass( $classOrInterface, $error );
    }

    /**
     * @phpstan-assert class-string $class
     */
    private function validateClass( string $class ): void {
        $error = new ErrorTemplate( HouseKeeperError::class, 'Classe "%s" não encontrada.' );
        $this->validator->hasClass( $class, $error );
    }
}
