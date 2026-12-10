<?php

declare(strict_types=1);

use KeilielOliveira\AutoMaid\Errors\AutoMaidError;
use KeilielOliveira\AutoMaid\Errors\MaidError;
use KeilielOliveira\AutoMaid\Factories\ArgsFactory;
use KeilielOliveira\AutoMaid\HouseKeeper;
use KeilielOliveira\AutoMaid\ValueObject\ArgSchema;
use PHPUnit\Framework\TestCase;

final class ArgsFactoryTest extends TestCase {
    private HouseKeeper $houseKeeper;
    private ArgsFactory $argsFactory;

    protected function setUp(): void {
        $this->houseKeeper = new HouseKeeper();
        $this->argsFactory = new ArgsFactory( $this->houseKeeper );
    }

    public function testIsFindingArgsInArgsPassedDirectly(): void {
        $value = null;
        $args = ['arg' => $value];
        $schemas = [
            new ArgSchema( 'arg', [get_debug_type( $value )], false ),
        ];

        $this->assertSame( $args, $this->argsFactory->findArgs( ClassWithoutConstructor::class, $schemas, $args ) );
    }

    public function testThrowsErrorWithInvalidClass(): void {
        $class = 'My\Namespace\MyClass';

        $this->expectException( MaidError::class );
        $this->expectExceptionMessageIs( sprintf( 'Classe "%s" não encontrada.', $class ) );

        // @phpstan-ignore argument.type ( valor inválido sendo passado para testes )
        $this->argsFactory->findArgs( $class, [], [] );
    }

    public function testThrowsErrorWithInvalidSchema(): void {
        $this->expectException( AutoMaidError::class );
        $this->expectExceptionMessageIs( sprintf( 'Item "%s" dos esquemas de argumentos recebidos por "%s" não é um "%s".', 1, ArgsFactory::class, ArgSchema::class ) );

        // @phpstan-ignore argument.type ( para fins de teste, valores inválidos estão sendo usados )
        $this->argsFactory->findArgs( ClassWithoutConstructor::class, [
            new ArgSchema( 'arg', ['null'], false ),
            false,
        ], ['arg' => null] );
    }

    public function testIsFindingArgsInDifferentGroupsOfHouseKeeper(): void {
        $objectOne = new ClassWithAccessibleArgs( 1 );
        $objectTwo = new ClassWithAccessibleArgs( 2 );
        $objectThree = new ClassWithAccessibleArgs( 3 );
        $this->houseKeeper->setInDefaultArgs( ClassWithoutConstructor::class, ['arg' => $objectOne] );
        $this->houseKeeper->setInGeneralArgs( ['arg' => $objectTwo] );
        $this->houseKeeper->setInInstances( $objectThree );

        $args = [
            new ArgSchema( 'arg', [ClassWithAccessibleArgs::class], false ),
        ];

        $this->assertSame( ['arg' => $objectOne], $this->argsFactory->findArgs( ClassWithoutConstructor::class, $args, [] ) );
        $this->assertSame( ['arg' => $objectTwo], $this->argsFactory->findArgs( ClassWithEmptyConstructor::class, $args, [] ) );

        // removendo $arg dos argumentos gerais
        $this->houseKeeper->removeFromGeneralArgs( 'arg' );
        $this->assertSame( ['arg' => $objectThree], $this->argsFactory->findArgs( ClassWithEmptyConstructor::class, $args, [] ) );
    }

    public function testThrowsErrorWhenArgHasInvalidType(): void {
        $arg = 'arg';
        $class = ClassWithoutConstructor::class;
        $types = ['int', 'float'];
        $value = false;

        $this->expectException( MaidError::class );
        $this->expectExceptionMessageIs( sprintf( 'Argumento "$%s" da classe ou função "%s" esperava um dos seguintes tipos (%s), mas recebeu "%s".', $arg, $class, implode( '|', $types ), get_debug_type( $value ) ) );

        $this->argsFactory->findArgs( $class, [new ArgSchema( $arg, $types, false )], [$arg => $value] );
    }

    public function testIsValidatingArgType(): void {
        $args = ['arg' => 1];
        $schemas = [
            new ArgSchema( 'arg', [get_debug_type( 1.0 )], false ),
        ];

        $this->assertSame( $args, $this->argsFactory->findArgs( ClassWithoutConstructor::class, $schemas, $args ) );
    }

    public function testIsAutoResolvingArgs(): void {
        $class = ClassThatRequireClassWithouConstructor::class;
        $schemas = [new ArgSchema( 'arg', [$class], false )];

        $object = $this->argsFactory->findArgs( ClassWithEmptyConstructor::class, $schemas, [] );
        $this->assertInstanceOf( $class, $object['arg'] );
    }

    public function testThrowsErrorWhenArgumentNotFoundAndIsNotPossibleAutoResolve(): void {
        $class = ClassWithoutConstructor::class;

        $this->expectException( MaidError::class );
        $this->expectExceptionMessageIs( sprintf( 'Argumento "$%s" da classe "%s" não pode ser resolvido.', 'arg', $class ) );

        $schemas = [
            new ArgSchema( 'arg', ['int'], false ),
        ];
        $this->argsFactory->findArgs( $class, $schemas, [] );
    }

    public function testIsIgnoringOptionalArguments(): void {
        $schemas = [
            new ArgSchema( 'arg', ['int'], true ),
        ];

        $this->assertEmpty( $this->argsFactory->findArgs( ClassWithoutConstructor::class, $schemas, [] ) );
    }

    public function testThrowsErrorWhenInLoop(): void {
        $class = LoopClassEnd::class;
        $arg = 'start';

        $this->expectException( MaidError::class );
        $this->expectExceptionMessageIs( sprintf( 'Loop detectado no argumento "$%s" da classe "%s".', $arg, $class ) );

        $schemas = [
            new ArgSchema( 'arg', [LoopClassStart::class], false ),
        ];
        $this->argsFactory->findArgs( ClassWithoutConstructor::class, $schemas, [] );
    }

    public function testIsCleaningTrace(): void {
        $class = ClassWithoutConstructor::class;
        $schemas = [
            new ArgSchema( 'arg', [$class], false ),
        ];

        $this->argsFactory->findArgs( ClassWithEmptyConstructor::class, $schemas, ['arg' => new $class()] );
        $response = $this->argsFactory->findArgs( ClassWithEmptyConstructor::class, $schemas, ['arg' => new $class()] );

        $this->assertNotEmpty( $response );
    }

    public function testIsAcceptingAllTypesInMixedType(): void {
        $class = ClassWithoutConstructor::class;
        $schemas = [
            new ArgSchema( 'argA', ['mixed'], false ),
        ];

        $response = $this->argsFactory->findArgs( $class, $schemas, ['argA' => false, 'argB' => null] );
        $this->assertSame( ['argA' => false], $response );
    }
}
