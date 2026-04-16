<?php

namespace App\Livewire\Usuario;

use App\Models\Usuario;
use Livewire\Component;

class UsuarioCreate extends Component
{

    public $nome;
    public $email;
    public $senha;

    public function store()
    {
        $usuario = Usuario::create([
            'nome' => $this->nome,
            'email' => $this->email,
            'senha' => $this->senha,
        ]);
        return response()->json($usuario);
        session()->flash('status', 'Cadastrado com sucesso!');
        $this->redirect('produto.produto-index');
    }
    public function render()
    {
        return view('livewire.usuario.usuario-create');
    }
}
