<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid;

use Closure;
use KeilielOliveira\AutoMaid\Analysis\ArgumentsAnalysis;
use KeilielOliveira\AutoMaid\Errors\AutoMaidError;
use KeilielOliveira\AutoMaid\Errors\HouseKeeperError;
use KeilielOliveira\AutoMaid\Errors\MaidError;
use KeilielOliveira\AutoMaid\ValueObject\ArgSchema;

/**
 * Gerencia a injeção de dependências automatica em classes e funções.
 */
class Maid {
    private ArgumentsAnalysis $analyzer;

    /** @var array<non-empty-string, mixed> */
    private array $args = [];

    /**
     * @param HouseKeeper $houseKeeper instância do HouseKeeper usada por essa instância de Maid
     */
    public function __construct( private readonly HouseKeeper $houseKeeper = new HouseKeeper() ) {
        $this->analyzer = new ArgumentsAnalysis();
    }

    /**
     * Defini um conjunto de argumentos usados na criação da próxima classe ou execução da próxima função
     * Os argumentos serão limpos logo após seu uso, sendo acessíveis somente diretamente pela classe ou função sendo executadas.
     *
     * @param array<non-empty-string, mixed> $args argumentos que serão usados
     *
     * @throws MaidError quando nome de um dos argumentos não segue o padrão do PHP
     */
    public function use( array $args ): self {
        foreach ( $args as $argName => $arg ) {
            if ( !preg_match( '/^[a-zA-Z][a-zA-Z0-9_]*$/', (string) $argName ) ) {
                throw new MaidError( sprintf( 'Nome de argumento inválido "$%s", nomes de argumentos devem seguir o padrão PHP.', $argName ) );
            }
        }
        $this->args = $args;

        return $this;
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
     * @throws AutoMaidError incluí todos os erros do método new()
     */
    public function get( string $classOrInterface ): object {
        if ( interface_exists( $classOrInterface ) || ( class_exists( $classOrInterface ) && ( new \ReflectionClass( $classOrInterface )->isAbstract() ) ) ) {
            if ( !$this->houseKeeper->hasBind( $classOrInterface ) ) {
                throw new MaidError( sprintf( 'Classe abstrata ou interface "%s" não possui um bind registrado.', $classOrInterface ) );
            }

            $classOrInterface = $this->houseKeeper->getBind( $classOrInterface );
        }

        if ( !class_exists( $classOrInterface ) ) {
            throw new MaidError( sprintf( 'Classe "%s" não encontrada.', $classOrInterface ) );
        }

        if ( !$this->houseKeeper->hasInstance( $classOrInterface ) ) {
            $object = $this->new( $classOrInterface );
        } else {
            $object = $this->houseKeeper->getInstance( $classOrInterface );
        }

        $this->args = [];

        // @phpstan-ignore return.type ( objeto retornado é uma instância da classe ou interface recebida )
        return $object;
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
    public function new( string $classOrInterface ): object {
        if ( interface_exists( $classOrInterface ) || ( class_exists( $classOrInterface ) && ( new \ReflectionClass( $classOrInterface )->isAbstract() ) ) ) {
            if ( !$this->houseKeeper->hasBind( $classOrInterface ) ) {
                throw new MaidError( sprintf( 'Classe abstrata ou interface "%s" não possui um bind registrado.', $classOrInterface ) );
            }

            $classOrInterface = $this->houseKeeper->getBind( $classOrInterface );
        }

        if ( !class_exists( $classOrInterface ) ) {
            throw new MaidError( sprintf( 'Classe "%s" não encontrada.', $classOrInterface ) );
        }

        $schemas = $this->analyzer->analyze( $classOrInterface );
        $args = $this->getArgs( $classOrInterface, $schemas );
        $object = new $classOrInterface( ...$args );

        $this->houseKeeper->setInstance( $object );
        $this->args = [];

        // @phpstan-ignore return.type ( objeto retornado é uma instância da classe ou interface recebida )
        return $object;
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
    public function run( string|\Closure $function ): mixed {
        if ( !$function instanceof \Closure && !function_exists( $function ) ) {
            throw new MaidError( sprintf( 'Função "%s" não encontrada.', $function ) );
        }

        $schemas = $this->analyzer->analyze( $function );
        $args = $this->getArgs( $function, $schemas );

        $this->args = [];

        return $function( ...$args );
    }

    /**
     * @param non-empty-string|\Closure $classOrFunction
     * @param ArgSchema[]               $schemas
     *
     * @return mixed[]
     */
    private function getArgs( string|\Closure $classOrFunction, array $schemas ): array {
        $classOrFunction = $classOrFunction instanceof \Closure ? 'Closure' : $classOrFunction;
        $args = [];

        foreach ( $schemas as $schema ) {
            if ( array_key_exists( $schema->name, $this->args ) ) {
                $arg = $this->args[$schema->name];
            } else {
                try {
                    $arg = $this->houseKeeper->findArg( $classOrFunction, $schema );
                } catch ( HouseKeeperError $e ) {
                    if ( !$schema->isOptional ) {
                        throw $e;
                    }

                    continue;
                }
            }

            $this->validateArgType( $classOrFunction, $arg, $schema );
            $args[$schema->name] = $arg;
        }

        return $args;
    }

    /**
     * @param non-empty-string $classOrFunction
     */
    private function validateArgType( string $classOrFunction, mixed $arg, ArgSchema $schema ): void {
        if ( !in_array( 'mixed', $schema->type ) ) {
            foreach ( $schema->type as $type ) {
                if ( class_exists( $type ) && $arg instanceof $type ) {
                    return;
                }

                if ( interface_exists( $type ) && $arg instanceof $type ) {
                    return;
                }

                if ( get_debug_type( $arg ) === $type ) {
                    return;
                }

                if ( 'float' === get_debug_type( $arg ) && 'int' === $type ) {
                    return;
                }
            }

            $messageArgs = [$schema->name, $classOrFunction, get_debug_type( $arg ), implode( '|', $schema->type )];

            throw new MaidError( sprintf( 'Argumento "$%s" do construtor da classe ou função "%s" possui um tipo invalido "%s", esperava-se um dos seguintes tipos (%s).', ...$messageArgs ) );
        }
    }
}
