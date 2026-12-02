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
        $class = 'Invalid\Namespace\Class';

        $this->expectException( RepositoryError::class );
        $this->expectExceptionMessageIs( sprintf( 'Classe ou função "%s" não encontrada.', $class ) );

        $this->repository->setDefaultArgsTo( $class, [] );
    }

    public function testThrowsErrorWhenSearchByInexistentDefaultClassArgs(): void {
        $class = ClassWithoutConstructor::class;

        $this->expectException( RepositoryError::class );
        $this->expectExceptionMessageIs( sprintf( 'Nenhum argumento padrão encontrado para "%s".', $class ) );

        $this->repository->findInDefaultArgs( $class, '_' );
    }

    public function testThrowsErrorWhenSearchByInexistentDefaultArgInClassArgs(): void {
        $class = ClassWithoutConstructor::class;
        $arg = 'arg';
        $this->repository->setDefaultArgsTo( $class, [] );

        $this->expectException( RepositoryError::class );
        $this->expectExceptionMessageIs( sprintf( 'Argumento "%s" não encontrado nos argumentos padrão da classe "%s".', $arg, $class ) );

        $this->repository->findInDefaultArgs( $class, $arg );
    }

    public function testIsSettingAndGettingDefaultArgs(): void {
        $args = ['a' => true, 'b' => 10];
        $this->repository->setDefaultArgsTo( $this::class, $args );

        $expected = true;
        $returned = $this->repository->findInDefaultArgs( $this::class, 'a' );

        $this->assertSame( $expected, $returned );
    }

    public function testThrowsErrorWithInvalidName(): void {
        $arg = ' _ ';

        $this->expectException( RepositoryError::class );
        $this->expectExceptionMessageIs( sprintf( 'Nome de argumento invalido "%s".', trim( $arg ) ) );

        $this->repository->setInGeneralArgs( [$arg => null] );
    }

    public function testThrowsErrorWhenSearchByInexistentGeneralArg(): void {
        $arg = 'arg';

        $this->expectException( RepositoryError::class );
        $this->expectExceptionMessageIs( sprintf( 'Argumento "%s" não encontrado nos argumentos gerais.', $arg ) );

        $this->repository->findInGeneralArgs( $arg );
    }

    public function testIsSettingAndGettingGeneralArgs(): void {
        $this->repository->setInGeneralArgs( ['a' => true] );

        $expected = true;
        $returned = $this->repository->findInGeneralArgs( 'a' );

        $this->assertSame( $expected, $returned );
    }

    public function testIsSettingAndGettingInstances(): void {
        $this->repository->setInstance( $this );
        $returned = $this->repository->getInstance( $this::class );

        $this->assertSame( $this, $returned );
    }

    public function testThrowsErrorWhenSearchByInexistentInstance(): void {
        $class = $this::class;

        $this->expectException( RepositoryError::class );
        $this->expectExceptionMessageIs( sprintf( 'Nenhuma instância encontrada para a classe "%s".', $class ) );

        $this->repository->getInstance( $this::class );
    }
}
