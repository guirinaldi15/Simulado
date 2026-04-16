<?php

namespace App\Livewire\Usuario;

use App\Models\Usuario;
use Livewire\Component;

class UsuarioIndex extends Component
{


    public function delete($id)
    {
        $usuario = Usuario::findOrFail($id);

        $this->authorize('delete', $usuario);

        $usuario->delete();
        session()->flash('status', 'Excluído com sucesso!');
        $this->redirect('produto.produto-index');
    }


    public function render()
    {
        $usuario = Usuario::all();
        return view('livewire.usuario.usuario-index', compact('usuario'));
    }
}
