<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid\ValueObject;

use KeilielOliveira\AutoMaid\Errors\AutoMaidError;

class ErrorTemplate {
    /**
     * @param class-string<AutoMaidError> $class
     */
    public function __construct( public readonly string $class, public readonly string $message ) {
        if ( !is_subclass_of( $class, AutoMaidError::class ) ) {
            throw new AutoMaidError( sprintf( '"%s" não é um AutoMaidError.', $class ) );
        }
    }
}
