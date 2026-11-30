<?php

declare(strict_types=1);

use KeilielOliveira\AutoMaid\Analysis\ConstructorAnalyzer;
use KeilielOliveira\AutoMaid\ValueObject\Parameter;
use PHPUnit\Framework\TestCase;

final class AnalyzerTest extends TestCase {
    private ConstructorAnalyzer $analyzer;

    protected function setUp(): void {
        $this->analyzer = new ConstructorAnalyzer();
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
            new Parameter( 'i', ['int'], false ),
        ];

        $this->assertEquals( $expected, $returned );
    }
}
