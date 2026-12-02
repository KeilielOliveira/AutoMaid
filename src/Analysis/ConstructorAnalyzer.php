<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid\Analysis;

use KeilielOliveira\AutoMaid\ValueObject\ArgSchema;

class ConstructorAnalyzer {
    /**
     * @param class-string $className
     *
     * @return ArgSchema[]
     */
    public function analyze( string $className ): array {
        $reflection = new \ReflectionClass( $className );
        $args = $this->getConstructorArgs( $reflection );

        if ( empty( $args ) ) {
            return $args;
        }

        return $this->buildSchema( $args );
    }

    /**
     * @param \ReflectionClass<object> $reflection
     *
     * @return \ReflectionParameter[]
     */
    private function getConstructorArgs( \ReflectionClass $reflection ): array {
        $constructor = $reflection->getConstructor();

        return null === $constructor ? [] : $constructor->getParameters();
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
