<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid\Analysis;

use KeilielOliveira\AutoMaid\ValueObject\ArgSchema;

class ArgumentsAnalysis {
    /**
     * @return ArgSchema[]
     */
    public function analyze( string|\Closure $classOrFunction ): array {
        if ( is_string( $classOrFunction ) && class_exists( $classOrFunction ) ) {
            $reflection = new \ReflectionClass( $classOrFunction );
        } else {
            $reflection = new \ReflectionFunction( $classOrFunction );
        }

        $args = $this->getConstructorArgs( $reflection );

        if ( empty( $args ) ) {
            return $args;
        }

        return $this->buildSchema( $args );
    }

    /**
     * @param \ReflectionClass<object>|\ReflectionFunction $reflection
     *
     * @return \ReflectionParameter[]
     */
    private function getConstructorArgs( \ReflectionClass|\ReflectionFunction $reflection ): array {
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
    private function buildSchema( array $args ): array {
        $schema = [];

        foreach ( $args as $arg ) {
            $type = $arg->getType();

            if ( !$type instanceof \ReflectionUnionType ) {
                $schema[] = new ArgSchema( $arg->getName(), [$type instanceof \ReflectionNamedType ? $type->getName() : 'mixed'], $arg->isOptional() );

                continue;
            }

            $types = [];

            foreach ( $type->getTypes() as $t ) {
                $types[] = $t instanceof \ReflectionNamedType ? $t->getName() : 'mixed';
            }

            $schema[] = new ArgSchema( $arg->getName(), $types, $arg->isOptional() );
        }

        return $schema;
    }
}
