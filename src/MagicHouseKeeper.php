<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid;

use KeilielOliveira\AutoMaid\ValueObject\ArgSchema;
use KeilielOliveira\AutoMaid\ValueObject\MagicInstances;

class MagicHouseKeeper {
    private static function getHouseKeeper(): HouseKeeper {
        return MagicInstances::getHouseKeeper();
    }

    /**
     * @param mixed[] $args
     */
    public static function setDefaultArgsTo( string $classOrFunction, array $args ): void {
        self::getHouseKeeper()->setDefaultArgsTo( $classOrFunction, $args );
    }

    public static function setGeneralArg( string $name, mixed $value ): void {
        self::getHouseKeeper()->setGeneralArg( $name, $value );
    }

    public static function removeGeneralArg( string $name ): void {
        self::getHouseKeeper()->removeGeneralArg( $name );
    }

    public static function setInstance( object $object ): void {
        self::getHouseKeeper()->setInstance( $object );
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $class
     *
     * @return T
     */
    public static function getInstance( string $class ): object {
        return self::getHouseKeeper()->getInstance( $class );
    }

    /**
     * @param class-string $class
     */
    public static function removeInstance( string $class ): void {
        self::getHouseKeeper()->removeInstance( $class );
    }

    public static function findArg( string $classOrFunction, ArgSchema $schema ): mixed {
        return self::getHouseKeeper()->findArg( $classOrFunction, $schema );
    }
}
