<?php

declare(strict_types=1);

use KeilielOliveira\AutoMaid\HouseKeeper;
use KeilielOliveira\AutoMaid\Instance\ObjectBuilder;
use KeilielOliveira\AutoMaid\ValueObject\Parameter;
use PHPUnit\Framework\TestCase;

final class ObjectBuilderTest extends TestCase {
    private HouseKeeper $houseKeeper;
    private ObjectBuilder $builder;

    protected function setUp(): void {
        $this->houseKeeper = new HouseKeeper();
        $this->builder = new ObjectBuilder( $this->houseKeeper );
    }

    public function testIsResolvingClassWithoutConstructor(): void {
        $returned = $this->builder->buildObject( A::class, [] );
        $expected = new A();

        $this->assertEquals( $expected, $returned );
    }

    public function testIsResolvingClassWithEmptyConstructor(): void {
        $returned = $this->builder->buildObject( B::class, [] );
        $expected = new B();

        $this->assertEquals( $expected, $returned );
    }

    public function testIsResolvingClassWithRequiredConstructorParameters(): void {
        $storage = $this->houseKeeper->getStorage();
        $storage->set( 'i', 10 );

        $returned = $this->builder->buildObject( C::class, [
            new Parameter( 'i', ['int'], false ),
        ] );
        $expected = new C( 10 );

        $this->assertEquals( $expected, $returned );
    }
}
