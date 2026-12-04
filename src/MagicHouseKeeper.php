<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid;

use KeilielOliveira\AutoMaid\ValueObject\MagicInstances;

class MagicHouseKeeper {
    private static function getHouseKeeper(): HouseKeeper {
        return MagicInstances::getHouseKeeper();
    }

    /**
     * Define um conjunto de argumentos padrão para a função ou classe passada.
     *
     * @param non-empty-string               $classOrFunction
     * @param array<non-empty-string, mixed> $args
     */
    public static function setDefaultArgsTo( string $classOrFunction, array $args ): void {
        self::getHouseKeeper()->setDefaultArgsTo( $classOrFunction, $args );
    }

    /**
     * Define um conjunto de argumentos gerais que qualquer classe ou função poderão usar.
     *
     * @param array<non-empty-string, mixed> $args
     */
    public static function setGeneralArgs( array $args ): void {
        self::getHouseKeeper()->setGeneralArgs( $args );
    }

    /**
     * Remove um argumento geral especificado.
     *
     * @param non-empty-string $arg
     */
    public static function removeGeneralArg( string $arg ): void {
        self::getHouseKeeper()->removeGeneralArg( $arg );
    }

    /**
     * Conecta uma interface a uma classe, que será usada quando o tipo do argumento for essa interface.
     *
     * @param class-string $interface
     * @param class-string $class
     */
    public static function bind( string $interface, string $class ): void {
        self::getHouseKeeper()->bind( $interface, $class );
    }
}
