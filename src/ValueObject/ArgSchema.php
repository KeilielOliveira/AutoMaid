<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid\ValueObject;

class ArgSchema {
    /**
     * @param non-empty-string $name
     * @param string[]         $type
     */
    public function __construct( public readonly string $name, public readonly array $type, public readonly bool $isOptional ) {
    }
}
