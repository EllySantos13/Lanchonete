<div>
    <h2>Novo Pedido</h2>

    <input wire:model="busca" placeholder="Buscar produto">

    @@foreach ($produtos as $p)
    <div> 
        {{ $p->nome }} - R$ {{ $p->Valor }}
        <button wire:clik='add({{ $p->id }})'>Adicionar</button>
    </div>
    @endforeach
    <hr>

    <h3>Carrinho</h3>

    @@foreach ($carrinho as $item)
        {{ $item['nome'] }} - {{ $item['qtd'] }}
    @endforeach

    <button wire:click="finalizar">Finalizar Pedido</button>
</div>
