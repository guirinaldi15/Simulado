<?php

use App\Livewire\Produto\ProdutoCreate;
use App\Livewire\Produto\ProdutoEdit;
use App\Livewire\Produto\ProdutoIndex;
use App\Livewire\Usuario\UsuarioCreate;
use App\Livewire\Usuario\UsuarioIndex;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/produto/create', ProdutoCreate::class)->name('produto.create');
Route::get('/produto/edit', ProdutoEdit::class)->name('produto.edit');
Route::get('/produto/index', ProdutoIndex::class)->name('produto.index');

Route::get('/usuario/create' , UsuarioCreate::class)->name('produto.create');
Route::get('/usuario/index' , UsuarioIndex::class)->name('produto.index');
Route::get('/usuario/edit' , UsuarioCreate::class)->name('produto.edit');






