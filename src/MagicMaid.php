<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid;

use KeilielOliveira\AutoMaid\Errors\AutoMaidError;
use KeilielOliveira\AutoMaid\Errors\HouseKeeperError;
use KeilielOliveira\AutoMaid\Errors\MaidError;

class MagicMaid {
    private static function getMaid(): Maid {
        return House::getMaid();
    }

    /**
     * Define um conjunto de argumentos de prioridade máxima usados para a criação da próxima instância ou execução dá próxima função.
     * Esses argumentos são limpos após o uso, e devem seguir o padrão de nomenclatura de variáveis PHP.
     *
     * @param array<non-empty-string, mixed> $args
     *
     * @throws MaidError para erros no escopo da Maid
     */
    public static function use( array $args ): self {
        self::getMaid()->use( $args );

        return new self();
    }

    /**
     * Recupera uma instância da classe ou interface passada, caso não encontre uma, cria uma nova.
     *
     * @template T of object
     *
     * @param class-string<T> $classOrInterface
     *
     * @return T
     *
     * @throws MaidError        para erros no escopo da Maid
     * @throws HouseKeeperError para erros no escopo da HouseKeepe
     * @throws AutoMaidError    para erros gerais
     */
    public static function get( string $classOrInterface ): object {
        return self::getMaid()->get( $classOrInterface );
    }

    /**
     * Cria uma nova instância da classe ou interface passada.
     *
     * @template T of object
     *
     * @param class-string<T> $classOrInterface
     *
     * @return T
     *
     * @throws MaidError        para erros no escopo da Maid
     * @throws HouseKeeperError para erros no escopo da HouseKeepe
     * @throws AutoMaidError    para erros gerais
     */
    public static function new( string $classOrInterface ): object {
        return self::getMaid()->new( $classOrInterface );
    }

    /**
     * Executa a função passada e retorna o resultado.
     *
     * @param \Closure|callable-string $function
     *
     * @throws MaidError        para erros no escopo da Maid
     * @throws HouseKeeperError para erros no escopo da HouseKeepe
     * @throws AutoMaidError    para erros gerais
     */
    public function run( string|\Closure $function ): mixed {
        return self::getMaid()->run( $function );
    }
}
