<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid;

use KeilielOliveira\AutoMaid\Errors\HouseKeeperError;
use KeilielOliveira\AutoMaid\ValueObject\ArgValue;

class MagicHouseKeeper {
    private static function getHouseKeeper(): HouseKeeper {
        return House::getHouseKeeper();
    }

    /**
     * Defini um conjunto de argumentos padrão para a classe ou função passada.
     *
     * @param class-string|callable-string   $classOrFunction
     * @param array<non-empty-string, mixed> $args
     *
     * @throws HouseKeeperError para erros no escopo da HouseKeeper
     */
    public static function setInDefaultArgs( string $classOrFunction, array $args ): void {
        self::getHouseKeeper()->setInDefaultArgs( $classOrFunction, $args );
    }

    /**
     * Remove um conjunto de argumentos padrão da classe passada.
     *
     * @param class-string|callable-string $classOrFunction
     * @param non-empty-string             $args
     *
     * @throws HouseKeeperError para erros no escopo da HouseKeeper
     */
    public static function removeFromDefaultArgs( string $classOrFunction, string ...$args ): void {
        self::getHouseKeeper()->removeFromDefaultArgs( $classOrFunction, ...$args );
    }

    /**
     * Procura o argumento passado dentro dos argumentos padrão da classe ou função passada.
     *
     * @param class-string|callable-string $classOrFunction
     * @param non-empty-string             $arg
     *
     * @throws HouseKeeperError para erros no escopo da HouseKeeper
     */
    public static function findInDefaultArgs( string $classOrFunction, string $arg ): ArgValue {
        return self::getHouseKeeper()->findInDefaultArgs( $classOrFunction, $arg );
    }

    /**
     * Defini um conjunto de argumentos gerais que qualquer classe ou função pode usar.
     *
     * @param array<non-empty-string, mixed> $args
     *
     * @throws HouseKeeperError para erros no escopo da HouseKeeper
     */
    public static function setInGeneralArgs( array $args ): void {
        self::getHouseKeeper()->setInGeneralArgs( $args );
    }

    /**
     * Remove um conjunto de argumentos gerais.
     *
     * @param non-empty-string $args
     *
     * @throws HouseKeeperError para erros no escopo da HouseKeeper
     */
    public static function removeFromGeneralArgs( string ...$args ): void {
        self::getHouseKeeper()->removeFromGeneralArgs( ...$args );
    }

    /**
     * Procura pelo argumento passado nos argumentos gerais.
     *
     * @param non-empty-string $arg
     *
     * @throws HouseKeeperError para erros no escopo da HouseKeeper
     */
    public static function findInGeneralArgs( string $arg ): ArgValue {
        return self::getHouseKeeper()->findInGeneralArgs( $arg );
    }

    /**
     * Faz um bind da interface ou classe abstrata passada com a classe passada.
     *
     * @param class-string $classOrInterface
     * @param class-string $class
     *
     * @throws HouseKeeperError para erros no escopo da HouseKeeper
     */
    public static function setInBindings( string $classOrInterface, string $class ): void {
        self::getHouseKeeper()->setInBindings( $classOrInterface, $class );
    }

    /**
     * Remove o bind da classe abstrata ou interface passada.
     *
     * @param class-string $classOrInterface
     *
     * @throws HouseKeeperError para erros no escopo da HouseKeeper
     */
    public static function removeFromBindings( string $classOrInterface ): void {
        self::getHouseKeeper()->removeFromBindings( $classOrInterface );
    }
}
