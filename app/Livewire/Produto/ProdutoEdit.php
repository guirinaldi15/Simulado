<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoEdit extends Component
{
    public $nome;
    public $especificacao;
    public $valor;
    public $produtoId;

    public function mount($id)
    {
        $produto = Produto::find($id);
        $produto->produtoId = $this->id;
        $produto->nome = $this->nome;
        $produto->valor = $this->valor;
        $produto->especificacao = $this->especificacao;
    }
    public function update()
    {
        $produto = Produto::find();
        $produto->nome = $this->nome;
        $produto->valor = $this->valor;
        $produto->especificacao = $this->especificacao;
        $produto->save();

        session()->flash('status', 'Atualizado com sucesso!');
        $this->redirect('produto.produto-index');
    }

    public function render()
    { {
            return view('livewire.produto.produto-edit');
        }
    }
}
