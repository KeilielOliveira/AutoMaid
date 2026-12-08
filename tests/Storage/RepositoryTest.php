<?php

declare(strict_types=1);

use KeilielOliveira\AutoMaid\Errors\RepositoryError;
use KeilielOliveira\AutoMaid\Storage\Repository;
use PHPUnit\Framework\TestCase;

final class RepositoryTest extends TestCase {
    private Repository $repository;

    protected function setUp(): void {
        $this->repository = new Repository();
    }

    public function testIsSettingGettingAndRemovingDefaultArgsTo(): void {
        $arg = null;
        $args = ['arg' => $arg];
        $class = ClassWithoutConstructor::class;

        $this->repository->setInDefaultArgs( $class, $args );
        $returned = $this->repository->findInDefaultArgs( $class, 'arg' );

        $this->assertSame( $arg, $returned->arg );

        $this->repository->removeFromDefaultArgs( $class, 'arg' );
        $this->assertFalse( $this->repository->findInDefaultArgs( $class, 'arg' )->found );
    }

    public function testThrowsErrorInDefaultArgsWithInvalidClass(): void {
        $class = 'My\Namespace\MyClass';

        $this->expectException( RepositoryError::class );
        $this->expectExceptionMessageIs( sprintf( 'Classe ou função "%s" não encontrada.', $class ) );

        $this->repository->setInDefaultArgs( $class, [] );
    }

    public function testThrowsErrorInDefaultArgsWithAbstractClass(): void {
        $class = EmptyAbstractClass::class;

        $this->expectException( RepositoryError::class );
        $this->expectExceptionMessageIs( sprintf( 'Classe "%s" é abstrata.', $class ) );

        $this->repository->setInDefaultArgs( $class, [] );
    }

    public function testThrowsErrorInDefaultArgsWithInvalidFunction(): void {
        $function = 'myFunction';

        $this->expectException( RepositoryError::class );
        $this->expectExceptionMessageIs( sprintf( 'Classe ou função "%s" não encontrada.', $function ) );

        $this->repository->setInDefaultArgs( $function, [] );
    }

    public function testThrowsErrorInDefaultArgsWithInvalidArgName(): void {
        $args = ['arg' => null, 'Arg' => null, '_arg' => null];

        $this->expectException( RepositoryError::class );
        $this->expectExceptionMessageIs( sprintf( 'Nome de argumento inválido "$%s" por não seguir o padrão de nomes de variáveis PHP.', '_arg' ) );

        $this->repository->setInDefaultArgs( ClassWithoutConstructor::class, $args );
    }

    public function testThrowsErrorWhenClassOrFunctionNotHasDefaultArgs(): void {
        $class = ClassWithoutConstructor::class;

        $this->expectException( RepositoryError::class );
        $this->expectExceptionMessageIs( sprintf( 'Classe ou função "%s" não possui argumentos pré-definidos.', $class ) );

        $this->repository->removeFromDefaultArgs( $class, 'arg' );
    }

    public function testIsSettingGettingAndRemovingBindings(): void {
        $interface = EmptyInterface::class;
        $class = ClassThatImplementAllInterfaces::class;

        $this->repository->setInBindings( $interface, $class );
        $this->assertSame( $class, $this->repository->findInBindings( $interface )->arg );

        $this->repository->removeFromBindings( $interface );
        $this->assertFalse( $this->repository->findInBindings( $interface )->found );
    }

    public function testThrowsErrorInBindingWithInvalidInterface(): void {
        $interface = 'My\Namespace\MyInterface';

        $this->expectException( RepositoryError::class );
        $this->expectExceptionMessageIs( sprintf( 'Interface ou classe abstrata "%s" não encontrada.', $interface ) );

        $this->repository->setInBindings( $interface, ClassWithoutConstructor::class );
    }

    public function testThrowsErrorInBindingWithInvalidAbstractClass(): void {
        $class = ClassWithoutConstructor::class;

        $this->expectException( RepositoryError::class );
        $this->expectExceptionMessageIs( sprintf( 'Interface ou classe abstrata "%s" não encontrada.', $class ) );

        $this->repository->setInBindings( $class, ClassWithoutConstructor::class );
    }

    public function testThrowsErrorInBindingWithInvalidClass(): void {
        $class = 'My\Namespace\MyClass';

        $this->expectException( RepositoryError::class );
        $this->expectExceptionMessageIs( sprintf( 'Classe "%s" não encontrada.', $class ) );

        $this->repository->setInBindings( EmptyInterface::class, $class );
    }

    public function testThrowsErrorInBindingWhenClassNotImplementsInterfaceOrExtendsAbstractClass(): void {
        $class = ClassWithoutConstructor::class;
        $interface = EmptyInterface::class;

        $this->expectException( RepositoryError::class );
        $this->expectExceptionMessageIs( sprintf( 'Classe "%s" não implementa a interface ou estende a classe abstrata "%s".', $class, $interface ) );

        $this->repository->setInBindings( $interface, $class );
    }

    public function testThrowsErrorInBindingWhenInterfaceOrAbstractClassNotHasBind(): void {
        $class = EmptyAbstractClass::class;

        $this->expectException( RepositoryError::class );
        $this->expectExceptionMessageIs( sprintf( 'Interface ou classe abstrata "%s" não possui um bind.', $class ) );

        $this->repository->removeFromBindings( $class );
    }

    public function testIsSettingGettingAndRemovingInstances(): void {
        $object = new ClassWithoutConstructor();
        $this->repository->setInInstances( $object );

        $this->assertSame( $object, $this->repository->findInInstances( ClassWithoutConstructor::class )->arg );

        $this->repository->removeFromInstances( ClassWithoutConstructor::class );
        $this->assertFalse( $this->repository->findInInstances( ClassWithoutConstructor::class )->found );
    }

    public function testThrowsErrorInInstancesWhenClassNotHasSavedInstance(): void {
        $class = ClassWithoutConstructor::class;

        $this->expectException( RepositoryError::class );
        $this->expectExceptionMessageIs( sprintf( 'Classe "%s" não possui nenhuma instância salva.', $class ) );

        $this->repository->removeFromInstances( $class );
    }
}
