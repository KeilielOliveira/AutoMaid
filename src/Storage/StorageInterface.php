<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid\Storage;

interface StorageInterface {
    /**
     * @param non-empty-string $name
     */
    public function set( string $name, mixed $value ): void;

    public function get( string $name ): mixed;

    public function has( string $name ): bool;
}
