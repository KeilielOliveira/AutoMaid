<?php

declare(strict_types=1);

use KeilielOliveira\AutoMaid\Errors\HouseKeeperError;
use KeilielOliveira\AutoMaid\HouseKeeper;
use PHPUnit\Framework\TestCase;

final class HouseKeeperTest extends TestCase {
    private HouseKeeper $houseKeeper;

    protected function setUp(): void {
        $this->houseKeeper = new HouseKeeper();
    }

    public function testIsSettingGettingAndRemovingDefaultArgsTo(): void {
        $arg = null;
        $args = ['arg' => $arg];
        $class = ClassWithoutConstructor::class;

        $this->houseKeeper->setInDefaultArgs( $class, $args );
        $returned = $this->houseKeeper->findInDefaultArgs( $class, 'arg' );

        $this->assertSame( $arg, $returned->arg );

        $this->houseKeeper->removeFromDefaultArgs( $class, 'arg' );
        $this->assertFalse( $this->houseKeeper->findInDefaultArgs( $class, 'arg' )->found );
    }

    public function testThrowsErrorInDefaultArgsWithInvalidClass(): void {
        $class = 'My\Namespace\MyClass';

        $this->expectException( HouseKeeperError::class );
        $this->expectExceptionMessageIs( sprintf( 'Classe ou função "%s" não encontrada.', $class ) );

        // @phpstan-ignore argument.type ( valor inválido sendo passado para testes )
        $this->houseKeeper->setInDefaultArgs( $class, [] );
    }

    public function testThrowsErrorInDefaultArgsWithAbstractClass(): void {
        $class = EmptyAbstractClass::class;

        $this->expectException( HouseKeeperError::class );
        $this->expectExceptionMessageIs( sprintf( 'Classe "%s" é abstrata.', $class ) );

        $this->houseKeeper->setInDefaultArgs( $class, [] );
    }

    public function testThrowsErrorInDefaultArgsWithInvalidFunction(): void {
        $function = 'myFunction';

        $this->expectException( HouseKeeperError::class );
        $this->expectExceptionMessageIs( sprintf( 'Classe ou função "%s" não encontrada.', $function ) );

        // @phpstan-ignore argument.type ( valor inválido sendo passado para testes )
        $this->houseKeeper->setInDefaultArgs( $function, [] );
    }

    public function testThrowsErrorInDefaultArgsWithInvalidArgName(): void {
        $args = ['arg' => null, 'Arg' => null, '_arg' => null];

        $this->expectException( HouseKeeperError::class );
        $this->expectExceptionMessageIs( sprintf( 'Nome de argumento inválido "$%s" por não seguir o padrão de nomes de variáveis PHP.', '_arg' ) );

        $this->houseKeeper->setInDefaultArgs( ClassWithoutConstructor::class, $args );
    }

    public function testThrowsErrorWhenClassOrFunctionNotHasDefaultArgs(): void {
        $class = ClassWithoutConstructor::class;

        $this->expectException( HouseKeeperError::class );
        $this->expectExceptionMessageIs( sprintf( 'Classe ou função "%s" não possui argumentos pré-definidos.', $class ) );

        $this->houseKeeper->removeFromDefaultArgs( $class, 'arg' );
    }

    public function testIsSettingGettingAndRemovingBindings(): void {
        $interface = EmptyInterface::class;
        $class = ClassThatImplementAllInterfaces::class;

        $this->houseKeeper->setInBindings( $interface, $class );
        $this->assertSame( $class, $this->houseKeeper->findInBindings( $interface )->arg );

        $this->houseKeeper->removeFromBindings( $interface );
        $this->assertFalse( $this->houseKeeper->findInBindings( $interface )->found );
    }

    public function testThrowsErrorInBindingWithInvalidInterface(): void {
        $interface = 'My\Namespace\MyInterface';

        $this->expectException( HouseKeeperError::class );
        $this->expectExceptionMessageIs( sprintf( 'Interface ou classe abstrata "%s" não encontrada.', $interface ) );

        // @phpstan-ignore argument.type ( valor inválido sendo passado para testes )
        $this->houseKeeper->setInBindings( $interface, ClassWithoutConstructor::class );
    }

    public function testThrowsErrorInBindingWithInvalidAbstractClass(): void {
        $class = ClassWithoutConstructor::class;

        $this->expectException( HouseKeeperError::class );
        $this->expectExceptionMessageIs( sprintf( 'Interface ou classe abstrata "%s" não encontrada.', $class ) );

        $this->houseKeeper->setInBindings( $class, ClassWithoutConstructor::class );
    }

    public function testThrowsErrorInBindingWithInvalidClass(): void {
        $class = 'My\Namespace\MyClass';

        $this->expectException( HouseKeeperError::class );
        $this->expectExceptionMessageIs( sprintf( 'Classe "%s" não encontrada.', $class ) );

        // @phpstan-ignore argument.type ( valor inválido sendo passado para testes )
        $this->houseKeeper->setInBindings( EmptyInterface::class, $class );
    }

    public function testThrowsErrorInBindingWhenClassNotImplementsInterfaceOrExtendsAbstractClass(): void {
        $class = ClassWithoutConstructor::class;
        $interface = EmptyInterface::class;

        $this->expectException( HouseKeeperError::class );
        $this->expectExceptionMessageIs( sprintf( 'Classe "%s" não implementa a interface ou estende a classe abstrata "%s".', $class, $interface ) );

        $this->houseKeeper->setInBindings( $interface, $class );
    }

    public function testThrowsErrorInBindingWhenInterfaceOrAbstractClassNotHasBind(): void {
        $class = EmptyAbstractClass::class;

        $this->expectException( HouseKeeperError::class );
        $this->expectExceptionMessageIs( sprintf( 'Interface ou classe abstrata "%s" não possui um bind.', $class ) );

        $this->houseKeeper->removeFromBindings( $class );
    }

    public function testIsSettingGettingAndRemovingInstances(): void {
        $object = new ClassWithoutConstructor();
        $this->houseKeeper->setInInstances( $object );

        $this->assertSame( $object, $this->houseKeeper->findInInstances( ClassWithoutConstructor::class )->arg );

        $this->houseKeeper->removeFromInstances( ClassWithoutConstructor::class );
        $this->assertFalse( $this->houseKeeper->findInInstances( ClassWithoutConstructor::class )->found );
    }

    public function testThrowsErrorInInstancesWhenClassNotHasSavedInstance(): void {
        $class = ClassWithoutConstructor::class;

        $this->expectException( HouseKeeperError::class );
        $this->expectExceptionMessageIs( sprintf( 'Classe "%s" não possui nenhuma instância salva.', $class ) );

        $this->houseKeeper->removeFromInstances( $class );
    }
}
