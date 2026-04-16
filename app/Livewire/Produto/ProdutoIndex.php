<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoIndex extends Component
{

    public function delete($id)
    {
        $produto = Produto::findOrFail($id);

        $this->authorize('delete', $produto);

        $produto->delete();
        session()->flash('status', 'Excluído com sucesso!');
        $this->redirect('produto.produto-index');
    }

    public function render()
    {
        $produto = Produto::all();
        return view('livewire.produto.produto-index', compact('produto'));
    }
}
