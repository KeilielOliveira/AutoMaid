# Introdução

**Maid** é a classe responsável por criar instâncias de classes e executar funções, ela recebe a classe ou função, faz uma analise delas mapeando seus argumentos, e então tenta recuperar esses argumentos para injetar. No geral é bem simples, possui poucas funcionalidades, e cada uma é bem fácil de se compreender, abaixo estarão listadas cada uma dessas funcionalidades e suas especificações.

**Maid** também possui uma versão estática chamada **MagicMaid** de escopo global, seguindo a mesma sintaxe, e internamente, sendo somente uma interface para uma instância de **Maid**. Para os exemplos usados nesta documentação, será usada a **MagicMaid**, para simplificar, para usar a versão padrão, basta instanciar a classe **Maid** e seguir os mesmos passos.

> [!WARNING]
> Para testes lembre-se de usar a versão padrão, pois a versão estática possui um escopo global que impossibilita muitos testes, como ela não implementa nada, os testes feitos com a versão padrão se aplicam a versão estática.

# Métodos

## use() 

Define um conjunto de argumentos que serão usados na criação do próximo objeto ou execução da próxima função. Esses argumentos só estarão acessíveis a essa classe ou função, e não serão acessíveis por suas dependências, e serão limpos após a criação do objeto ou execução da função.

Os argumentos passados devem ser nomeados conforme o nome dos argumentos esperados pelo construtor da classe ou função, caso o nome esteja incorreto, o argumento não será usado.

### Exemplo de uso

```php
<?php

use KeilielOliveira\AutoMaid\MagicMaid;

require_once 'vendor/autoload.php';

class A {
}

class B {
    public function __construct( int $number, A $a ) {
    }

    public function testMethod(): void {
        echo 'Tudo certo!';
    }
}

$b = MagicMaid::use( ['number' => 10, 'a' => new A()] )::get( B::class );
$b->testMethod();

``` 

### Argumentos

| Nome | Tipo | Descrição | Exemplo |
|:-----|:-----|:----------|:--------|
| $args | array<non-empty-string, mixed> | Array contendo os argumentos, seguindo o formato chave e valor, onde chave é o nome do argumento | ['arg' => 'value'] |

### Retorno

| Tipo | Caso |
|:-----|:-----|
| self | retorno padrão   |

### Erros

| Tipo | Caso |
|:-----|:-----|
| MaidError | quando o nome de um dos argumentos passados não segue o padrão de nomenclatura de variáveis do PHP   |

## get() 

Procura por uma instância salva da classe ou interface recebida, caso não encontre, tenta criar uma nova instância da classe ou interface. Caso passe uma interface ou classe abstrata, certifique-se de que fez um bind para a mesma, caso contrário receberá um erro.

### Exemplo de uso

```php
<?php

use KeilielOliveira\AutoMaid\MagicMaid;

require_once 'vendor/autoload.php';

class A {
}

// como nenenhuma instância dessa classe foi criada anteriormente, cria uma nova e salva
$a = MagicMaid::get( A::class );

// como agora há uma instância salva dessa classe, retorna ela
$a = MagicMaid::get( A::class );

``` 

### Argumentos

| Nome | Tipo | Descrição | Exemplo |
|:-----|:-----|:----------|:--------|
| $classOrInterface | class-string | namespace da classe ou interface | 'My\Namespacae\MyClass' |

### Retorno

| Tipo | Caso |
|:-----|:-----|
| object | retorno padrão |

### Erros

| Tipo | Caso |
|:-----|:-----|
| MaidError | quando a interface ou classe abstrata passada não possui um bind |
| MaidError | quando a classe passada não é encontrada |
| AutoMaidError | todos os erros do método new() |

## new()

Cria uma nova instância da classe ou interface, ao contrário do método get(), ele sempre irá criar uma nova instância independente de se houver uma salva ou não. Somente a última instância criada de cada classe é salva, então este método sempre sobrescreve a instância salva anterior.

### Exemplo de uso

```php
<?php

use KeilielOliveira\AutoMaid\MagicMaid;

require_once 'vendor/autoload.php';

class A {
}

// cria uma nova instância de A
$a = MagicMaid::new( A::class );

// ignora a instância salva e cria uma nova sobrescrevendo a instância salva
$a = MagicMaid::new( A::class );

``` 

### Argumentos

| Nome | Tipo | Descrição | Exemplo |
|:-----|:-----|:----------|:--------|
| $classOrInterface | class-string | namespace da classe ou interface | 'My\Namespacae\MyClass' |

### Retorno

| Tipo | Caso |
|:-----|:-----|
| object | retorno padrão |

### Erros

| Tipo | Caso |
|:-----|:-----|
| MaidError | quando a interface ou classe abstrata passada não possui um bind |
| MaidError | quando a classe passada não é encontrada |
| HouseKeeperError | quando a busca por um argumento entra em loop |
| HouseKeeperError | quando um argumento não pode ser encontrado e nem auto resolvido |
| MaidError | quando o tipo do argumento não é esperado pela classe ou função |

## run()

Executa a função recebida e retorna seu resultado, ao contrário dos outros métodos, não salva nada, somente retorna o resultado.

### Exemplo de uso

```php
<?php

use KeilielOliveira\AutoMaid\MagicMaid;

require_once 'vendor/autoload.php';

function a(): void {
}

MagicMaid::run( 'a' );

``` 

### Argumentos

| Nome | Tipo | Descrição | Exemplo |
|:-----|:-----|:----------|:--------|
| $function | non-empty-string\|Closure | nome da função ou Closure a ser executada | 'myFunction' |

### Retorno

| Tipo | Caso |
|:-----|:-----|
| mixed | retorno padrão |

### Erros

| Tipo | Caso |
|:-----|:-----|
| MaidError | quando a função passada não é encontrada |
| HouseKeeperError | quando a busca por um argumento entra em loop |
| HouseKeeperError | quando um argumento não pode ser encontrado e nem auto resolvido |
| MaidError | quando o tipo do argumento não é esperado pela classe ou função |
