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

    public function testThrowErrorWhenArgNotFound(): void {
        $arg = new ArgSchema( 'arg', ['mixed'], false );

        $this->expectException( HouseKeeperError::class );
        $this->expectExceptionMessageIs( sprintf( 'Argumento "%s" da classe ou função "%s" não encontrado, e impossível auto resolver.', $arg->name, ClassWithoutConstructor::class ) );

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

        $this->assertInstanceOf( $class, $this->houseKeeper->findArg( ClassWithEmptyConstructor::class, $arg ) );
    }

    public function testThrowsErrorWhenInLoop(): void {
        $class = ClassWithLoopDependenciesEnd::class;
        $arg = new ArgSchema( 'arg', [ClassWithLoopDependenciesStart::class], false );

        $this->expectException( HouseKeeperError::class );
        $this->expectExceptionMessageIs( sprintf( 'Loop detectado nas dependências da classe "%s", argumento "$start".', $class ) );

        $this->houseKeeper->findArg( ClassWithoutConstructor::class, $arg );
    }

    public function testIsCleaningObjectsStack(): void {
        $class = ClassWithoutConstructor::class;
        $arg = new ArgSchema( 'arg', [$class], false );

        $this->houseKeeper->findArg( ClassWithEmptyConstructor::class, $arg );
        $this->houseKeeper->findArg( ClassWithEmptyConstructor::class, $arg );

        // Se chegou ao final sem erros, então não foi detectado um falso loop
        // @phpstan-ignore method.alreadyNarrowedType ( sempre vai ser true )
        $this->assertTrue( true );
    }

    public function testIsBindingClassInInterface(): void {
        $class = ClassWithBindInterface::class;
        $this->houseKeeper->bind( BindInterface::class, $class );
        $arg = new ArgSchema( 'arg', [BindInterface::class], false );

        $object = $this->houseKeeper->findArg( ClassWithoutConstructor::class, $arg );
        $this->assertInstanceOf( $class, $object );
    }

    public function testThrowsErrorWithInvalidInterface(): void {
        $interface = ClassWithoutConstructor::class;

        $this->expectException( HouseKeeperError::class );
        $this->expectExceptionMessageIs( sprintf( 'Classe "%s" não é abstrata.', $interface ) );

        $this->houseKeeper->bind( $interface, ClassWithoutConstructor::class );
    }

    public function testThrowsErrorWhenInInterfaceLoop(): void {
        $arg = new ArgSchema( 'arg', [BindInterface::class], false );
        $this->houseKeeper->bind( BindInterface::class, ClassWithLoopInterface::class );

        $this->expectException( HouseKeeperError::class );
        $this->expectExceptionMessageIs( sprintf( 'Loop detectado nas dependências da classe "%s", argumento "$interface".', ClassWithLoopInterface::class ) );

        $this->houseKeeper->findArg( ClassWithoutConstructor::class, $arg );
    }

    public function testIsBindingClassInAbstractClass(): void {
        $class = ClassThatExtendsAbstractClass::class;
        $this->houseKeeper->bind( AbstractClass::class, $class );
        $arg = new ArgSchema( 'arg', [AbstractClass::class], false );

        $object = $this->houseKeeper->findArg( ClassWithoutConstructor::class, $arg );
        $this->assertInstanceOf( $class, $object );
    }

    public function testIsSettingAndGettingDefaultArgs(): void {
        $this->houseKeeper->setDefaultArgsTo( ClassWithOptionalConstructorArgs::class, ['arg' => 50] );
        $this->houseKeeper->setGeneralArgs( ['arg' => 25] );
        $arg = new ArgSchema( 'arg', ['int'], false );

        $defaultArg = $this->houseKeeper->findArg( ClassWithOptionalConstructorArgs::class, $arg );
        $generalArg = $this->houseKeeper->findArg( ClassWithoutConstructor::class, $arg );

        $this->assertSame( 50, $defaultArg );
        $this->assertSame( 25, $generalArg );
    }
}
