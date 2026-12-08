<?php

declare(strict_types=1);

class ClassWithoutConstructor {
}

class ClassWithEmptyConstructor {
    public function __construct() {
    }
}

interface EmptyInterface {
}

class ClassThatImplementAllInterfaces implements EmptyInterface {
}

abstract class EmptyAbstractClass {
}

class ClassWithOptionalConstructorArgs {
    // @phpstan-ignore-next-line ( ignorando erro de parâmetro não usado )
    public function __construct( int $a = 10 ) {
    }
}

class ClassWithConstructorArgs {
    // @phpstan-ignore-next-line ( ignorando erro de parâmetro não usado )
    public function __construct( int $a, $b ) {
    }
}

class ClassWithObjectsConstructorArgs {
    // @phpstan-ignore-next-line ( ignorando erro de parâmetro não usado )
    public function __construct( ClassWithoutConstructor $a, ClassWithEmptyConstructor $b, ClassWithOptionalConstructorArgs $c, ClassWithConstructorArgs $d ) {
    }
}

class ClassWithLoopDependenciesStart {
    // @phpstan-ignore-next-line ( ignorando erro de parâmetro não usado )
    public function __construct( ClassWithLoopDependenciesMiddle $middle ) {
    }
}

class ClassWithLoopDependenciesMiddle {
    // @phpstan-ignore-next-line ( ignorando erro de parâmetro não usado )
    public function __construct( ClassWithLoopDependenciesEnd $end ) {
    }
}

class ClassWithLoopDependenciesEnd {
    // @phpstan-ignore-next-line ( ignorando erro de parâmetro não usado )
    public function __construct( ClassWithLoopDependenciesStart $start ) {
    }
}

class ClassWithNullArgType {
    // @phpstan-ignore-next-line ( ignorando erro de parâmetro não usado )
    public function __construct( ?int $arg ) {
    }
}

interface BindInterface {
}

class ClassWithBindInterface implements BindInterface {
}

class ClassWithLoopInterface implements BindInterface {
    // @phpstan-ignore-next-line ( ignorando erro de parâmetro não usado )
    public function __construct( BindInterface $interface ) {
    }
}

abstract class AbstractClass {
}

class ClassThatExtendsAbstractClass extends AbstractClass {
}
