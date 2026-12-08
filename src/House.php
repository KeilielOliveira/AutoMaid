<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid;

/**
 * @internal
 */
class House {
    private static Maid $maid;
    private static HouseKeeper $houseKeeper;

    /**
     * @internal
     */
    public static function getMaid(): Maid {
        if ( !isset( self::$maid ) ) {
            self::$maid = new Maid( self::getHouseKeeper() );
        }

        return self::$maid;
    }

    /**
     * @internal
     */
    public static function getHouseKeeper(): HouseKeeper {
        if ( !isset( self::$houseKeeper ) ) {
            self::$houseKeeper = new HouseKeeper();
        }

        return self::$houseKeeper;
    }
}
