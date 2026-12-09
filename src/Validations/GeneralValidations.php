<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid\Validations;

use KeilielOliveira\AutoMaid\ValueObject\ErrorTemplate;

class GeneralValidations {
    public function hasClassOrFunction( string $classOrFunction, ErrorTemplate $error ): void {
        if ( !class_exists( $classOrFunction ) && !function_exists( $classOrFunction ) ) {
            throw new $error->class( sprintf( $error->message, $classOrFunction ) );
        }
    }

    /**
     * @param string[] $args
     */
    public function isValidArgsNames( array $args, ErrorTemplate $error ): void {
        foreach ( $args as $argName ) {
            if ( !preg_match( '/^[a-zA-Z][a-zA-Z0-9_]*$/', (string) $argName ) ) {
                throw new $error->class( sprintf( $error->message, $argName ) );
            }
        }
    }

    public function hasInterfaceOrAbstractClass( string $classOrInterface, ErrorTemplate $error ): void {
        if ( !interface_exists( $classOrInterface ) ) {
            if ( !class_exists( $classOrInterface ) || !( new \ReflectionClass( $classOrInterface )->isAbstract() ) ) {
                throw new $error->class( sprintf( $error->message, $classOrInterface ) );
            }
        }
    }

    public function hasClass( string $class, ErrorTemplate $error ): void {
        if ( !class_exists( $class ) ) {
            throw new $error->class( sprintf( $error->message, $class ) );
        }
    }

    public function isNonAbstractClass( string $class, ErrorTemplate $error ): void {
        if ( class_exists( $class ) && new \ReflectionClass( $class )->isAbstract() ) {
            throw new $error->class( sprintf( $error->message, $class ) );
        }
    }

    /**
     * @param class-string $classOrInterface
     * @param class-string $class
     */
    public function isValidBinding( string $classOrInterface, string $class, ErrorTemplate $error ): void {
        if ( interface_exists( $classOrInterface ) ) {
            if ( in_array( $classOrInterface, class_implements( $class ) ) ) {
                return;
            }
        }

        if ( is_subclass_of( $class, $classOrInterface ) ) {
            return;
        }

        throw new $error->class( sprintf( $error->message, $class, $classOrInterface ) );
    }

    /**
     * @phpstan-assert class-string $classOrInterface
     */
    public function hasClassOrInterface( string $classOrInterface, ErrorTemplate $error ): void {
        if ( !class_exists( $classOrInterface ) && !interface_exists( $classOrInterface ) ) {
            throw new $error->class( sprintf( $error->message, $classOrInterface ) );
        }
    }

    /**
     * @phpstan-assert callable $function
     */
    public function hasFunction( string|\Closure $function, ErrorTemplate $error ): void {
        if ( !$function instanceof \Closure && !function_exists( $function ) ) {
            throw new $error->class( sprintf( $error->message, $function ) );
        }
    }
}
