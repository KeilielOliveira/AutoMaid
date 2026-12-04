<?php

declare(strict_types=1);

use KeilielOliveira\AutoMaid\Errors\HouseKeeperError;
use KeilielOliveira\AutoMaid\Errors\RepositoryError;
use KeilielOliveira\AutoMaid\HouseKeeper;
use KeilielOliveira\AutoMaid\ValueObject\ArgSchema;
use PHPUnit\Framework\TestCase;

final class HouseKeeperTest extends TestCase {
    private HouseKeeper $houseKeeper;

    protected function setUp(): void {
        $this->houseKeeper = new HouseKeeper();
    }

    public function testThrowErrorWhenArgNotFound(): void {
        $arg = new ArgSchema( 'arg', ['mixed'], false );

        $this->expectException( HouseKeeperError::class );
        $this->expectExceptionMessageIs( sprintf( 'Argumento "%s" não encontrado, e impossível auto resolver.', $arg->name ) );

        $this->houseKeeper->findArg( ClassWithoutConstructor::class, $arg );
    }

    public function testIsFoundPrevBuiltObjects(): void {
        $object = new ClassWithoutConstructor();
        $this->houseKeeper->setInstance( $object );
        $arg = new ArgSchema( 'arg', [$object::class], false );

        $this->assertSame( $object, $this->houseKeeper->findArg( $object::class, $arg ) );
    }

    public function testIsAutoResolvingArg(): void {
        $class = ClassWithoutConstructor::class;
        $arg = new ArgSchema( 'arg', [$class], false );

        $this->assertInstanceOf( $class, $this->houseKeeper->findArg( $class, $arg ) );
    }

    public function testThrowsErrorWhenInLoop(): void {
        $class = ClassWithLoopDependenciesEnd::class;
        $arg = new ArgSchema( 'arg', [ClassWithLoopDependenciesStart::class], false );

        $this->expectException( HouseKeeperError::class );
        $this->expectExceptionMessageIs( sprintf( 'Loop detectado nas dependências da classe "%s", argumento "$start".', $class ) );

        $this->houseKeeper->findArg( ClassWithLoopDependenciesStart::class, $arg );
    }

    public function testIsCleaningObjectsStack(): void {
        $class = ClassWithoutConstructor::class;
        $arg = new ArgSchema( 'arg', [$class], false );

        $this->houseKeeper->findArg( $class, $arg );
        $this->houseKeeper->findArg( $class, $arg );

        // Se chegou ao final sem erros, então não foi detectado um falso loop
        // @phpstan-ignore method.alreadyNarrowedType ( sempre vai ser true )
        $this->assertTrue( true );
    }

    public function testIsBindingClassInInterface(): void {
        $class = ClassWithBindInterface::class;
        $this->houseKeeper->bind( BindInterface::class, $class );
        $arg = new ArgSchema( 'arg', [BindInterface::class], false );

        $object = $this->houseKeeper->findArg( $class, $arg );
        $this->assertInstanceOf( $class, $object );
    }

    public function testThrowsErrorWithInvalidInterface(): void {
        $interface = ClassWithoutConstructor::class;

        $this->expectException( RepositoryError::class );
        $this->expectExceptionMessageIs( sprintf( 'Interface "%s" não encontrada.', $interface ) );

        $this->houseKeeper->bind( $interface, ClassWithoutConstructor::class );
    }
}
