# Introdução

**Maid** é a classe responsável por criar objetos e executar funções, injetando automaticamente suas dependências. Ela opera de forma simples, primeiro analisando a classe ou função, identificando suas dependências, e então mapeando-as. Por fim, ela tenta resolver automaticamente as dependências e injetar na criação do objeto ou execução da função.

Ela possui poucas funcionalidades e é bem simples de ser utilizada, também possuindo uma versão estática com escopo global chamada **MagicMaid**. Esta será a classe utilizada para os exemplos desta documentação, os métodos e sintaxes são as mesmos da classe padrão.

# Especificações

## Erros

Existem alguns erros que não serão listados na seção abaixo por fazerem parte dos métodos sinalizados como ```@internal```, mas, em geral, não haverá nenhum contato direto com eles, eles são utilizados mais internamente. Mas em alguns erros **HouseKeeperError** e **MaidError**, eles podem ser acessados no backtrace, eles somente sinalizam o que a **HouseKeeper** tentou e falhou, somente isso.

## Ordem de busca dos argumentos

Os argumentos sempre serão buscados em uma ordem específica, sendo esta: **Argumentos passados utilizando o método use() da classe Maid**, **Argumentos padrão definidos para a classe com setDefaultArgsTo()**, **instâncias salvas**, **auto-resolução do argumento** e por fim **argumentos de uso geral definidos com setGeneralArgs**.

A auto-resolução é um complemento da busca de instâncias salvas, em casos onde o argumento requerido é um objeto, e não foi possível encontrar uma instância dele nos passos anteriores. A auto-resolução tenta recursivamente criar esse objeto, e somente caso não consiga, faz a última tentativa em argumentos gerais.

# Métodos

## use()

Define um conjunto de argumentos que poderá ser usado na criação do objeto ou execução da função atual, sendo acessível somente ao objeto sendo criado ou função sendo executada. Este método não possui validações com relação ao seu conteúdo, ele simplesmente define os argumentos, se duas ou mais chamadas seguidas forem passadas, a última irá sobrescrever todas as outras. Os argumentos passados serão acessíveis somente ao primeiro nível de DI, ou seja, eles não estarão disponíveis para as dependências da classe sendo instanciada.

### Exemplo de uso

```php
<?php

use KeilielOliveira\AutoMaid\MagicMaid;

require_once 'vendor/autoload.php';

MagicMaid::use( ['argOne' => 'Argumento qualquer'] );

// o próximo método chamado irá usar esses argumentos

```

### Argumentos

| Nome | Tipo | Sintaxe | Descrição |
|------|------|--------|-----------|
| $args | array<non-empty-string, mixed> | ['key' => 'value'] | array contendo conjunto de chaves e valores, onde as chaves são os nomes dos argumentos |

### Retorno

| Tipo | Caso | Descrição |
|------|------|-----------|
| self | padrão | retorna uma instância de si mesmo |
| MaidError | nome de argumento inváodlo | retorna um erro quando o nome de um argumento não segue a convenção de nomes de variáveis do PHP |

## get()

Recupera ou cria o objeto da classe recebida, caso uma instância da classe tenha sido criada anteriormente, retorna ela, caso nenhuma instância exista, cria uma.

### Exemplo de uso

```php
<?php

use KeilielOliveira\AutoMaid\MagicMaid;

require_once 'vendor/autoload.php';

MagicMaid::use( ['argOne' => 'Argumento qualquer'] );

// como não há objeto criado, cria um e retorna
MagicMaid::get( 'MyClass' );

// como agora há um objeto criado, retorna ele
MagicMaid::get( 'MyClass' );

```

### Argumentos

| Nome | Tipo | Sintaxe | Descrição |
|------|------|--------|-----------|
| $class | class-string | 'MyClass' | nome da classe que espera o objeto |

### Retorno

| Tipo | Caso | Descrição |
|------|------|-----------|
| object | padrão | retorno padrão, objeto da classe recebida |
| MaidError | classe inválida | erro quando o nome da classe recebida é inválida |
| HouseKeeperError | argumento não encontrado | erro quando um argumento não opcional requerido pelo construtor da classe ou função não é encontrado |
| HouseKeeperError | loop detectado | erro quando um loop de dependências é detectado |
| MaidError | tipo de argumento inválido | erro quando o tipo do argumento encontrado não é o mesmo do tipo esperado |

## new()

Cria um objeto da classe recebida, semelhante ao **get()**, mas sempre cria um objeto. Como o gerenciador de instâncias só armazena a última criada, sempre sobrescreve a instância anterior.

### Exemplo de uso

```php
<?php

use KeilielOliveira\AutoMaid\MagicMaid;

require_once 'vendor/autoload.php';

MagicMaid::use( ['argOne' => 'Argumento qualquer'] );

// como não há objeto criado, cria um e retorna
MagicMaid::new( 'MyClass' );

// ignora o objeto criado anteriormente e cria um
MagicMaid::new( 'MyClass' );

```

### Argumentos

| Nome | Tipo | Sintaxe | Descrição |
|------|------|--------|-----------|
| $class | class-string | 'MyClass' | nome da classe que espera o objeto |

### Retorno

| Tipo | Caso | Descrição |
|------|------|-----------|
| object | padrão | retorno padrão, objeto da classe recebida |
| MaidError | classe inválida | erro quando o nome da classe recebida é inválida |
| HouseKeeperError | argumento não encontrado | erro quando um argumento não opcional requerido pelo construtor da classe ou função não é encontrado |
| HouseKeeperError | loop detectado | erro quando um loop de dependências é detectado |
| MaidError | tipo de argumento inválido | erro quando o tipo do argumento encontrado não é o mesmo do tipo esperado |

## run()

Executa uma função nomeada ou anônima injetando os argumentos.

### Exemplo de uso

```php
<?php

use KeilielOliveira\AutoMaid\MagicMaid;

require_once 'vendor/autoload.php';

MagicMaid::use( ['argOne' => 'Argumento qualquer'] );

// Executa a função e retorna o resultado
MagicMaid::run( function ( string $argOne ): void {} );

```

### Argumentos

| Nome | Tipo | Sintaxe | Descrição |
|------|------|--------|-----------|
| $function | string\|Closure | 'functionName'\|function(): void {} | função ou nome de função a ser executada |

### Retorno

| Tipo | Caso | Descrição |
|------|------|-----------|
| object | padrão | resultado da função |
| MaidError | função inválida | erro quando o nome da função recebida é inválida |
| HouseKeeperError | argumento não encontrado | erro quando um argumento não opcional requerido pelo construtor da classe ou função não é encontrado |
| MaidError | tipo de argumento inválido | erro quando o tipo do argumento encontrado não é o mesmo do tipo esperado |


