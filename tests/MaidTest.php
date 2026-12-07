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

    public function testThrowsErrorWithInvalidArgName(): void {
        $args = ['_' => null];

        $this->expectException( MaidError::class );
        $this->expectExceptionMessageIs( sprintf( 'Nome de argumento inválido "$%s", nomes de argumentos devem seguir o padrão PHP.', '_' ) );

        $this->maid->use( $args );
    }

    /**
     * Inclui o teste para verificar se Maid consegue recuperar valores NULL.
     * Serve como teste para criação de novos objetos.
     */
    public function testIsUsingArgsPassedWithUseMethod(): void {
        $args = ['a' => 10, 'b' => null];

        $object = $this->maid->use( $args )->new( ClassWithConstructorArgs::class );

        $this->assertInstanceOf( ClassWithConstructorArgs::class, $object );
    }

    public function testIsGettingPrevBuiltObjects(): void {
        $class = ClassWithoutConstructor::class;

        $newObject = $this->maid->get( $class );
        $this->assertInstanceOf( $class, $newObject );

        $object = $this->maid->get( $class );
        $this->assertSame( $newObject, $object );
    }

    public function testThrowsErrorWhenArgHasInvalidType(): void {
        $args = ['a' => false];
        $class = ClassWithConstructorArgs::class;

        $messageArgs = ['a', $class, get_debug_type( false ), get_debug_type( 10 )];
        $this->expectException( MaidError::class );
        $this->expectExceptionMessageIs( sprintf( 'Argumento "$%s" do construtor da classe ou função "%s" possui um tipo invalido "%s", esperava-se um dos seguintes tipos (%s).', ...$messageArgs ) );

        $this->maid->use( $args )->new( $class );
    }

    public function testIsRunningFunctions(): void {
        $expected = 10;
        $this->assertSame( $expected, $this->maid->use( ['arg' => $expected] )->run( 'functionThatReturnArg' ) );
    }

    public function testIsAcceptingNullValuesPassedWithUseMethod(): void {
        $args = ['arg' => null];

        $object = $this->maid->use( $args )->new( ClassWithNullArgType::class );

        $this->assertInstanceOf( ClassWithNullArgType::class, $object );
    }

    public function testIsGettingObjectsWithBind(): void {
        $interface = BindInterface::class;
        $this->houseKeeper->bind( $interface, ClassWithBindInterface::class );

        $object = $this->maid->new( ClassWithBindInterface::class );
        $newObject = $this->maid->get( $interface );

        $this->assertSame( $object, $newObject );
    }
}
