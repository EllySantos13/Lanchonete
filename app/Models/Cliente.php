<?php

namespace App\Models;

use App\Livewire\Pedidos;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    public function pedidos(){
        return $this->belongsTo(Pedido::class);
    }
}
