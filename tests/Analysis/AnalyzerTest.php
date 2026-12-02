<?php

declare(strict_types=1);

use KeilielOliveira\AutoMaid\Analysis\ConstructorAnalyzer;
use KeilielOliveira\AutoMaid\ValueObject\ArgSchema;
use PHPUnit\Framework\TestCase;

final class AnalyzerTest extends TestCase {
    private ConstructorAnalyzer $analyzer;

    protected function setUp(): void {
        $this->analyzer = new ConstructorAnalyzer();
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
        $returned = $this->analyzer->analyze( ClassWithConstructorParameters::class );
        $expected = [
            new ArgSchema( 'a', ['int'], false ),
            new ArgSchema( 'b', ['mixed'], false ),
        ];

        $this->assertEquals( $expected, $returned );
    }
}
