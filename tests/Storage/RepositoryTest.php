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

    public function testThrowsErrorWithInvalidClassName(): void {
        $class = 'Invalid\Namespace\ClassName';

        $this->expectException( RepositoryError::class );
        $this->expectExceptionMessageIs( sprintf( 'Classe ou função "%s" não encontrada.', $class ) );

        $this->repository->setInDefaultArgs( $class, [] );
    }

    public function testThrowsErrorWithInvalidArgName(): void {
        $class = ClassWithoutConstructor::class;
        $args = ['_' => null];

        $this->expectException( RepositoryError::class );
        $this->expectExceptionMessageIs( sprintf( 'Nome de argumento inválido "%s".', '_' ) );

        $this->repository->setInDefaultArgs( $class, $args );
    }

    public function testThrowsErrorWithInvalidFunctionName(): void {
        $function = 'invalid_function_name';

        $this->expectException( RepositoryError::class );
        $this->expectExceptionMessageIs( sprintf( 'Classe ou função "%s" não encontrada.', $function ) );

        $this->repository->setInDefaultArgs( $function, [] );
    }

    /**
     * Incluso o teste de se o Repository consegue encontrar valores NULL.
     */
    public function testIsSettingAndGettingDefaultArgsToClass(): void {
        $class = ClassWithoutConstructor::class;
        $function = 'functionWithoutArgs';
        $args = ['arg' => null];

        $this->repository->setInDefaultArgs( $class, $args );
        $this->repository->setInDefaultArgs( $function, $args );

        $expected = ['found' => true, 'response' => null];
        $this->assertArraysAreEqual( $expected, $this->repository->findInDefaultArgs( $class, 'arg' ) );
        $this->assertArraysAreEqual( $expected, $this->repository->findInDefaultArgs( $function, 'arg' ) );
    }

    /**
     * Lógica dos outros getters são semelhantes, então este teste serve para os demais.
     */
    public function testReturnsFalseWhenArgNotFoundInDefaultArgsTo(): void {
        $class = ClassWithoutConstructor::class;
        $this->repository->setInDefaultArgs( $class, [] );

        $expected = ['found' => false];
        $this->assertArraysAreEqual( $expected, $this->repository->findInDefaultArgs( $class, 'arg' ) );
    }

    /**
     * Incluso o teste de se o Repository consegue encontrar valores NULL.
     */
    public function testIsSettingAndGettingGeneralArgs(): void {
        $args = ['arg' => null];

        $this->repository->setInGeneralArgs( $args );

        $expected = ['found' => true, 'response' => null];
        $this->assertArraysAreEqual( $expected, $this->repository->findInGeneralArgs( 'arg' ) );
    }

    public function testThrowsErrorWhenBindClassNotImplementsInterface(): void {
        $class = ClassWithoutConstructor::class;
        $interface = BindInterface::class;

        $this->expectException( RepositoryError::class );
        $this->expectExceptionMessageIs( sprintf( 'Classe "%s" não implementa a interface "%s".', $class, $interface ) );

        $this->repository->setInBindings( $interface, $class );
    }
}
