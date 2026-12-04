
# Introdução

**HouseKeeper** é a classe responsável por gerenciar o estado, ela mantém o controle sobre o repositório interno de argumentos e instâncias definidas, possuindo um conjunto simples de métodos.

# Especificações

## Gerenciamento de instâncias

**HouseKeeper** mantém um registro com as últimas instâncias criadas, porém ele só mantém a última instância criada de cada classe, portanto, caso uma nova instância seja criada, a anterior é perdida.

## Métodos internos

Há alguns métodos sinalizados como ```@internal```, esses métodos são para comunicação da classe **Maid** com a classe **HouseKeeper**, embora não haja nenhum problema em utilizá-los diretamente, esteja ciente que foram projetados para uso interno.

## Erros

Existem alguns erros que não serão listados na seção abaixo por fazerem parte dos métodos sinalizados como ```@internal```, mas, em geral, não haverá nenhum contato direto com eles, eles são utilizados mais internamente. Mas em alguns erros **HouseKeeperError** e **MaidError**, eles podem ser acessados no backtrace, eles somente sinalizam o que à **HouseKeeper** tentou e falhou, somente isso.

## Ordem de busca dos argumentos

Os argumentos sempre serão buscados em uma ordem específica, sendo esta: **Argumentos passados utilizando o método use() da classe Maid**, **Argumentos padrão definidos para a classe com setDefaultArgsTo()**, **instâncias salvas**, **auto-resolução do argumento** e, por fim, **argumentos de uso geral definidos com setGeneralArgs**

A auto-resolução é um complemento da busca de instâncias salvas, em casos onde o argumento requerido é um objeto, e não foi possível encontrar uma instância dele nos passos anteriores. A auto-resolução tenta recursivamente criar esse objeto, e somente caso não consiga, faz a última tentativa em argumentos gerais.

# Métodos

## setDefaultArgsTo()

Define um conjunto de argumentos padrão a serem utilizados na execução de uma função ou criação de um objeto específico.

### Exemplo de uso

```php
<?php

use KeilielOliveira\AutoMaid\MagicHouseKeeper;

require_once 'vendor/autoload.php';

// toda vez que um objeto de MyClass for ser criado, argOne estará como um dos possíveis argumentos
MagicHouseKeeper::setDefaultArgsTo( 'MyClass', [
'argOne' => true,
] );

```

### Argumentos

| Nome | Tipo | Sintaxe | Descrição |
|------|------|--------|-----------|
| $classOrFunction | class-string\|non-empty-string | 'MyClass'\|'myFunction' | nome da classe ou função que irá utilizar os argumentos |
| $args | array<non-empty-string, mixed> | \['arg' => 'value'] | argumentos que serão utilizados |

### Retorno

| Tipo | Caso | Descrição |
|------|------|-----------|
| void | padrão | nada é retornado |
| RepositoryError | nome da classe ou função inválida | erro quanto o nome da classe ou função é inválida |
| RepositoryError | nome de argumento inválido | erro quando o nome dos argumentos passados não corresponde aos critérios de um nome de variável |

## setGeneralArgs()

Define um conjunto de argumentos que poderão ser utilizados na criação e execução de qualquer objeto ou função.

### Exemplo de uso

```php
<?php

use KeilielOliveira\AutoMaid\MagicHouseKeeper;

require_once 'vendor/autoload.php';

// esses argumentos poderão ser usados na criação de qualquer objeto, ou execução de qualquerfunção
MagicHouseKeeper::setGeneralArgs( ['argOne' => true] );

```

### Argumentos

| Nome | Tipo | Sintaxe | Descrição |
|------|------|--------|-----------|
| $args | array<non-empty-string, mixed> | \['arg' => 'value'] | argumentos que serão utilizados |

### Retorno

| Tipo | Caso | Descrição |
|------|------|-----------|
| void | padrão | nada é retornado |
| RepositoryError | nome de argumento inválido | erro quando o nome dos argumentos passados não corresponde aos critérios de um nome de variável |

## removeGeneralArg()

Remove um argumento geral definido anteriormente.

### Exemplo de uso

```php
<?php

use KeilielOliveira\AutoMaid\MagicHouseKeeper;

require_once 'vendor/autoload.php';

// esses argumentos poderão ser usados na criação de qualquer objeto, ou execução de qualquerfunção
MagicHouseKeeper::setGeneralArgs( ['argOne' => true] );

// argumento removido
MagicHouseKeeper::removeGeneralArg( 'argOne' );

```

### Argumentos

| Nome | Tipo | Sintaxe | Descrição |
|------|------|--------|-----------|
| $name | non-empty-string | 'argOne' | argumento que será removido |

### Retorno

| Tipo | Caso | Descrição |
|------|------|-----------|
| void | padrão | nada é retornado |
| RepositoryError | nome de argumento inválido | erro quando o nome dos argumentos passados não corresponde aos critérios de um nome de variável |

## bind()

Conecta uma classe a uma interface.

### Exemplo de uso

```php
<?php

use KeilielOliveira\AutoMaid\MagicHouseKeeper;
use KeilielOliveira\AutoMaid\MagicMaid;

require_once 'vendor/autoload.php';
require_once 'tests/Stubs/StubClass.php';

interface I {
}

class A implements I {
}

MagicHouseKeeper::bind( I::class, A::class );
MagicMaid::run( function ( I $i ): void {} );

```

### Argumentos

| Nome | Tipo | Sintaxe | Descrição |
|------|------|--------|-----------|
| $interface | class-string | 'MyInterface' | interface a ser conectada com a classe |
| $class | class-string | 'MyClass' | classe que será conectada a interface |

### Retorno

| Tipo | Caso | Descrição |
|------|------|-----------|
| void | padrão | nada é retornado |
| RepositoryError | interface inválida | erro quando a interface passada não é encontrada |
| RepositoryError | classe inválida | erro quando a classe passada não é encontrada |
| RepositoryError | classe não implementa interface | erro quando a classe passada não implementa a interface passada |


