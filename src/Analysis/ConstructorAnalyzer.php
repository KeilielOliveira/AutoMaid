<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid\Analysis;

use KeilielOliveira\AutoMaid\ValueObject\Parameter;

class ConstructorAnalyzer {
    /**
     * @param class-string $className
     *
     * @return Parameter[]
     */
    public function analyze( string $className ): array {
        $reflection = new \ReflectionClass( $className );
        $parameters = $this->getConstructorArgs( $reflection );

        if ( empty( $parameters ) ) {
            return $parameters;
        }

        return $this->buildSchema( $parameters );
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
     * @param \ReflectionParameter[] $parameters
     *
     * @return Parameter[]
     */
    private function buildSchema( array $parameters ): array {
        $schema = [];

        foreach ( $parameters as $arg ) {
            $type = $arg->getType();

            if ( !$type instanceof \ReflectionUnionType ) {
                $schema[] = new Parameter( $arg->getName(), [$type instanceof \ReflectionNamedType ? $type->getName() : 'mixed'], $arg->isOptional() );

                continue;
            }

            $types = [];

            foreach ( $type->getTypes() as $t ) {
                $types[] = $t instanceof \ReflectionNamedType ? $t->getName() : 'mixed';
            }

            $schema[] = new Parameter( $arg->getName(), $types, $arg->isOptional() );
        }

        return $schema;
    }
}
