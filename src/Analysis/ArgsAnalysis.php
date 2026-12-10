<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid\Analysis;

use KeilielOliveira\AutoMaid\ValueObject\ArgSchema;

class ArgsAnalysis {
    /**
     * @return ArgSchema[]
     */
    public function analyze( string|\Closure $classOrFunction ): array {
        if ( is_string( $classOrFunction ) && class_exists( $classOrFunction ) ) {
            $reflection = new \ReflectionClass( $classOrFunction );
        } else {
            $reflection = new \ReflectionFunction( $classOrFunction );
        }

        $args = $this->getArgs( $reflection );

        if ( empty( $args ) ) {
            return $args;
        }

        return $this->buildArgsSchema( $args );
    }

    /**
     * @param \ReflectionClass<object>|\ReflectionFunction $reflection
     *
     * @return \ReflectionParameter[]
     */
    private function getArgs( \ReflectionClass|\ReflectionFunction $reflection ): array {
        if ( $reflection instanceof \ReflectionClass ) {
            $constructor = $reflection->getConstructor();

            return null === $constructor ? [] : $constructor->getParameters();
        }

        return $reflection->getParameters();
    }

    /**
     * @param \ReflectionParameter[] $args
     *
     * @return ArgSchema[]
     */
    private function buildArgsSchema( array $args ): array {
        $schema = [];

        foreach ( $args as $arg ) {
            $type = $arg->getType();
            $types = [];

            echo get_debug_type( $type );

            if ( !$type instanceof \ReflectionUnionType ) {
                if ( $type instanceof \ReflectionNamedType ) {
                    $types[] = $type->getName();

                    if ( $type->allowsNull() ) {
                        $types[] = 'null';
                    }
                } else {
                    $types = ['mixed'];
                }

                $schema[] = new ArgSchema( $arg->getName(), $types, $arg->isOptional() );

                continue;
            }

            $types = [];

            foreach ( $type->getTypes() as $t ) {
                $types[] = $t instanceof \ReflectionNamedType ? $t->getName() : 'mixed';

                if ( $t->allowsNull() ) {
                    $types[] = 'null';
                }
            }

            $schema[] = new ArgSchema( $arg->getName(), $types, $arg->isOptional() );
        }

        return $schema;
    }
}
