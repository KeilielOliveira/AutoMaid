<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid;

use KeilielOliveira\AutoMaid\ValueObject\MagicInstances;

class MagicMaid {
    private static function getMaid(): Maid {
        return MagicInstances::getMaid();
    }

    /**
     * @param mixed[] $args
     */
    public static function use( array $args ): void {
        self::getMaid()->use( $args );
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $class
     *
     * @return T
     */
    public static function get( string $class ): object {
        return self::getMaid()->get( $class );
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $class
     *
     * @return T
     */
    public static function new( string $class ): object {
        return self::getMaid()->get( $class );
    }

    public static function run( string|\Closure $function ): mixed {
        return self::getMaid()->run( $function );
    }
}
