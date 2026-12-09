<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\funcionario;

class Perfil extends Controller
{
    public function Perfil(Request $request)
    {
        // Recupera o usuário autenticado
        $usuario = $request->attributes->get('usuario');

        // Busca o funcionário vinculado à conta
        $funcionario = funcionario::where(
            'id_usuario',
            $usuario->id
        )->first();

        // Define o nome utilizado no perfil
        $nome = $funcionario->nome ?? $usuario->nome;

        // Gera as iniciais
        $iniciais = collect(preg_split('/\s+/', trim($nome)))
            ->filter()
            ->take(2)
            ->map(fn($parte) => mb_strtoupper(mb_substr($parte, 0, 1)))
            ->implode('');

        return view('Perfil', compact(
            'usuario',
            'funcionario',
            'iniciais'
        ));
    }
}