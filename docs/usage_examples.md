# Introdução

Neste arquivo irei listar os mais diversos usos dessa biblioteca, apontando algumas de suas características e limitações ao longo disso.

## Ordem de busca de argumentos

Uma das príncipais funcionalidades dessa biblioteca, é que ela busca automaticamente pelos argumentos necessários, disponibilizando em **HouseKeeper**, varios métodos para definir argumentos previamente para uso.

E a biblioteca sempre busca os argumentos na mesma ordem, sem exceções, sendo essa:
1. argumentos passados pelo método use()
2. argumentos pré-definidos para a classe ou função via setDefaultArgsTo()
3. argumentos gerais pré-definidos
4. instâncias salvas
5. auto resolução de argumentos

Um pequeno exemplo para essas situações:

```php
<?php

use KeilielOliveira\AutoMaid\MagicHouseKeeper;
use KeilielOliveira\AutoMaid\MagicMaid;

require_once 'vendor/autoload.php';

class A {
    public function __construct( int $number ) {
    }
}

class B {
    public function __construct( int $number ) {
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

MagicHouseKeeper::setDefaultArgsTo( A::class, ['number' => 10] );
MagicHouseKeeper::setGeneralArgs( ['number' => 20] );

// $number recebe 10 dos argumentos padrão da classe A
MagicMaid::get( A::class );

// auto resolve $a criando uma intância de A automaticamente
MagicMaid::get( C::class );

// $number recebe 20 dos argumentos gerais
MagicMaid::get( B::class );

// $b recebe a intância criada de B
MagicMaid::get( D::class );

// $number recebe 30 pois a prioridade dos argumentos passados em use() é maior
MagicMaid::use( ['number' => 30] )::new( A::class );

```

## Binding de interfaces e classes abstratas

O binding é uma funcionalidade bem útil quando se lida com classes abstratas ou interfaces, e essa biblioteca possui essa funcionalidade, embora seja bem simplificada. O binding aqui simplesmente substitui o tipo da interface ou classe abstrata nos argumentos pela classe definida no binding, essa classe deve ou implementar a interface ou estender a classe abstrata.

O binding aqui possui algumas limitações, uma delas é que não é possível definir argumentos padrão diretamente para a classe abstrata ou interface. Mas essa limitação não é tão problemática quanto aparenta, pois existe uma forma de obter o mesmo resultado, mas de outra forma, como exemplificado abaixo.

```php
<?php

use KeilielOliveira\AutoMaid\MagicHouseKeeper;
use KeilielOliveira\AutoMaid\MagicMaid;

require_once 'vendor/autoload.php';

abstract class A {
}

interface I {
}

class B extends A {
}

class C implements I {
}

class D {
    public function __construct( A $a, I $i ) {
    }
}

class E extends A implements I {
}

// bindings feitos
MagicHouseKeeper::bind( A::class, B::class );
MagicHouseKeeper::bind( I::class, C::class );

// definindo argumentos padrão diretamente para a classe final ao invés da interface ou classe abstrata
MagicHouseKeeper::setDefaultArgsTo( B::class, ['arg' => 'value'] );

// D irá receber B e C
$d = MagicMaid::get( D::class );

// Substituindo os bindings
MagicHouseKeeper::bind( A::class, E::class );
MagicHouseKeeper::bind( I::class, E::class );

// D irá receber dois E
$d = MagicMaid::get( D::class );

```

## Argumentos nullable e opcionais

Essa biblioteca oferece suporte a todos os tipos de argumentos, e também a argumentos opcionais. No geral, ela sempre irá tentar resolver o argumento e passar um valor, mas caso não consiga resolver e o argumento seja opcional, ela simplesmente deixa o valor padrão dele, como exemplificado abaixo.

```php
<?php

use KeilielOliveira\AutoMaid\MagicMaid;

require_once 'vendor/autoload.php';

class A {
    public function __construct( ?int $a, int $b = 10, int $c = 20 ) {
    }
}

// A agora tem $a como null, $b como 10 e $c como 50
$a = MagicMaid::use( ['a' => null, 'c' => 50] )::get( A::class );

```
