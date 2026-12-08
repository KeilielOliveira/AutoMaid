<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid\ValueObject;

class ArgValue {
    public function __construct( public readonly bool $found = true, public readonly mixed $arg = null ) {
    }
}
