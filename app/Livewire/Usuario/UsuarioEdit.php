<?php

namespace App\Livewire\Usuario;

use App\Models\Usuario;
use Livewire\Component;

class UsuarioEdit extends Component
{

    public $nome;
    public $email;
    public $senha;

      public function mount($id)
    {
        $usuario = Usuario::find($id);
        $usuario->usuarioId = $this->id;
        $usuario->nome = $this->nome;
        $usuario->email = $this->email;
        $usuario->senha = $this->senha;
    }
    public function render()
    {
        return view('livewire.usuario.usuario-edit');
    }
}
