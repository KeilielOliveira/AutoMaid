<?php

declare(strict_types=1);

class A {
}

class B {
    public function __construct() {
    }
}

class C {
    // @phpstan-ignore-next-line ( ignorando erro de parâmetro não usado )
    public function __construct( int $i ) {
    }
}

class D {
    // @phpstan-ignore-next-line ( ignorando erro de parâmetro não usado )
    public function __construct( A $a, B $b, C $c ) {
    }
}
