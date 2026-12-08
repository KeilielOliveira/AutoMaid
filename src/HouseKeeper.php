<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid;

use KeilielOliveira\AutoMaid\Errors\AutoMaidError;
use KeilielOliveira\AutoMaid\Errors\HouseKeeperError;
use KeilielOliveira\AutoMaid\ValueObject\ArgSchema;

/*
 * Gerencia os argumentos definidos, bindings e instâncias criadas
 */
class HouseKeeper {
    /** @var array<non-empty-string, array<non-empty-string, mixed>> */
    private array $defaultArgs = [];

    /** @var array<non-empty-string, mixed> */
    private array $generalArgs = [];

    /** @var array<non-empty-string, class-string> */
    private array $bindings = [];

    /** @var array<non-empty-string, object> */
    private array $instances = [];

    /** @var string[] */
    private array $stack = [];

    /**
     * Define um conjunto de argumentos padrão para a função ou classe passada.
     *
     * @param class-string|non-empty-string  $classOrFunction nome da classe ou função que irá receber os argumentos padrão
     * @param array<non-empty-string, mixed> $args            os argumentos padrão que serão salvos
     *
     * @throws HouseKeeperError quando a classe ou função passada não existe
     * @throws HouseKeeperError quando a classe passada é abstrata
     * @throws HouseKeeperError quando o nome de um argumento não segue o padrão PHP
     */
    public function setDefaultArgsTo( string $classOrFunction, array $args ): void {
        if ( !class_exists( $classOrFunction ) && !function_exists( $classOrFunction ) ) {
            throw new HouseKeeperError( sprintf( 'Classe ou função "%s" não encontrada.', $classOrFunction ) );
        }

        if ( class_exists( $classOrFunction ) && ( new \ReflectionClass( $classOrFunction )->isAbstract() ) ) {
            throw new HouseKeeperError( sprintf( 'Classe "%s" é abstrata.', $classOrFunction ) );
        }

        foreach ( $args as $argName => $arg ) {
            $this->isValidArgName( $argName );
        }

        $this->defaultArgs[$classOrFunction] = $args;
    }

    /**
     * Remove um conjunto de argumentos padrão definidos para a classe ou função passada.
     *
     * @param class-string|non-empty-string $classOrFunction nome da classe ou função onde os argumentos padrão serão removidos
     * @param non-empty-string              $args            nomes dos argumentos a serem removidos
     *
     * @throws HouseKeeperError quando a classe ou função passada não existe
     * @throws HouseKeeperError quando o nome de um argumento não segue o padrão PHP
     * @throws HouseKeeperError quando a classe ou função passada não possui argumentos padrão definidos
     * @throws HouseKeeperError quando um argumento não é encontrado
     */
    public function removeDefaultArgsFrom( string $classOrFunction, string ...$args ): void {
        if ( !class_exists( $classOrFunction ) && !function_exists( $classOrFunction ) ) {
            throw new HouseKeeperError( sprintf( 'Classe ou função "%s" não encontrada.', $classOrFunction ) );
        }

        if ( class_exists( $classOrFunction ) && ( new \ReflectionClass( $classOrFunction )->isAbstract() ) ) {
            throw new HouseKeeperError( sprintf( 'Classe "%s" é abstrata.', $classOrFunction ) );
        }

        if ( !array_key_exists( $classOrFunction, $this->defaultArgs ) ) {
            throw new HouseKeeperError( sprintf( 'Classe ou função "%s" não possui argumentos padrão definidos.', $classOrFunction ) );
        }

        $defaultArgs = $this->defaultArgs[$classOrFunction];

        foreach ( $args as $argName ) {
            $this->isValidArgName( $argName );

            if ( !array_key_exists( $argName, $defaultArgs ) ) {
                throw new HouseKeeperError( sprintf( 'Argumento "$%s" não encontrado dentro dos argumentos padrão da classe ou função "%s".', $argName, $classOrFunction ) );
            }

            unset( $defaultArgs[$argName] );
        }

        $this->defaultArgs[$classOrFunction] = $defaultArgs;
    }

    /**
     * Define um conjunto de argumentos gerais que qualquer classe ou função poderão usar.
     *
     * @param array<non-empty-string, mixed> $args argumentos gerais a serem salvos
     *
     * @throws HouseKeeperError quando o nome de um argumento não segue o padrão PHP
     */
    public function setGeneralArgs( array $args ): void {
        foreach ( $args as $argName => $arg ) {
            $this->isValidArgName( $argName );
            $this->generalArgs[$argName] = $arg;
        }
    }

    /**
     * Remove um conjunto de argumentos gerais especificados.
     *
     * @param string $args argumentos gerais a serem removidos
     *
     * @throws HouseKeeperError quando o nome de um argumento não segue o padrão PHP
     * @throws HouseKeeperError quando um argumento não é encontrado
     */
    public function removeGeneralArgs( string ...$args ): void {
        foreach ( $args as $argName ) {
            $this->isValidArgName( $argName );

            if ( !array_key_exists( $argName, $this->generalArgs ) ) {
                throw new HouseKeeperError( sprintf( 'Argumento "$%s" não encontrado dentro dos argumentos gerais.', $argName ) );
            }

            unset( $this->generalArgs[$argName] );
        }
    }

