<?php

declare(strict_types=1);

use KeilielOliveira\AutoMaid\Analysis\ArgsAnalysis;
use KeilielOliveira\AutoMaid\ValueObject\ArgSchema;
use PHPUnit\Framework\TestCase;

final class ArgsAnalysisTest extends TestCase {
    private ArgsAnalysis $analyzer;

    protected function setUp(): void {
        $this->analyzer = new ArgsAnalysis();
    }

    public function testIsReturningEmptyArgsWhenClassHasNotConstructor(): void {
        $returned = $this->analyzer->analyze( ClassWithoutConstructor::class );

        $this->assertEmpty( $returned );
    }

    public function testIsReturningEmptyArgsWhenConstructorHasNotArgs(): void {
        $returned = $this->analyzer->analyze( ClassWithEmptyConstructor::class );

        $this->assertEmpty( $returned );
    }

    public function testIsReturningConstructorArgumentsSchema(): void {
        $returned = $this->analyzer->analyze( ClassWithAccessibleArgs::class );
        $expected = [
            new ArgSchema( 'id', ['int'], false ),
        ];

        $this->assertEquals( $expected, $returned );
    }

    public function testIsReturningCallableArgumentsSchema(): void {
        $expected = [
            new ArgSchema( 'arg', ['mixed'], false ),
        ];
        $returned = $this->analyzer->analyze( function ( $arg ): void {} );

        $this->assertEquals( $expected, $returned );
    }
}
