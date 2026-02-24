<div>
 
   <input wire:model="busca" placeholder="Buscar cliente">

   <input wire:model="nome" placeholder="Nome">
   <button wire:click="salvar">Salvar</button

    @@foreach ($clietes as $c)
        {{ $c->nome }}
    @endforeach

</div>