    /**
     * Conecta uma interface a uma classe, subsitiuindo o tipo da interface pela classe nos argumentos.
     *
     * @param class-string $classOrInterface classe abstrata ou interface
     * @param class-string $class
     *
     * @throws HouseKeeperError quando a classe abstrata interface passada não existe
     * @throws HouseKeeperError quando a classe abstrata passada não é uma classe abstrata
     * @throws HouseKeeperError quando a classe passada não existe
     * @throws HouseKeeperError quando a classe passada não implementa a interface ou extende a classe abstrata
     */
    public function bind( string $classOrInterface, string $class ): void {
        if ( !interface_exists( $classOrInterface ) && !class_exists( $classOrInterface ) ) {
            throw new HouseKeeperError( sprintf( 'Classe abstrata ou interface "%s" não encontrada.', $classOrInterface ) );
        }

        if ( class_exists( $classOrInterface ) && !( new \ReflectionClass( $classOrInterface )->isAbstract() ) ) {
            throw new HouseKeeperError( sprintf( 'Classe "%s" não é abstrata.', $classOrInterface ) );
        }

        if ( !class_exists( $class ) ) {
            throw new HouseKeeperError( sprintf( 'Classe "%s" não encontrada.', $class ) );
        }

        if ( !in_array( $classOrInterface, class_implements( $class ) ) && !is_subclass_of( $class, $classOrInterface ) ) {
            throw new HouseKeeperError( sprintf( 'Classe "%s" não implementa ou extende a interface ou classe abstrata "%s".', $class, $classOrInterface ) );
        }

        $this->bindings[$classOrInterface] = $class;
    }

    /**
     * @internal
     *
     * @param class-string $classOrInterface
     */
    public function hasBind( string $classOrInterface ): bool {
        if ( !interface_exists( $classOrInterface ) && !class_exists( $classOrInterface ) ) {
            throw new HouseKeeperError( sprintf( 'Classe ou interface "%s" não encontrada.', $classOrInterface ) );
        }

        return array_key_exists( $classOrInterface, $this->bindings );
    }

    /**
     * @internal
     *
     * @param class-string $classOrInterface
     *
     * @return class-string
     */
    public function getBind( string $classOrInterface ): string {
        if ( !interface_exists( $classOrInterface ) && !class_exists( $classOrInterface ) ) {
            throw new HouseKeeperError( sprintf( 'Classe ou interface "%s" não encontrada.', $classOrInterface ) );
        }

        if ( !$this->hasBind( $classOrInterface ) ) {
            throw new HouseKeeperError( sprintf( 'Nenhum bind encontrado para a interface "%s".', $classOrInterface ) );
        }

        return $this->bindings[$classOrInterface];
    }

    /**
     * @internal
     */
    public function setInstance( object $object ): void {
        $this->instances[$object::class] = $object;
    }

    /**
     * @internal
     *
     * @param class-string $classOrInterface
     */
    public function hasInstance( string $classOrInterface ): bool {
        if ( $this->hasBind( $classOrInterface ) ) {
            $classOrInterface = $this->getBind( $classOrInterface );
        }

        return array_key_exists( $classOrInterface, $this->instances );
    }

    /**
     * @internal
     *
     * @param class-string $classOrInterface
     */
    public function getInstance( string $classOrInterface ): object {
        if ( $this->hasBind( $classOrInterface ) ) {
            $classOrInterface = $this->getBind( $classOrInterface );
        }

        if ( !$this->hasInstance( $classOrInterface ) ) {
            throw new HouseKeeperError( sprintf( 'Nenhuma instância encontrada para a classe "%s".', $classOrInterface ) );
        }

        return $this->instances[$classOrInterface];
    }

    /**
     * @internal
     *
     * @param non-empty-string $classOrFunction
     */
    public function findArg( string $classOrFunction, ArgSchema $schema ): mixed {
        $this->inLoop( $classOrFunction, $schema );
        $fails = [];
        $this->stack[] = $classOrFunction;

        if ( array_key_exists( $classOrFunction, $this->defaultArgs ) ) {
            if ( array_key_exists( $schema->name, $this->defaultArgs[$classOrFunction] ) ) {
                array_pop( $this->stack );

                return $this->defaultArgs[$classOrFunction][$schema->name];
            }
        }

        foreach ( $schema->type as $type ) {
            if ( interface_exists( $type ) && $this->hasBind( $type ) ) {
                $type = $this->getBind( $type );
            }

            if ( array_key_exists( $schema->name, $this->generalArgs ) ) {
                array_pop( $this->stack );

                return $this->generalArgs[$schema->name];
            }

            if ( class_exists( $type ) ) {
                if ( $this->hasInstance( $type ) ) {
                    array_pop( $this->stack );

                    return $this->getInstance( $type );
                }

                try {
                    $this->inLoop( $type, $schema );
                    $object = ( new Maid( $this ) )->new( $type );
                    array_pop( $this->stack );

                    return $object;
                } catch ( AutoMaidError $e ) {
                    if ( $e->isAbsolute() ) {
                        throw $e;
                    }

                    $fails[] = $e;
                }
            }
        }
        array_pop( $this->stack );

        throw new HouseKeeperError( sprintf( 'Argumento "%s" da classe ou função "%s" não encontrado, e impossível auto resolver.', $schema->name, $classOrFunction ), $fails );
    }

    private function isValidArgName( string $argName ): void {
        if ( !preg_match( '/^[a-zA-Z][a-zA-Z0-9_]*$/', (string) $argName ) ) {
            throw new HouseKeeperError( sprintf( 'Nome de argumento inválido "$%s", nomes de argumentos devem seguir o padrão PHP.', $argName ) );
        }
    }

    /**
     * @param non-empty-string $class
     */
    private function inLoop( string $class, ArgSchema $schema ): void {
        if ( in_array( $class, $this->stack ) ) {
            throw new HouseKeeperError( sprintf( 'Loop detectado nas dependências da classe "%s", argumento "$%s".', $this->stack[count( $this->stack ) - 1], $schema->name ), [], true );
        }
    }
}
