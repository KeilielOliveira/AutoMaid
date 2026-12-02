<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid;

use KeilielOliveira\AutoMaid\Analysis\ConstructorAnalyzer;
use KeilielOliveira\AutoMaid\Errors\HouseKeeperError;
use KeilielOliveira\AutoMaid\Errors\MaidError;
use KeilielOliveira\AutoMaid\ValueObject\ArgSchema;

class Maid {
    private ConstructorAnalyzer $analyzer;

    /** @var mixed[] */
    private array $args;

    public function __construct( private readonly HouseKeeper $houseKeeper = new HouseKeeper() ) {
        $this->analyzer = new ConstructorAnalyzer();
    }

    /**
     * @param mixed[] $args
     */
    public function use( array $args ): self {
        $this->args = $args;

        return $this;
    }

    /**
     * @param class-string $class
     */
    public function get( string $class ): object {
        $this->validateClass( $class );

        try {
            return $this->houseKeeper->getInstance( $class );
        } catch ( \Throwable $e ) {
            return $this->new( $class );
        }
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $class
     *
     * @return T
     */
    public function new( string $class ): object {
        $this->validateClass( $class );

        $schemas = $this->analyzer->analyze( $class );
        $args = $this->getArgs( $class, $schemas );

        $this->args = [];
        $object = new $class( ...$args );
        $this->houseKeeper->setInstance( $object );

        return $object;
    }

    private function validateClass( string $class ): void {
        if ( !class_exists( $class ) ) {
            throw new MaidError( sprintf( '"%s" não é o nome de uma classe valida.', $class ) );
        }
    }

    /**
     * @param class-string $class
     * @param ArgSchema[]  $schemas
     *
     * @return mixed[]
     */
    private function getArgs( string $class, array $schemas ): array {
        $args = [];

        foreach ( $schemas as $schema ) {
            if ( isset( $this->args[$schema->name] ) ) {
                $arg = $this->args[$schema->name];
            } else {
                try {
                    $arg = $this->houseKeeper->findArg( $class, $schema );
                } catch ( HouseKeeperError $e ) {
                    if ( !$schema->isOptional ) {
                        throw $e;
                    }

                    continue;
                }
            }

            if ( !in_array( get_debug_type( $arg ), $schema->type ) && !in_array( 'mixed', $schema->type ) ) {
                $messageArgs = [$schema->name, $class, get_debug_type( $arg ), implode( '|', $schema->type )];

                throw new MaidError( sprintf( 'Argumento "$%s" do construtor da classe "%s" possui um tipo invalido "%s", esperava-se um dos seguintes tipos (%s).', ...$messageArgs ) );
            }

            $args[$schema->name] = $arg;
        }

        return $args;
    }
}
