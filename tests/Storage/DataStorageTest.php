<?php

declare(strict_types=1);

use KeilielOliveira\AutoMaid\Errors\HouseKeeperError;
use KeilielOliveira\AutoMaid\Storage\DataStorage;
use PHPUnit\Framework\TestCase;

final class DataStorageTest extends TestCase {
    private DataStorage $storage;

    protected function setUp(): void {
        $this->storage = new DataStorage();
    }

    public function testIsValidatingEmptyName(): void {
        $this->expectException( HouseKeeperError::class );
        $this->expectExceptionMessageIs( 'Nome não deve ser vazio.' );

        $this->storage->set( '   ', 10 );
    }
}
