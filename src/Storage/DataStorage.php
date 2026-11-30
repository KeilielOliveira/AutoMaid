<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid\Storage;

use KeilielOliveira\AutoMaid\Errors\HouseKeeperError;

class DataStorage implements StorageInterface {
    /** @var array<non-empty-string, mixed> */
    private array $data = [];

    public function set( string $name, mixed $value ): void {
        $name = $this->prepareName( $name );
        $this->data[$name] = $value;
    }

    public function get( string $name ): mixed {
        $name = $this->prepareName( $name );

        return $this->data[$name];
    }

    public function has( string $name ): bool {
        $name = $this->prepareName( $name );

        return isset( $this->data[$name] );
    }

    /**
     * @return non-empty-string
     */
    private function prepareName( string $name ): string {
        $name = trim( $name );

        if ( '' === $name ) {
            throw new HouseKeeperError( 'Nome não deve ser vazio.' );
        }

        return $name;
    }
}
