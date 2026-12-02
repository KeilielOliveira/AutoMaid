<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid\ValueObject;

use KeilielOliveira\AutoMaid\HouseKeeper;
use KeilielOliveira\AutoMaid\Maid;

class MagicInstances {
    private static Maid $maid;
    private static HouseKeeper $houseKeeper;

    public static function getMaid(): Maid {
        if ( !isset( self::$maid ) ) {
            self::$maid = new Maid( self::getHouseKeeper() );
        }

        return self::$maid;
    }

    public static function getHouseKeeper(): HouseKeeper {
        if ( !isset( self::$houseKeeper ) ) {
            self::$houseKeeper = new HouseKeeper();
        }

        return self::$houseKeeper;
    }
}
