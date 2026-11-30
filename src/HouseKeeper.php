<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid;

use KeilielOliveira\AutoMaid\Errors\HouseKeeperError;
use KeilielOliveira\AutoMaid\Storage\DataStorage;
use KeilielOliveira\AutoMaid\Storage\StorageInterface;
use KeilielOliveira\AutoMaid\ValueObject\Parameter;

class HouseKeeper {
    public function __construct( private readonly StorageInterface $storage = new DataStorage() ) {
    }

    public function getStorage(): StorageInterface {
        return $this->storage;
    }

    public function findParameterInStorage( Parameter $parameter ): mixed {
        if ( !$this->storage->has( $parameter->name ) ) {
            if ( !$parameter->isOptional ) {
                throw new HouseKeeperError( sprintf( 'Parâmetro não opcional "%s" não encontrado nos dados armazenados.', $parameter->name ) );
            }

            return null;
        }

        return $this->storage->get( $parameter->name );
    }
}
