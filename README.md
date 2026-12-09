# Introdução

**AutoMaid** é uma biblioteca de DI que simplifica o processo de injeção de dependências em classes e funções, injetando argumentos e dependências automaticamente. Ela fornece as principais funcionalidades para a automatização do processo de DI e um gerenciador de instâncias simples.

> [!WARNING]
> Essa é uma biblioteca com fins de aprendizado sobre DI e PHP no geral, como seu criador, não posso garantir sua eficacia e eficiência em cenários de uso real.

# Uso rápido

```php
<?php

use KeilielOliveira\AutoMaid\MagicMaid;

require_once 'vendor/autoload.php';

class User {
    public function __construct( public readonly string $name, public readonly int $id ) {
    }
}

class Order {
    public function __construct( private readonly User $user, private array $itens ) {
    }

    public function toString(): string {
        return sprintf( 'Usuário %s, ID %s comprou %s.', $this->user->name, $this->user->id, implode( ', ', $this->itens ) );
    }
}

$order = MagicMaid::use( ['name' => 'Admin', 'id' => 7, 'itens' => ['item um', 'item dois']] )::get( Order::class );
echo $order->toString();

```

# Instalação

Biblioteca ainda não publicada, caso deseje experimentar, instale via Composer seguindo o exemplo abaixo.

```json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "https://github.com/KeilielOliveira/AutoMaid.git"
        }
    ],
    "require": {
        "keiliel-oliveira/auto-maid": "dev-main"
    }
}
```

Para maiores detalhes sobre isso, leia a documentação oficial do [Composer](https://getcomposer.org/doc/05-repositories.md#vcs).

# Documentação

* [Maid](./docs/maid.md)
* [HouseKeeper](./docs/house_keeper.md)
* [Exemplos de uso](./docs/usage_examples.md)

# Licença

[Licença](./LICENSE)
