# Introdução

**HouseKeeper** é a classe responsável por gerenciar argumentos pré-definidos, bindings e instâncias criadas, ele age como um repositório de dados e regras que é acessado por **Maid**. Possui um conjunto pequeno de métodos get e set para alguns tipos de dados, e no geral também é bem simples de usar, abaixo estará listado cada método e suas especificações.

> [!WARNING]
> **HouseKeeper** possui muitos métodos públicos sinalizados como ```@internal```, embora não haja problemas diretos em usar eles, eles foram pensados e projetados para que **Maid** tivesse acesso ao **HouseKeeper**.

# Métodos

## setDefaultArgsTo()

Define um conjunto de argumentos padrão para a classe ou função especificada, esses argumentos serão usados na criação de um objeto dessa classe ou execução dessa função, sendo a segunda maior prioridade, ficando somente abaixo dos argumentos passados diretamente com ```$maid->use(['arg' => 'value'])```.

Os nomes dos argumentos passados devem ser os mesmos dos argumentos esperados pela classe ou função, seguindo a convenção de nomenclatura de variáveis do PHP.

> [!WARNING]
> Esse método não oferece suporte a interfaces e classes abstratas, caso passe uma receberá um erro. Para definir argumentos padrão para esses, a melhor forma é passar diretamente para a classe conectada a interface ou classe abstrata definida via ```bind()```.

### Exemplo de uso:

```php
<?php

use KeilielOliveira\AutoMaid\MagicHouseKeeper;
use KeilielOliveira\AutoMaid\MagicMaid;

require_once 'vendor/autoload.php';

class A {
    public function __construct( int $number ) {
    }
}

MagicHouseKeeper::setDefaultArgsTo( A::class, ['number' => 10] );
$a = MagicMaid::get( A::class );

```

### Argumentos

| Nome | Tipo | Descrição | Exemplo |
|:-----|:-----|:----------|:--------|
| $classOrFunction | class-string|non-empty-string | namespace da classe ou nome da função | 'My\Namespacae\MyClass' |
| $args | array<non-empty-string, mixed> | array chave e valor contendo os argumentos, onde a chave é o nome do argumento | ['arg' => 'value'] |

### Retorno

| Tipo | Caso |
|:-----|:-----|
| void | retorno padrão |

### Erros

| Tipo | Caso |
|:-----|:-----|
| HouseKeeperError | quando a classe passada não é encontrada |
| HouseKeeperError | quando a classe passada é abstrata |
| HouseKeeperError | quando o nome de um argumento não segue o padrão de nomenclatura de variáveis PHP |

## removeDefaultArgsFrom()

Remove un conjunto de argumentos dos argumentos padrão definidos para a classe ou função recebida. Os nomes dos argumentos passados devem ser os mesmos dos argumentos esperados pela classe ou função, seguindo a convenção de nomenclatura de variáveis do PHP.

### Exemplo de uso:

```php
<?php

use KeilielOliveira\AutoMaid\MagicHouseKeeper;
use KeilielOliveira\AutoMaid\MagicMaid;

require_once 'vendor/autoload.php';

class A {
    public function __construct( int $number ) {
    }
}

MagicHouseKeeper::setDefaultArgsTo( A::class, ['number' => 10] );
MagicHouseKeeper::removeDefaultArgsFrom( A::class, 'number' );

// erro: argumento impossível de auto resolver $number
MagicMaid::get( A::class );

```

### Argumentos

| Nome | Tipo | Descrição | Exemplo |
|:-----|:-----|:----------|:--------|
| $classOrFunction | class-string\|non-empty-string | namespace da classe ou nome da função | 'My\Namespacae\MyClass' |
| $args | non-empty-string | nomes dos argumentos a serem removidos | 'arg' |

### Retorno

| Tipo | Caso |
|:-----|:-----|
| void | retorno padrão |

### Erros

| Tipo | Caso |
|:-----|:-----|
| HouseKeeperError | quando a classe ou função passada não é encontrada |
| HouseKeeperError | quando a classe passada é abstrata |
| HouseKeeperError | quando o nome de um argumento não segue o padrão de nomenclatura de variáveis PHP |
| HouseKeeperError | quando a classe ou função passada não possui argumentos padrão definidos |
| HouseKeeperError | quando o argumento não é encontrado nos argumentos padrão daquela classe ou função |

