# Introdução

HouseKeeper é responsável por gerenciar argumentos, instâncias, bindings e estados internos, no geral ela é um conjunto de getters e setters. Ela possui vários métodos que embora a maioria não cause problemas, não devem ser usados diretamente, estes estarão marcados com ```@internal```, alguns podem realmente atrapalhar o fluxo de execução, então não os use diretamente. Uma versão estática com escopo global também é disponibilizada, com a mesma sintaxe, a única diferença é o escopo e que a versão estática implementa somente os métodos seguros de usar.

Nesta documentação serão listadas os métodos de HouseKeeper e suas características, para exemplos de uso mais completos e para cenários específicos, assim como aprofundamento sobre suas características, consulte [exemplos de uso](./usage_examples.md).

# Métodos

## setInDefaultArgs()

Define um conjunto de argumentos padrão para uma classe ou função, esse conjunto de argumentos é exclusivo dessa classe ou função. Esse método não aceita classes abstratas e interfaces, para lidar com isso veja [características do binding](./usage_examples.md#características-do-binding).

### Exemplo de uso

```php
<?php

use KeilielOliveira\AutoMaid\HouseKeeper;

require_once 'vendor/autoload.php';

class ClassA {
    public function __construct( int $i ) {
    }
}

$houseKeeper = new HouseKeeper();

// define um conjunto de argumentos padrão para ClassA
$houseKeeper->setInDefaultArgs( ClassA::class, ['i' => 10] );

```

### Argumentos

| Nome | Tipo | Descrição |
|:-----|:-----|:----------|
| $classOrFunction | class-string\|callable-string | classe ou função que irá receber os argumentos |
| $args | array<non-empty-string, mixed> | conjunto de chave e valor onde a chave é o nome do argumento |

### Retorno

| Tipo | Causa |
|:-----|:------|
| void | retorno padrão quando tudo corre bem |

### Erros

| Tipo | Causa |
|:-----|:------|
| HouseKeeperError | ocorre quando a classe ou função não são encontradas |
| HouseKeeperError | ocorre quando a classe é abstrata |
| HouseKeeperError | ocorre quando o nome de um dos argumentos não segue o padrão de nomenclatura de variáveis PHP |

## removeFromDefaultArgs()

Remove um conjunto de argumentos padrão da classe ou função passada.

### Exemplo de uso

```php
<?php

use KeilielOliveira\AutoMaid\HouseKeeper;

require_once 'vendor/autoload.php';

class ClassA {
    public function __construct( int $i ) {
    }
}

$houseKeeper = new HouseKeeper();
$houseKeeper->setInDefaultArgs( ClassA::class, ['i' => 10] );

// $i não é mais acessível
$houseKeeper->removeFromDefaultArgs( ClassA::class, 'i' );

```

### Argumentos

| Nome | Tipo | Descrição |
|:-----|:-----|:----------|
| $classOrFunction | class-string\|callable-string | classe ou função que irá receber os argumentos |
| $args | non-empty-string | nomes dos argumentos a serem removidos |

### Retorno

| Tipo | Causa |
|:-----|:------|
| void | retorno padrão quando tudo corre bem |

### Erros

| Tipo | Causa |
|:-----|:------|
| HouseKeeperError | ocorre quando a classe ou função não são encontradas |
| HouseKeeperError | ocorre quando a classe é abstrata |
| HouseKeeperError | ocorre quando o nome de um dos argumentos não segue o padrão de nomenclatura de variáveis PHP |
| HouseKeeperError | ocorre quando a classe ou função não possui argumentos padrão definidos |

## setInGeneralArgs()

Define um conjunto de argumentos gerais que poderão ser usados na criação de qualquer instância ou execução de qualquer função.

### Exemplo de uso

```php
<?php

use KeilielOliveira\AutoMaid\HouseKeeper;

require_once 'vendor/autoload.php';

class ClassA {
    public function __construct( int $i ) {
    }
}

$houseKeeper = new HouseKeeper();

// $i é acessível a qualquer classe ou função
$houseKeeper->setInGeneralArgs( ['i' => 10] );

```

### Argumentos

| Nome | Tipo | Descrição |
|:-----|:-----|:----------|
| $args | array<non-empty-string, mixed> | conjunto de chaves e valores onde as chaves são os nomes dos argumentos |

### Retorno

| Tipo | Causa |
|:-----|:------|
| void | retorno padrão quando tudo corre bem |

### Erros

| Tipo | Causa |
|:-----|:------|
| HouseKeeperError | ocorre quando o nome de um dos argumentos não segue o padrão de nomenclatura de variáveis PHP |

## removeFromGeneralArgs()

Remove um conjunto de argumentos dos argumentos gerais.

### Exemplo de uso

```php
<?php

use KeilielOliveira\AutoMaid\HouseKeeper;

require_once 'vendor/autoload.php';

class ClassA {
    public function __construct( int $i ) {
    }
}

$houseKeeper = new HouseKeeper();
$houseKeeper->setInGeneralArgs( ['i' => 10] );

// $i não é mais acessível
$houseKeeper->removeFromGeneralArgs( 'i' );

```

### Argumentos

| Nome | Tipo | Descrição |
|:-----|:-----|:----------|
| $args | non-empty-string | nomes dos argumentos a serem removidos dos argumentos gerais |

### Retorno

| Tipo | Causa |
|:-----|:------|
| void | retorno padrão quando tudo corre bem |

### Erros

| Tipo | Causa |
|:-----|:------|
| HouseKeeperError | ocorre quando o nome de um dos argumentos não segue o padrão de nomenclatura de variáveis PHP |

## setInBindings()

Define um bind entre a classe abstrata ou interface passada com a classe passada.

### Exemplo de uso

```php
<?php

use KeilielOliveira\AutoMaid\HouseKeeper;

require_once 'vendor/autoload.php';

interface I {
}

class ClassA implements I {
    public function __construct( int $i ) {
    }
}

$houseKeeper = new HouseKeeper();

// faz o bind de I com ClassA
$houseKeeper->setInBindings( I::class, ClassA::class );

```

### Argumentos

| Nome | Tipo | Descrição |
|:-----|:-----|:----------|
| $classOrInterface | class-string | classe abstrata ou interface que irá receber o bind |
| $class | class-string | classe que irá fazer o bind |

### Retorno

| Tipo | Causa |
|:-----|:------|
| void | retorno padrão quando tudo corre bem |

### Erros

| Tipo | Causa |
|:-----|:------|
| HouseKeeperError | ocorre quando a classe abstrata ou interface não foram encontradas |
| HouseKeeperError | ocorre quando a classe não é encontrada |
| HouseKeeperError | ocorre quando a classe não implementa a interface ou estende a classe abstrata |

## removeFromBindings()

Remove um binding feito anteriormente.

### Exemplo de uso

```php
<?php

use KeilielOliveira\AutoMaid\HouseKeeper;

require_once 'vendor/autoload.php';

interface I {
}

class ClassA implements I {
    public function __construct( int $i ) {
    }
}

$houseKeeper = new HouseKeeper();
$houseKeeper->setInBindings( I::class, ClassA::class );

// remove o binding de I
$houseKeeper->removeFromBindings( I::class );

```

### Argumentos

| Nome | Tipo | Descrição |
|:-----|:-----|:----------|
| $classOrInterface | class-string | classe abstrata ou interface que irá receber o bind |

### Retorno

| Tipo | Causa |
|:-----|:------|
| void | retorno padrão quando tudo corre bem |

### Erros

| Tipo | Causa |
|:-----|:------|
| HouseKeeperError | ocorre quando a classe abstrata ou interface não foram encontradas |
| HouseKeeperError | ocorre quando a interface ou classe abstrata não possuem um bind |

