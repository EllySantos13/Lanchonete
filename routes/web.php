<?php

use App\Livewire\Clientes;
use App\Livewire\Pedidos;
use App\Livewire\Produtos;
use Illuminate\Support\Facades\Route;

Route::get('/clientes', Clientes::class);
Route::get('/produtos', Produtos::class);
Route::get('/pedidos', Pedidos::class);