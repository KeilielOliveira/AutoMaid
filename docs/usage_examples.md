# Introdução

Esta documentação contém exemplos mais completos e específicos dos usos da AutoMaid, incluindo algumas características e limitações não mencionadas anteriormente.

## Prioridade de busca de argumentos

Quando Maid procura pelos argumentos internamente, ela sempre faz o mesmo caminho, logo há uma ordem de precedência dessa busca, sendo ela:

1. argumentos passados diretamente via use()
2. argumentos padrão definidos para a classe ou função com setInDefaultArgs()
3. argumentos gerais definidos com setInGeneralArgs()
4. instâncias criadas salvas internamente
5. tenta auto resolver o argumento

Nos dois últimos itens (4 e 5), só irão ocorrer caso o argumento sendo buscado possua um tipo que seja uma classe ou interface. Um exemplo completo de como ficaria o uso de cada nível.

```php
<?php

use KeilielOliveira\AutoMaid\MagicHouseKeeper;
use KeilielOliveira\AutoMaid\MagicMaid;

require_once 'vendor/autoload.php';

class A {
    public function __construct( int $id ) {
    }
}

class B {
    public function __construct( int $id ) {
    }
}

class C {
    public function __construct( A $a ) {
    }
}

class D {
    public function __construct( B $b ) {
    }
}

// $id recebe 10
MagicMaid::use( ['i' => 10] )::get( A::class );

// $id recebe 30
MagicHouseKeeper::setInGeneralArgs( ['i' => 30] );
MagicMaid::new( A::class );

// $id recebe 20
MagicHouseKeeper::setInDefaultArgs( A::class, ['i' => 20] );
MagicMaid::new( A::class );

// $a recebe a última instância criada de A
MagicMaid::get( C::class );

// nenhuma instância é encontrada, então Maid tenta criar uma nova instância e passar para $b
MagicMaid::get( D::class );

```

## Características do binding

O bind é uma ferramenta muito útil, AutoMaid consegue lidar com binds de classes abstratas e interfaces, porém há algumas situações em que classes abstratas e interfaces não são aceitas. Por exemplo, ao definir argumentos padrão para uma classe, o método setInDefaultArgs() irá lançar um erro caso uma interface ou classe abstrata seja passada, pois ele não consegue lidar com isso. Mas existem forma de lidar com essa situação, sendo a mais direta e simples, definir os argumentos para a classe usada no bind, como demonstrado abaixo.

```php
<?php

use KeilielOliveira\AutoMaid\MagicHouseKeeper;

require_once 'vendor/autoload.php';

interface I {
}

abstract class A {
}

class B extends A implements I {
}

MagicHouseKeeper::setInBindings( I::class, B::class );
MagicHouseKeeper::setInBindings( A::class, B::class );

MagicHouseKeeper::setInDefaultArgs( B::class, [] );

```

O próprio exemplo já demonstra a limitação, quando uma classe implementa uma interface e estende uma classe abstrata, HouseKeeper não consegue definir argumentos padrão distintos para cada um, para este cenário, a melhor opção é escolher o que mais é usado e definir os argumentos via setInDefaultArgs(), e para o restante, usar o método use().

```php
<?php

use KeilielOliveira\AutoMaid\MagicHouseKeeper;
use KeilielOliveira\AutoMaid\MagicMaid;

require_once 'vendor/autoload.php';

interface I {
}

abstract class A {
}

class B extends A implements I {
}

MagicHouseKeeper::setInBindings( I::class, B::class );
MagicHouseKeeper::setInBindings( A::class, B::class );

MagicHouseKeeper::setInDefaultArgs( B::class, ['arg' => 1] );

// cria uma instância de B usando $arg como 1
MagicMaid::new( I::class );

// cria uma instância de B usando $arg como 2
MagicMaid::use( ['arg' => 2] )::new( B::class );

```

Por fim, outra limitação do bind é AutoMaid não salva as instâncias criadas usando o bind como referência, mas sim o objeto criado.

```php
<?php

use KeilielOliveira\AutoMaid\MagicHouseKeeper;
use KeilielOliveira\AutoMaid\MagicMaid;

require_once 'vendor/autoload.php';

interface I {
}

abstract class A {
}

class B extends A implements I {
}

MagicHouseKeeper::setInBindings( I::class, B::class );
MagicHouseKeeper::setInBindings( A::class, B::class );

MagicHouseKeeper::setInDefaultArgs( B::class, ['arg' => 1] );

// salva uma instância de B usando como referencia B
MagicMaid::new( I::class );

// sobrescreve a instância salva de B com uma nova instância de B
MagicMaid::new( B::class );

```

## Gerenciamento de instâncias

Uma limitação de AutoMaid é seu gerenciador de instâncias, como seu objetivo não era esse, não implementei nada robusto. Isso levou a limitação de armazenamento de instâncias, somente uma instância de classe pode ser armazenada por vez, ao criar uma nova, a nova sobrescreve a anterior.

```php
<?php

use KeilielOliveira\AutoMaid\MagicMaid;

require_once 'vendor/autoload.php';

class A {
}

// cria uma nova instância de A e salva
MagicMaid::new( A::class );

// ignora a instância salva e sobrescreve com uma nova
MagicMaid::new( A::class );
```

Portanto, quando se é necessário manter uma instância, o ideal é ir usando o método get(), que não sobrescreve a instância salva. Mas em casos onde precisa de uma nova e não quer perder a anterior, a melhor opção é remover manualmente a instância do escopo do AutoMaid.

```php
<?php

use KeilielOliveira\AutoMaid\MagicMaid;

require_once 'vendor/autoload.php';

class A {
}

// cria uma nova instância de A e salva
MagicMaid::get( A::class );

// retorna a instância salva de A
$object = MagicMaid::get( A::class );

// $object mantém salva a instância anterior, e new cria uma nova
MagicMaid::new( A::class );
```
