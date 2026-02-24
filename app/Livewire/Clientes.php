<?php

namespace App\Livewire;

use App\Models\Cliente;
use Livewire\Component;

class Clientes extends Component
{
    public $nome, $endereco, $telefone, $cpf, $email, $clientes, $busca;
    public function render()
    {
        $this->clientes = Cliente::where('nome', 'like', "%{$this->busca}%")->get();
        return view('livewire.clientes');
    }

    public function salvar()
    {
        Cliente::create([
            'nome' => $this->nome,
            'endereco' => $this->endereco,
            'telefone' => $this->telefone,
            'cpf' => $this->cpf,
            'email' => $this->email,
            'senha' => bcrypt($this->senha)

        ]);
    }
}
