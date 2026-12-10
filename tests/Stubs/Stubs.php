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

class ClassThatDependsOnClassThatImplementsInterface {
    // @phpstan-ignore constructor.unusedParameter
    public function __construct( ClassThatImplementAllInterfaces $arg ) {
    }
}

abstract class EmptyAbstractClass {
}

class ClassWithAccessibleArgs {
    public function __construct( public readonly int $id ) {
    }
}

class ClassThatExtendsEmptyAbstractClass extends EmptyAbstractClass {
}

class ClassThatRequireClassWithouConstructor {
    // @phpstan-ignore constructor.unusedParameter
    public function __construct( ClassWithoutConstructor $arg ) {
    }
}

function emptyFunction(): null {
    return null;
}

class LoopClassStart {
    // @phpstan-ignore constructor.unusedParameter
    public function __construct( LoopClassMiddle $middle ) {
    }
}

class LoopClassMiddle {
    // @phpstan-ignore constructor.unusedParameter
    public function __construct( LoopClassEnd $end ) {
    }
}

class LoopClassEnd {
    // @phpstan-ignore constructor.unusedParameter
    public function __construct( LoopClassStart $start ) {
    }
}

class ClassWithOptionalAndNullableArg {
    // @phpstan-ignore constructor.unusedParameter
    public function __construct( ?ClassWithAccessibleArgs $arg = null ) {
    }
}

class ClassWithArgThatAcceptMultipleObjectsTypes {
    public function __construct( public readonly ClassWithAccessibleArgs|ClassWithoutConstructor $arg ) {
    }
}
