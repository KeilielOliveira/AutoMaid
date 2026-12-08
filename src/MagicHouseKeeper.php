<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid;

use KeilielOliveira\AutoMaid\Errors\HouseKeeperError;

class MagicHouseKeeper {
    private static function getHouseKeeper(): HouseKeeper {
        return House::getHouseKeeper();
    }

    /**
     * Define um conjunto de argumentos padrão para a função ou classe passada.
     *
     * @param class-string|non-empty-string  $classOrFunction nome da classe ou função que irá receber os argumentos padrão
     * @param array<non-empty-string, mixed> $args            os argumentos padrão que serão salvos
     *
     * @throws HouseKeeperError quando a classe ou função passada não existe
     * @throws HouseKeeperError quando a classe passada é abstrata
     * @throws HouseKeeperError quando o nome de um argumento não segue o padrão PHP
     */
    public static function setDefaultArgsTo( string $classOrFunction, array $args ): void {
        self::getHouseKeeper()->setDefaultArgsTo( $classOrFunction, $args );
    }

    /**
     * Remove um conjunto de argumentos padrão definidos para a classe ou função passada.
     *
     * @param class-string|non-empty-string $classOrFunction nome da classe ou função onde os argumentos padrão serão removidos
     * @param non-empty-string              $args            nomes dos argumentos a serem removidos
     *
     * @throws HouseKeeperError quando a classe ou função passada não existe
     * @throws HouseKeeperError quando o nome de um argumento não segue o padrão PHP
     * @throws HouseKeeperError quando um argumento não é encontrado
     */
    public static function removeDefaultArgsFrom( string $classOrFunction, string ...$args ): void {
        self::getHouseKeeper()->removeDefaultArgsFrom( $classOrFunction, ...$args );
    }

    /**
     * Define um conjunto de argumentos gerais que qualquer classe ou função poderão usar.
     *
     * @param array<non-empty-string, mixed> $args argumentos gerais a serem salvos
     *
     * @throws HouseKeeperError quando o nome de um argumento não segue o padrão PHP
     */
    public static function setGeneralArgs( array $args ): void {
        self::getHouseKeeper()->setGeneralArgs( $args );
    }

    /**
     * Remove um conjunto de argumentos gerais especificados.
     *
     * @param string $args argumentos gerais a serem removidos
     *
     * @throws HouseKeeperError quando o nome de um argumento não segue o padrão PHP
     * @throws HouseKeeperError quando um argumento não é encontrado
     */
    public static function removeGeneralArgs( string ...$args ): void {
        self::getHouseKeeper()->removeGeneralArgs( ...$args );
    }

    /**
     * Conecta uma interface a uma classe, subsitiuindo o tipo da interface pela classe nos argumentos.
     *
     * @param class-string $classOrInterface classe abstrata ou interface
     * @param class-string $class
     *
     * @throws HouseKeeperError quando a classe abstrata interface passada não existe
     * @throws HouseKeeperError quando a classe abstrata passada não é uma classe abstrata
     * @throws HouseKeeperError quando a classe passada não existe
     * @throws HouseKeeperError quando a classe passada não implementa a interface ou extende a classe abstrata
     */
    public static function bind( string $classOrInterface, string $class ): void {
        self::getHouseKeeper()->bind( $classOrInterface, $class );
    }
}
