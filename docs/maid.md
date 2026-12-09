# Introdução

Maid é responsável por criar as instâncias das classes, resolvendo os argumentos e injetando eles. Ela possui funcionalidades simples e intuitivas, além de uma versão estática chamada MagicMaid com escopo global. No geral é uma classe simples e fácil de usar, MagicMaid possui exatamente a mesma sintaxe, sendo a única diferença entre ambas o escopo.

Nesta documentação serão listadas os métodos de Maid e suas especificações, para exemplos mais completos de uso com situações especificas, e aprofundamento sobre suas características, veja os [exemplos de uso](./usage_examples.md).

# Métodos

## use()

Define um conjunto de argumentos usados diretamente na criação da próxima instância ou execução da próxima função. Esses argumentos serão limpos após o uso, e durante ele estão disponíveis de forma recursiva, o que significa que as dependências de uma classe podem usar eles. Eles são a prioridade máxima, sobrepondo todas as outras tentativas de obter os argumentos, para mais detalhes sobre essa ordem, veja [prioridade de buscas de argumentos](./usage_examples.md#prioridade-de-busca-de-argumentos).

### Exemplo de uso

```php
<?php

use KeilielOliveira\AutoMaid\Maid;

require_once 'vendor/autoload.php';

class ClassA {
    public function __construct( int $i ) {
    }
}

class ClassB {
    public function __construct( ClassA $a ) {
    }
}

$maid = new Maid();
$maid->use( ['i' => 10] );

// $a em ClassB irá receber uma instância de ClassA com o valor 10 em $i
$b = $maid->get( ClassB::class );

```

### Argumentos

| Nome | Tipo | Descrição |
|:-----|:-----|:----------|
| $args| array<non-empty-string, mixed> | array contendo um conjunto chave e valor, onde a chave é o nome do argumento | 

### Retorno

| Tipo | Causa |
|:-----|:-----|
| self | retorno padrão quando tudo ocorre bem |

### Erros

| Tipo | Causa |
|:-----|:------|
| MaidError | ocorre quando um dos nomes dos argumentos passados não segue o padrão de nomenclatura de variáveis PHP |

## get()

Procura uma instância da classe ou interface recebida, caso encontre retorna a mesma, se não, tenta criar uma nova instância com o método new(). Aceita interfaces e classes abstratas com bind definido, para saber mais sobre o bind veja [características do binding](./usage_examples.md#características-do-binding).

### Exemplo de uso

```php
<?php

use KeilielOliveira\AutoMaid\Maid;

require_once 'vendor/autoload.php';

class ClassA {
}

$maid = new Maid();

// como não existe uma instância criada, cria uma nova
$objectOne = $maid->get( ClassA::class );

// como existe uma instância, retorna ela
$objectTwo = $maid->get( ClassA::class );

if ( $objectOne === $objectTwo ) {
    echo 'São o mesmo objeto.';
}

```

### Argumentos

| Nome | Tipo | Descrição |
|:-----|:-----|:----------|
| $classOrInterface| class-string | namespace da classe, interface ou classe abstrata | 

### Retorno

| Tipo | Causa |
|:-----|:-----|
| object<$classOrInterface> | retorno padrão quando tudo ocorre bem |

### Erros

| Tipo | Causa |
|:-----|:------|
| MaidError | ocorre quando a classe ou interface não pode ser encontrada |
| MaidError | ocorre quando a interface não possui um bind definido |
| MaidError | ocorre quando a classe abstrata não possui um bind definido |
| MaidError | ocorre quando a classe não implementa a interface ou estende a classe abstrata |
| AutoMaidError | ocorre quando um dos esquemas de argumento mapeados não é válido |
| MaidError | ocorre quando um loop  de dependências é detectado |
| MaidError | ocorre quando o argumento encontrado não possui um tipo esperado |
| MaidError | ocorre quando o argumento não pode ser resolvido |

## new()

Cria uma nova instância da classe ou interface passada, ao contrário do get(), new() sempre irá criar uma nova instância. Como somente a última instância criada é armazenada, ele sempre irá sobrescrever a instância salva anteriormente.

### Exemplo de uso

```php
<?php

use KeilielOliveira\AutoMaid\Maid;

require_once 'vendor/autoload.php';

class ClassA {
}

$maid = new Maid();

// cria uma nova instância e salva
$objectOne = $maid->new( ClassA::class );

// ignora a instância salva e cria uma nova
$objectTwo = $maid->new( ClassA::class );

if ( $objectOne !== $objectTwo ) {
    echo 'São objetos diferentes.';
}

```

### Argumentos

| Nome | Tipo | Descrição |
|:-----|:-----|:----------|
| $classOrInterface| class-string | namespace da classe, interface ou classe abstrata | 

### Retorno

| Tipo | Causa |
|:-----|:-----|
| object<$classOrInterface> | retorno padrão quando tudo ocorre bem |

### Erros

| Tipo | Causa |
|:-----|:------|
| MaidError | ocorre quando a classe ou interface não pode ser encontrada |
| MaidError | ocorre quando a interface não possui um bind definido |
| MaidError | ocorre quando a classe abstrata não possui um bind definido |
| MaidError | ocorre quando a classe não implementa a interface ou estende a classe abstrata |
| AutoMaidError | ocorre quando um dos esquemas de argumento mapeados não é válido |
| MaidError | ocorre quando um loop  de dependências é detectado |
| MaidError | ocorre quando o argumento encontrado não possui um tipo esperado |
| MaidError | ocorre quando o argumento não pode ser resolvido |

## run()

Executa a função passada e retorna seu resultado, ao contrário dos outros métodos, nada é salvo.

### Exemplo de uso

```php
<?php

use KeilielOliveira\AutoMaid\Maid;

require_once 'vendor/autoload.php';

function funcA(): bool {
    return true;
}

$funcB = function (): bool {
    return false;
};

$maid = new Maid();

$resultOne = $maid->run( 'funcA' );
$resultTwo = $maid->run( $funcB );

if ( true === $resultOne && false === $resultTwo ) {
    echo 'Tudo certo!';
}

```

### Argumentos

| Nome | Tipo | Descrição |
|:-----|:-----|:----------|
| $function | Closure\|callable-string | nome da função ou a função a ser executada |

### Retorno

| Tipo | Causa |
|:-----|:-----|
| mixed | retorno padrão quando tudo ocorre bem |

### Erros

| Tipo | Causa |
|:-----|:------|
| MaidError | ocorre quando a função não é encontrada |
| AutoMaidError | ocorre quando um dos esquemas de argumento mapeados não é válido |
| MaidError | ocorre quando um loop  de dependências é detectado |
| MaidError | ocorre quando o argumento encontrado não possui um tipo esperado |
| MaidError | ocorre quando o argumento não pode ser resolvido |


