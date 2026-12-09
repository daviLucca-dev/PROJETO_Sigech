<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\funcionario;
use App\Models\movimentacao;

class MinhasMovimentacoes extends Controller
{
    public function MinhasMovimentacoes(Request $request)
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

        // Busca as movimentações do funcionário.
        $movimentacoes = collect();

        if ($funcionario) {

            $movimentacoes = movimentacao::with([
                'chave.ambiente'
            ])
                ->where('id_funcionario_retirada', $funcionario->id)
                ->orderByDesc('data_retirada')
                ->orderByDesc('hora_retirada')
                ->get();
        }

        return view('MinhasMovimentacoes', compact(
            'usuario',
            'funcionario',
            'iniciais',
            'movimentacoes'
        ));
    }
}
