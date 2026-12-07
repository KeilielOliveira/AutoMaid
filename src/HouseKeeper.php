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
    /** @var array<non-empty-string, mixed> */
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
     * @throws HouseKeeperError quando o nome de um argumento não segue o padrão PHP
     */
    public function setDefaultArgsTo( string $classOrFunction, array $args ): void {
        if ( !class_exists( $classOrFunction ) && !function_exists( $classOrFunction ) ) {
            throw new HouseKeeperError( sprintf( 'Classe ou função "%s" não encontrada.', $classOrFunction ) );
        }

        foreach ( $args as $argName => $arg ) {
            $this->isValidArgName( $argName );
            $this->defaultArgs[$argName] = $arg;
        }
    }

    /**
     * Remove um conjunto de argumentos padrão definidos para a classe ou função passada.
     *
     * @param class-string|non-empty-string $classOrFunction nome da classe ou função onde os argumentos padrão serão removidos
     * @param non-empty-string              $args            nomes dos argumentos a serem removidos
     *
     * @throws HouseKeeperError quando a classe ou função passada não existe
     * @throws HouseKeeperError quando o nome de um argumento não segue o padrão PHP
     * @throws HouseKeeperError quando um argumento não é encontrado
     */
    public function removeDefaultArgsOf( string $classOrFunction, string ...$args ): void {
        if ( !class_exists( $classOrFunction ) && !function_exists( $classOrFunction ) ) {
            throw new HouseKeeperError( sprintf( 'Classe ou função "%s" não encontrada.', $classOrFunction ) );
        }

        foreach ( $args as $argName ) {
            $this->isValidArgName( $argName );

            if ( !array_key_exists( $argName, $this->generalArgs ) ) {
                throw new HouseKeeperError( sprintf( 'Argumento "$%s" não encontrado dentro dos argumentos padrão da classe ou função "%s".', $argName, $classOrFunction ) );
            }

            unset( $this->generalArgs[$argName] );
        }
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
     * @param class-string $interface
     * @param class-string $class
     *
     * @throws HouseKeeperError quando a interface passada não existe
     * @throws HouseKeeperError quando a classe passada não existe
     * @throws HouseKeeperError quando a classe passada não implementa a interface passada
     */
    public function bind( string $interface, string $class ): void {
        if ( !interface_exists( $interface ) ) {
            throw new HouseKeeperError( sprintf( 'Interface "%s" não encontrada.', $interface ) );
        }

        if ( !class_exists( $class ) ) {
            throw new HouseKeeperError( sprintf( 'Classe "%s" não encontrada.', $class ) );
        }

        if ( !in_array( $interface, class_implements( $class ) ) ) {
            throw new HouseKeeperError( sprintf( 'Classe "%s" não implementa a interface "%s".', $class, $interface ) );
        }

        $this->bindings[$interface] = $class;
    }

    /**
     * @internal
     *
     * @param class-string $interface
     */
    public function hasBind( string $interface ): bool {
        if ( !interface_exists( $interface ) ) {
            throw new HouseKeeperError( sprintf( 'Interface "%s" não encontrada.', $interface ) );
        }

        return array_key_exists( $interface, $this->bindings );
    }

    /**
     * @internal
     *
     * @param class-string $interface
     *
     * @return class-string
     */
    public function getBind( string $interface ): string {
        if ( !interface_exists( $interface ) ) {
            throw new HouseKeeperError( sprintf( 'Interface "%s" não encontrada.', $interface ) );
        }

        if ( !$this->hasBind( $interface ) ) {
            throw new HouseKeeperError( sprintf( 'Nenhum bind encontrado para a interface "%s".', $interface ) );
        }

        return $this->bindings[$interface];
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
        if ( interface_exists( $classOrInterface ) && $this->hasBind( $classOrInterface ) ) {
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
        if ( interface_exists( $classOrInterface ) && $this->hasBind( $classOrInterface ) ) {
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

        if ( array_key_exists( $schema->name, $this->defaultArgs ) ) {
            array_pop( $this->stack );

            return $this->defaultArgs[$schema->name];
        }

        foreach ( $schema->type as $type ) {
            if ( interface_exists( $type ) && $this->hasBind( $type ) ) {
                $type = $this->getBind( $type );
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

        if ( array_key_exists( $schema->name, $this->generalArgs ) ) {
            array_pop( $this->stack );

            return $this->generalArgs[$schema->name];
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