## setGeneralArgs()

Defini um conjunto de argumentos gerais que poderão ser usados para instanciar qualquer classe ou executar qualquer função. Os nomes dos argumentos passados devem ser os mesmos dos argumentos esperados pela classe ou função, seguindo a convenção de nomenclatura de variáveis do PHP.

Estes argumentos são a penúltima tentativa de encontrar um argumento para injetar.

### Exemplo de uso:

```php
<?php

use KeilielOliveira\AutoMaid\MagicHouseKeeper;
use KeilielOliveira\AutoMaid\MagicMaid;

require_once 'vendor/autoload.php';

class A {
    public function __construct( int $number ) {
    }
}

MagicHouseKeeper::setGeneralArgs( ['number' => 10] );
$a = MagicMaid::get( A::class );

```

### Argumentos

| Nome | Tipo | Descrição | Exemplo |
|:-----|:-----|:----------|:--------|
| $args | array<non-empty-string, mixed> | array chave e valor contendo os argumentos, onde a chave é o nome do argumento | ['arg' => 'value'] |

### Retorno

| Tipo | Caso |
|:-----|:-----|
| void | retorno padrão |

### Erros

| Tipo | Caso |
|:-----|:-----|
| HouseKeeperError | quando o nome de um argumento não segue o padrão de nomenclatura de variáveis PHP |


## removeGeneralArgs()

Remove um conjunto de argumentos dos argumentos gerais. Os nomes dos argumentos passados devem ser os mesmos dos argumentos esperados pela classe ou função, seguindo a convenção de nomenclatura de variáveis do PHP.

### Exemplo de uso:

```php
<?php

use KeilielOliveira\AutoMaid\MagicHouseKeeper;
use KeilielOliveira\AutoMaid\MagicMaid;

require_once 'vendor/autoload.php';

class A {
    public function __construct( int $number ) {
    }
}

MagicHouseKeeper::setGeneralArgs( ['number' => 10] );
MagicHouseKeeper::removeGeneralArgs( 'number' );

// erro: argumento $number não pode ser encontrado
MagicMaid::get( A::class );

```

### Argumentos

| Nome | Tipo | Descrição | Exemplo |
|:-----|:-----|:----------|:--------|
| $args | non-empty-string | argumentos a serem removidos | 'arg' |

### Retorno

| Tipo | Caso |
|:-----|:-----|
| void | retorno padrão |

### Erros

| Tipo | Caso |
|:-----|:-----|
| HouseKeeperError | quando o nome de um argumento não segue o padrão de nomenclatura de variáveis PHP |
| HouseKeeperError | quando o argumento não é encontrado nos argumentos gerais |

## bind()

Conecta a interface ou classe abstrata recebida à classe recebida, dessa forma quando um argumento for do tipo da interface ou classe abstrata, ele será substituído por essa classe conectada.

### Exemplo de uso:

```php
<?php

use KeilielOliveira\AutoMaid\MagicHouseKeeper;
use KeilielOliveira\AutoMaid\MagicMaid;

require_once 'vendor/autoload.php';

interface I {
}

class A implements I {
}

class B {
    public function __construct( I $i ) {
    }
}

MagicHouseKeeper::bind( I::class, A::class );
$b = MagicMaid::get( B::class );

```

### Argumentos

| Nome | Tipo | Descrição | Exemplo |
|:-----|:-----|:----------|:--------|
| $classOrInterface | class-string\|non-empty-string | namespace da classe abstrata ou interface | 'My\Namespace\MyInterface' |
| $class | class-string | namespace da classe | 'My\Namespace\MyClass' |

### Retorno

| Tipo | Caso |
|:-----|:-----|
| void | retorno padrão |

### Erros

| Tipo | Caso |
|:-----|:-----|
| HouseKeeperError | quando a classe abstrata ou interface recebida não é encontrada |
| HouseKeeperError | quando a classe abstrata recebida não é abstrata |
| HouseKeeperError | quando a classe recebida não é encontrada |
| HouseKeeperError | quando a classe recebida não implementa a interface ou estende a classe abstrata |
