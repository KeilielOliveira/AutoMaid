<?php

declare(strict_types=1);

class ClassWithoutConstructor {
}

class ClassWithEmptyConstructor {
    public function __construct() {
    }
}

class ClassWithOptionalConstructorParameters {
    // @phpstan-ignore-next-line ( ignorando erro de parâmetro não usado )
    public function __construct( int $a = 10 ) {
    }
}

class ClassWithConstructorParameters {
    // @phpstan-ignore-next-line ( ignorando erro de parâmetro não usado )
    public function __construct( int $a, $b ) {
    }
}

class ClassWithObjectsConstructorParameters {
    // @phpstan-ignore-next-line ( ignorando erro de parâmetro não usado )
    public function __construct( ClassWithoutConstructor $a, ClassWithEmptyConstructor $b, ClassWithOptionalConstructorParameters $c, ClassWithConstructorParameters $d ) {
    }
}
