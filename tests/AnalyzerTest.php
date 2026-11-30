<?php

declare(strict_types=1);

use KeilielOliveira\AutoMaid\Analyzer;
use KeilielOliveira\AutoMaid\ValueObject\Argument;
use PHPUnit\Framework\TestCase;

final class AnalyzerTest extends TestCase {
    private Analyzer $analyzer;

    protected function setUp(): void {
        $this->analyzer = new Analyzer();
    }

    public function testIsReturningEmptyArgsWhenClassHasNotConstructor(): void {
        $returned = $this->analyzer->analyze( A::class );

        $this->assertEmpty( $returned );
    }

    public function testIsReturningEmptyArgsWhenConstructorHasNotArgs(): void {
        $returned = $this->analyzer->analyze( B::class );

        $this->assertEmpty( $returned );
    }

    public function testIsReturningConstructorArgumentsSchema(): void {
        $returned = $this->analyzer->analyze( C::class );
        $expected = [
            new Argument( 'a', [A::class], false ),
            new Argument( 'b', [B::class], false ),
            new Argument( 'id', ['int'], false ),
        ];

        $this->assertEquals( $expected, $returned );
    }
}
