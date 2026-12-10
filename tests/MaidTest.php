<?php

declare(strict_types=1);

use KeilielOliveira\AutoMaid\Errors\MaidError;
use KeilielOliveira\AutoMaid\HouseKeeper;
use KeilielOliveira\AutoMaid\Maid;
use PHPUnit\Framework\TestCase;

final class MaidTest extends TestCase {
    private HouseKeeper $houseKeeper;
    private Maid $maid;

    protected function setUp(): void {
        $this->houseKeeper = new HouseKeeper();
        $this->maid = new Maid( $this->houseKeeper );
    }

    public function testThrowsErrorInUseWithInvalidArgsNames(): void {
        $this->expectException( MaidError::class );
        $this->expectExceptionMessageIs( sprintf( 'Nome de argumento inválido "$%s" por não seguir o padrão de nomes de variáveis PHP.', '_arg' ) );

        $this->maid->use( ['_arg' => null] );
    }

    public function testThrowsErrorWithInvalidClassOrInterface(): void {
        $classOrInterface = 'My\Namespace\MyClass';

        $this->expectException( MaidError::class );
        $this->expectExceptionMessageIs( sprintf( 'Classe ou interface "%s" não encontrada.', $classOrInterface ) );

        // @phpstan-ignore argument.type ( doc block somente sinaliza o esperado, argumento errado sendo usado para testes )
        $this->maid->get( $classOrInterface );
    }

    public function testThrowsErrorWhenInterfaceHasNotBind(): void {
        $interface = EmptyInterface::class;

        $this->expectException( MaidError::class );
        $this->expectExceptionMessageIs( sprintf( 'Interface "%s" não possui um bind.', $interface ) );

        $this->maid->get( $interface );
    }

    public function testThrowsErrorWhenAbstractClassHasNotBind(): void {
        $class = EmptyAbstractClass::class;

        $this->expectException( MaidError::class );
        $this->expectExceptionMessageIs( sprintf( 'Classe abstrata "%s" não possui um bind.', $class ) );

        $this->maid->get( $class );
    }

    public function testIsBuildingNewObjectOfClass(): void {
        $class = ClassWithoutConstructor::class;
        $object = $this->maid->new( $class );

        $this->assertInstanceOf( $class, $object );
    }

    public function testIsGettingBuiltObjects(): void {
        $class = ClassWithoutConstructor::class;
        $object = $this->maid->get( $class );

        $this->assertSame( $object, $this->maid->get( $class ) );
    }

    public function testIsBuildingObjectsFromInterfacesWithBind(): void {
        $interface = EmptyInterface::class;
        $this->houseKeeper->setInBindings( $interface, ClassThatImplementAllInterfaces::class );

        $object = $this->maid->get( $interface );
        $this->assertInstanceOf( $interface, $object );
    }

    public function testIsBuildingObjectsFromAbstractClassWithBind(): void {
        $class = EmptyAbstractClass::class;
        $this->houseKeeper->setInBindings( $class, ClassThatExtendsEmptyAbstractClass::class );

        $object = $this->maid->get( $class );
        $this->assertInstanceOf( $class, $object );
    }

    public function testIsBuildingObjectsFromClassWithBindInArgs(): void {
        $class = ClassThatDependsOnClassThatImplementsInterface::class;
        $this->houseKeeper->setInBindings( EmptyInterface::class, ClassThatImplementAllInterfaces::class );

        $object = $this->maid->get( $class );
        $this->assertInstanceOf( $class, $object );
    }

    public function testIsRunningFunctions(): void {
        $function = 'emptyFunction';
        $this->assertNull( $this->maid->run( $function ) );
        $this->assertNull( $this->maid->run( function (): null { return null; } ) );
    }

    public function testThrowsErrorWithInvalidFunction(): void {
        $function = 'invalidFunctionName';

        $this->expectException( MaidError::class );
        $this->expectExceptionMessageIs( sprintf( 'Função "%s" não encontrada.', $function ) );

        // @phpstan-ignore argument.type ( valor inválido sendo passado para testes )
        $this->maid->run( $function );
    }

    public function testIsBuildingObjectsWithOptionalArgs(): void {
        $class = ClassWithOptionalAndNullableArg::class;

        $object = $this->maid->new( $class );
        $this->assertInstanceOf( $class, $object );
    }

    public function testIsTryingAllTypesBeforeThrowsError(): void {
        $class = ClassWithArgThatAcceptMultipleObjectsTypes::class;
        $object = $this->maid->new( $class );

        $this->assertInstanceOf( ClassWithoutConstructor::class, $object->arg );
    }
}
