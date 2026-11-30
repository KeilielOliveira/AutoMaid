<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid;

use KeilielOliveira\AutoMaid\ValueObject\Argument;

class Analyzer {
    /**
     * @param class-string $className
     *
     * @return mixed[]
     */
    public function analyze( string $className ): array {
        $reflection = new \ReflectionClass( $className );
        $arguments = $this->getConstructorArgs( $reflection );

        if ( empty( $arguments ) ) {
            return $arguments;
        }

        return $this->buildSchema( $arguments );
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
     * @param \ReflectionParameter[] $arguments
     *
     * @return Argument[]
     */
    private function buildSchema( array $arguments ): array {
        $schema = [];

        foreach ( $arguments as $arg ) {
            $type = $arg->getType();

            if ( !$type instanceof \ReflectionUnionType ) {
                $schema[] = new Argument( $arg->getName(), [$type instanceof \ReflectionNamedType ? $type->getName() : 'mixed'], $arg->isOptional() );

                continue;
            }

            $types = [];

            foreach ( $type->getTypes() as $t ) {
                $types[] = $t instanceof \ReflectionNamedType ? $t->getName() : 'mixed';
            }

            $schema[] = new Argument( $arg->getName(), $types, $arg->isOptional() );
        }

        return $schema;
    }
}
