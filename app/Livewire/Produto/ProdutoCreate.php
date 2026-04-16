<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoCreate extends Component
{
    public $nome;
    public $especificacao;
    public $valor;

    public function store()
    {
        $produto = Produto::create([
            'nome' => $this->nome,
            'especificacao' => $this->especificacao,
            'valor' => $this->valor,
        ]);
        return response()->json($produto);
        session()->flash('status', 'Cadastrado com sucesso!');
        $this->redirect('produto.produto-index');
    }
    public function render()
    {
        return view('livewire.produto.produto-create');
    }
}
