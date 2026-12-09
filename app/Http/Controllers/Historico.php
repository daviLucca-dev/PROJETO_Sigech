<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\funcionario;
use App\Models\movimentacao;

class Historico extends Controller
{
    public function Historico(Request $request)
    {
        // Recupera o usuário autenticado.
        $usuario = $request->attributes->get('usuario');

        // Localiza o funcionário vinculado ao usuário.
        $funcionario = funcionario::where('id_usuario', $usuario->id)
            ->first();

        $nome = $funcionario->nome ?? $usuario->nome;

        // Gera as iniciais do funcionário.
        $iniciais = collect(preg_split('/\s+/', trim($nome)))
            ->filter()
            ->take(2)
            ->map(fn($parte) => mb_strtoupper(mb_substr($parte, 0, 1)))
            ->implode('');

        // Busca TODAS as movimentações registradas.
        $movimentacoes = movimentacao::with([
            'chave.ambiente',
            'funcionarioRetirada'
        ])
            ->orderByDesc('data_retirada')
            ->orderByDesc('hora_retirada')
            ->get();

        return view('Historico', compact(
            'usuario',
            'funcionario',
            'iniciais',
            'movimentacoes'
        ));
    }
}
