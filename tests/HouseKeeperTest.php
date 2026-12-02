<?php

declare(strict_types=1);

use KeilielOliveira\AutoMaid\Errors\HouseKeeperError;
use KeilielOliveira\AutoMaid\HouseKeeper;
use KeilielOliveira\AutoMaid\ValueObject\ArgSchema;
use PHPUnit\Framework\TestCase;

final class HouseKeeperTest extends TestCase {
    private HouseKeeper $houseKeeper;

    protected function setUp(): void {
        $this->houseKeeper = new HouseKeeper();
    }

    public function testIsFoundArgInDefaultArgs(): void {
        $this->houseKeeper->setDefaultArgsTo( $this::class, ['arg' => true] );
        $arg = new ArgSchema( 'arg', ['bool'], false );

        $expected = true;
        $returned = $this->houseKeeper->findArg( $this::class, $arg );

        $this->assertSame( $expected, $returned );
    }

    public function testIsFoundArgInBuiltInstances(): void {
        $this->houseKeeper->setInstance( $this );
        $arg = new ArgSchema( 'arg', [$this::class], false );

        $expected = $this;
        $returned = $this->houseKeeper->findArg( $this::class, $arg );

        $this->assertSame( $expected, $returned );
    }

    public function testIsAutoResolvingObjectArgs(): void {
        $arg = new ArgSchema( 'arg', [ClassWithEmptyConstructor::class], false );

        $expected = new ClassWithEmptyConstructor();
        $returned = $this->houseKeeper->findArg( $this::class, $arg );

        $this->assertEquals( $expected, $returned );
    }

    public function testIsFoundArgInGeneralArgs(): void {
        $this->houseKeeper->setGeneralArgs( ['arg' => 'str'] );
        $arg = new ArgSchema( 'arg', ['string'], false );

        $expected = 'str';
        $returned = $this->houseKeeper->findArg( $this::class, $arg );

        $this->assertSame( $expected, $returned );
    }

    public function testThrowsErrorWhenNotFoundArg(): void {
        $arg = new ArgSchema( 'arg', ['bool'], false );

        $this->expectException( HouseKeeperError::class );
        $this->expectExceptionMessageIs( sprintf( 'Argumento "%s" não encontrado, e impossível auto resolver.', $arg->name ) );

        $this->houseKeeper->findArg( $this::class, $arg );
    }

    public function testThrowsErrorWhenInLoop(): void {
        $this->expectException( HouseKeeperError::class );
        $this->expectExceptionMessageIs( sprintf( 'Loop detectado nas dependências da classe "%s".', ClassWithLoopDependenciesEnd::class ) );

        $arg = new ArgSchema( 'arg', [ClassWithLoopDependenciesStart::class], false );
        $this->houseKeeper->findArg( $this::class, $arg );
    }
}
