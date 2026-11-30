<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid\Instance;

use KeilielOliveira\AutoMaid\HouseKeeper;
use KeilielOliveira\AutoMaid\ValueObject\Parameter;

class ObjectBuilder {
    public function __construct( private readonly HouseKeeper $houseKeeper ) {
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $className
     * @param Parameter[]     $parameters
     *
     * @return T
     */
    public function buildObject( string $className, array $parameters ): object {
        $args = [];

        foreach ( $parameters as $param ) {
            $args[$param->name] = $this->houseKeeper->findParameterInStorage( $param );
        }

        return new $className( ...$args );
    }
}
