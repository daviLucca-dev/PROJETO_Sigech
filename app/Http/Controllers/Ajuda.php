<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\funcionario;

class Ajuda extends Controller
{
    public function Ajuda(Request $request)
    {
        $usuario = $request->attributes->get('usuario');

        $funcionario = funcionario::where(
            'id_usuario',
            $usuario->id
        )->first();

        $nome = $funcionario->nome ?? $usuario->nome;

        $iniciais = collect(preg_split('/\s+/', trim($nome)))
            ->filter()
            ->take(2)
            ->map(fn($parte) => mb_strtoupper(mb_substr($parte, 0, 1)))
            ->implode('');

        return view('Ajuda', compact(
            'usuario',
            'funcionario',
            'iniciais'
        ));
    }
}