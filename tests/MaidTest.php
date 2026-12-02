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

    public function testThrowsErrorWhenClassNotFound(): void {
        $class = 'Invalid\Namespace\MyClass';

        $this->expectException( MaidError::class );
        $this->expectExceptionMessageIs( sprintf( '"%s" não é o nome de uma classe valida.', $class ) );

        // @phpstan-ignore argument.type
        $this->maid->new( $class );
    }

    public function testIsBuildingObjectWithEmptyConstructor(): void {
        $expected = new ClassWithEmptyConstructor();
        $returned = $this->maid->new( $expected::class );

        $this->assertEquals( $expected, $returned );
    }

    public function testIsBuildingObjectPassingArgsDirectly(): void {
        $expected = new ClassWithConstructorParameters( 10, 'str' );
        $returned = $this->maid->use( ['a' => 10, 'b' => 'str'] )->new( $expected::class );

        $this->assertEquals( $expected, $returned );
    }

    public function testIsBuildingObjectUsingOptionalArgs(): void {
        $expected = new ClassWithOptionalConstructorParameters();
        $returned = $this->maid->new( $expected::class );

        $this->assertEquals( $expected, $returned );
    }

    public function testThrowsErrorWhenInvalidArgsTypeIsPassed(): void {
        $class = ClassWithConstructorParameters::class;

        $this->expectException( MaidError::class );
        $this->expectExceptionMessageIs( sprintf( 'Argumento "$a" do construtor da classe "%s" possui um tipo invalido "bool", esperava-se um dos seguintes tipos (int).', $class ) );

        $this->maid->use( ['a' => false, 'b' => 'str'] )->new( $class );
    }

    public function testIsBuildingObjectAutoResolvingArgs(): void {
        $this->houseKeeper->setDefaultArgsTo( ClassWithConstructorParameters::class, [
            'a' => 10,
            'b' => 'str',
        ] );

        $expected = new ClassWithObjectsConstructorParameters(
            new ClassWithoutConstructor(),
            new ClassWithEmptyConstructor(),
            new ClassWithOptionalConstructorParameters(),
            new ClassWithConstructorParameters( 10, 'str' )
        );
        $returned = $this->maid->new( ClassWithObjectsConstructorParameters::class );

        $this->assertEquals( $expected, $returned );
    }

    public function testIsBuildingObjectWithPrevCreatedObject(): void {
        $this->maid->use( ['a' => 10, 'b' => 'str'] )->new( ClassWithConstructorParameters::class );

        $expected = new ClassWithObjectsConstructorParameters(
            new ClassWithoutConstructor(),
            new ClassWithEmptyConstructor(),
            new ClassWithOptionalConstructorParameters(),
            new ClassWithConstructorParameters( 10, 'str' )
        );
        $returned = $this->maid->new( ClassWithObjectsConstructorParameters::class );

        $this->assertEquals( $expected, $returned );
    }

    public function testIsBuildingObjectWhenNotFoundInstance(): void {
        $expected = new ClassWithoutConstructor();
        $returned = $this->maid->get( ClassWithoutConstructor::class );

        $this->assertEquals( $expected, $returned );
    }

    public function testThrowsErrorWithInvalidFunction(): void {
        $function = 'function_name';

        $this->expectException( MaidError::class );
        $this->expectExceptionMessageIs( sprintf( 'Função "%s" não encontrada.', $function ) );

        $this->maid->run( $function );
    }

    public function testIsReturningFunctionResult(): void {
        $expected = true;
        $returned = $this->maid->run( function (): bool {
            return true;
        } );

        $this->assertSame( $expected, $returned );
    }
}
