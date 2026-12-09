<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\funcionario;
use App\Models\chave;
use App\Models\Movimentacao;

class FuncionarioHome extends Controller
{
    public function FuncionarioHome(Request $request)
    {
        // Usuário autenticado
        $usuario = $request->attributes->get('usuario');

        // Buscar funcionário vinculado ao usuário
        $funcionario = funcionario::where('id_usuario', $usuario->id)
            ->first();

        // Nome do funcionário ou nome do usuário
        $nome = $funcionario->nome ?? $usuario->nome;

        // Gerar iniciais automaticamente
        $iniciais = collect(preg_split('/\s+/', trim($nome)))
            ->filter()
            ->take(2)
            ->map(fn($parte) => mb_strtoupper(mb_substr($parte, 0, 1)))
            ->implode('');

        // Quantidade de chaves disponíveis
        $chavesDisponiveis = chave::where('situacao', 'Disponível')
            ->count();

        // Buscar chaves atualmente em posse do funcionário
        $minhasChaves = $funcionario
            ? chave::where('id_funcionario', $funcionario->id)
                ->where('situacao', 'Retirada')
                ->get()
            : collect();

        // Quantidade de chaves em posse do funcionário
        $chavesEmPosse = $minhasChaves->count();

        // Últimas movimentações do funcionário
        $ultimasMovimentacoes = $funcionario
            ? Movimentacao::with('chave')
                ->where('id_funcionario_retirada', $funcionario->id)
                ->orderByDesc('data_retirada')
                ->orderByDesc('hora_retirada')
                ->take(3)
                ->get()
            : collect();

        // Carregar a página
        return view('FuncionarioHome', compact(
            'usuario',
            'funcionario',
            'iniciais',
            'chavesDisponiveis',
            'chavesEmPosse',
            'minhasChaves',
            'ultimasMovimentacoes'
        ));
    }
}
