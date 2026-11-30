<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid;

use KeilielOliveira\AutoMaid\Analysis\ConstructorAnalyzer;
use KeilielOliveira\AutoMaid\Instance\ObjectBuilder;

class Maid {
    private ConstructorAnalyzer $analyzer;
    private ObjectBuilder $builder;

    public function __construct( private readonly HouseKeeper $houseKeeper ) {
        $this->analyzer = new ConstructorAnalyzer();
        $this->builder = new ObjectBuilder( $houseKeeper );
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $className
     *
     * @return T
     */
    public function new( string $className ): object {
        $parameters = $this->analyzer->analyze( $className );

        return $this->builder->buildObject( $className, $parameters );
    }
}
