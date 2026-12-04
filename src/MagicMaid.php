<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid;

use KeilielOliveira\AutoMaid\ValueObject\MagicInstances;

class MagicMaid {
    private static function getMaid(): Maid {
        return MagicInstances::getMaid();
    }

    /**
     * Defini um conjunto de argumentos usados na criação do próximo objeto ou execução da próxima função
     * Aplicavel somente ao primeiro nível, sem persistencia.
     *
     * @param array<non-empty-string, mixed> $args
     */
    public static function use( array $args ): self {
        self::getMaid()->use( $args );

        return new self();
    }

    /**
     * Recupera uma instância da classe recebida, caso não tenha uma, tenta criar a instância.
     *
     * @template T of object
     *
     * @param class-string<T> $class
     *
     * @return T
     */
    public static function get( string $class ): object {
        return self::getMaid()->get( $class );
    }

    /**
     * Cria uma nova instância da classe recebida.
     *
     * @template T of object
     *
     * @param class-string<T> $class
     *
     * @return T
     */
    public static function new( string $class ): object {
        return self::getMaid()->new( $class );
    }

    /**
     * Executa uma função retornando seu resultado.
     */
    public static function run( string|\Closure $function ): mixed {
        return self::getMaid()->run( $function );
    }
}
