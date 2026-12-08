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
     * Defini um conjunto de argumentos usados na criação da próxima classe ou execução da próxima função
     * Os argumentos serão limpos logo após seu uso, sendo acessíveis somente diretamente pela classe ou função sendo executadas.
     *
     * @param array<non-empty-string, mixed> $args argumentos que serão usados
     *
     * @throws MaidError quando nome de um dos argumentos não segue o padrão do PHP
     */
    public static function use( array $args ): self {
        self::getMaid()->use( $args );

        return new self();
    }

    /**
     * Busca e retorna a última instância criada da classe ou interface passada
     * Caso nenhuma instância seja encontrada, tenta criar uma nova com o método new().
     *
     * @template T of object
     *
     * @param class-string<T> $classOrInterface classe ou interface que está sendo buscada
     *
     * @return T
     *
     * @throws MaidError     quando a interface ou classe abstrata passada não possui um bind
     * @throws MaidError     quando a classe passada não existe
     * @throws AutoMaidError incluí todos os erros do método get()
     */
    public static function get( string $classOrInterface ): object {
        return self::getMaid()->get( $classOrInterface );
    }

    /**
     * Cria uma nova instância da classe ou interface passada
     * Objeto criado é salvo e pode ser recuperado com o método get()
     * Este método sempre irá criar uma nova instância, independente de haver uma já criada ou não.
     *
     * @template T of object
     *
     * @param class-string<T> $classOrInterface classe ou interface ao qual deseja criar o objeto
     *
     * @return T
     *
     * @throws MaidError        quando a interface ou classe abstrata passada não possui um bind registrado
     * @throws MaidError        quando a classe passada não existe
     * @throws HouseKeeperError quando a busca por argumentos entra em loop
     * @throws HouseKeeperError quando o argumento não é encontrado, não pode ser auto resolvido e não é opcional
     * @throws MaidError        quando o tipo do argumento não é o esperado pelo construtor da classe
     */
    public static function new( string $classOrInterface ): object {
        return self::getMaid()->new( $classOrInterface );
    }

    /**
     * Executa a função ou Closure passada e retorna seu resultado.
     *
     * @param non-empty-string|\Closure $function função a ser executada
     *
     * @throws MaidError        quando a função passada não existe
     * @throws HouseKeeperError quando a busca por argumentos entra em loop
     * @throws HouseKeeperError quando o argumento não é encontrado, não pode ser auto resolvido e não é opcional
     * @throws MaidError        quando o tipo do argumento não é o esperado pela função
     */
    public static function run( string|\Closure $function ): mixed {
        return self::getMaid()->run( $function );
    }
}
