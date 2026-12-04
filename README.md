# Introdução

**AutoMaid** é uma biblioteca de DI que automatiza o processo de injetar as dependências em construtores de classes e funções. Ela oferece as principais funcionalidades para isso e também serve como um gerenciador de instâncias simples.

> [!WARNING]
> Essa biblioteca foi feita com propósitos de aprendizado sobre DI e PHP, como seu autor, não posso garantir sua eficácia em cenário de uso real, assim como não posso garantir sua otimização, esteja avisado.

# Uso rápido

```php
<?php

use KeilielOliveira\AutoMaid\MagicMaid;

require_once 'vendor/autoload.php';

class A {
    public function __construct() {
    }
}

class B {
    public function __construct( A $a ) {
    }
}

class C {
    public function __construct( int $a, B $b, $c = 'opcional' ) {
    }

    public function test(): void {
        echo 'Tudo certo!';
    }
}

$object = MagicMaid::use( ['a' => 10] )::get( C::class );
$object->test();

```

# Instalação e requisitos

Ainda não publicado, clone o repositório com ```git clone``` e instale via Composer.

# Documentação

Nenhuma configuração prévia é necessária, tudo é feito em tempo de execução, cada método possui uma descrição simplificada do que faz. Há somente duas classes para utilizar todas as funcionalidades, sendo elas **Maid** e **HouseKeeper**. Para mais detalhes e especificações de cada uma delas, siga os links abaixo.

* [Maid](./docs/Maid.md)
* [HouseKeeper](./docs/HouseKeeper.md)

# Licença

[MIT](./LICENSE)
