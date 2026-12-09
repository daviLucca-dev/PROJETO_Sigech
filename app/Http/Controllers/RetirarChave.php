<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\chave;
use App\Models\funcionario;
use App\Models\movimentacao;

class RetirarChave extends Controller
{
    // Exibir página de retirada
    public function RetirarChave(Request $request)
    {
        $usuario = $request->attributes->get('usuario');

        $funcionario = funcionario::where('id_usuario', $usuario->id)
            ->first();

        $nome = $funcionario->nome ?? $usuario->nome;

        $iniciais = collect(preg_split('/\s+/', trim($nome)))
            ->filter()
            ->take(2)
            ->map(fn($parte) => mb_strtoupper(mb_substr($parte, 0, 1)))
            ->implode('');

        $chavesDisponiveis = chave::with('ambiente')
            ->where('situacao', 'Disponível')
            ->orderBy('codigo')
            ->get();

        return view('RetirarChave', compact(
            'usuario',
            'funcionario',
            'iniciais',
            'chavesDisponiveis'
        ));
    }

    // Registrar retirada de uma chave
    public function registrarRetirada(Request $request)
    {
        $request->validate([
            'id_chave' => 'required|integer|exists:chave,id'
        ]);

        $usuario = $request->attributes->get('usuario');

        $funcionario = funcionario::where('id_usuario', $usuario->id)
            ->first();

        if (!$funcionario) {
            return back()->with('erro', 'Seu usuário não possui um funcionário vinculado.');
        }

        try {

            DB::transaction(function () use ($request, $funcionario) {

                // Bloquear a chave durante a operação
                $chave = chave::where('id', $request->id_chave)
                    ->lockForUpdate()
                    ->first();

                if (!$chave || $chave->situacao !== 'Disponível') {
                    throw new \RuntimeException(
                        'Esta chave não está mais disponível. Atualize a página.'
                    );
                }

                // Atualizar situação e responsável pela chave
                $chave->situacao = 'Retirada';
                $chave->id_funcionario = $funcionario->id;
                $chave->save();

                // Registrar movimentação
                $movimentacao = new movimentacao();

                $movimentacao->id_chave = $chave->id;
                $movimentacao->id_funcionario_retirada = $funcionario->id;
                $movimentacao->id_funcionario_devolucao = null;
                $movimentacao->data_retirada = now()->toDateString();
                $movimentacao->hora_retirada = now()->format('H:i:s');
                $movimentacao->situacao = 'Em andamento';

                $movimentacao->save();
            });

            return redirect()
                ->route('retirar.chave')
                ->with('sucesso', 'Chave retirada com sucesso!');

        } catch (\Throwable $erro) {

            return back()->with(
                'erro',
                $erro instanceof \RuntimeException
                    ? $erro->getMessage()
                    : 'Não foi possível registrar a retirada. Tente novamente.'
            );
        }
    }
}
