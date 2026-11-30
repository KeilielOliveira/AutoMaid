<?php

declare(strict_types=1);

use KeilielOliveira\AutoMaid\HouseKeeper;
use KeilielOliveira\AutoMaid\Maid;
use PHPUnit\Framework\TestCase;

final class MaidTest extends TestCase {
    private Maid $maid;

    protected function setUp(): void {
        $this->maid = new Maid( new HouseKeeper() );
    }

    public function testIsBuildingObjectWithouParameters(): void {
        $returned = $this->maid->new( A::class );
        $expected = new A();

        $this->assertEquals( $expected, $returned );
    }
}
