<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\chave;
use App\Models\funcionario;
use App\Models\movimentacao;

class DevolverChave extends Controller
{
    // Exibe as chaves em posse do funcionário.
    public function DevolverChave(Request $request)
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

        $chavesEmPosse = collect();

        if ($funcionario) {
            $chavesEmPosse = chave::with('ambiente')
                ->where('situacao', 'Retirada')
                ->where('id_funcionario', $funcionario->id)
                ->orderBy('codigo')
                ->get();
        }

        return view('DevolverChave', compact(
            'usuario',
            'funcionario',
            'iniciais',
            'chavesEmPosse'
        ));
    }

    // Registra a devolução da chave.
    public function registrarDevolucao(Request $request)
    {
        $request->validate([
            'id_chave' => 'required|integer|exists:chave,id'
        ]);

        $usuario = $request->attributes->get('usuario');

        $funcionario = funcionario::where('id_usuario', $usuario->id)
            ->first();

        if (!$funcionario) {
            return back()->with(
                'erro',
                'Seu usuário não possui um funcionário vinculado.'
            );
        }

        try {
            DB::transaction(function () use ($request, $funcionario) {

                $chave = chave::where('id', $request->id_chave)
                    ->lockForUpdate()
                    ->first();

                if (
                    !$chave ||
                    $chave->situacao !== 'Retirada' ||
                    (int) $chave->id_funcionario !== (int) $funcionario->id
                ) {
                    throw new \RuntimeException(
                        'Esta chave não está mais em sua posse.'
                    );
                }

                $movimentacao = movimentacao::where('id_chave', $chave->id)
                    ->where('id_funcionario_retirada', $funcionario->id)
                    ->where('situacao', 'Em andamento')
                    ->lockForUpdate()
                    ->first();

                if (!$movimentacao) {
                    throw new \RuntimeException(
                        'Não foi encontrada uma movimentação ativa para esta chave.'
                    );
                }

                $agora = now();

                $dataHoraRetirada = \Carbon\Carbon::parse(
                    $movimentacao->data_retirada . ' ' . $movimentacao->hora_retirada
                );

                $tempoUtilizacao = (int) $dataHoraRetirada->diffInMinutes($agora);

                // Atualiza a movimentação.
                $movimentacao->id_funcionario_devolucao = $funcionario->id;
                $movimentacao->data_devolucao = $agora->toDateString();
                $movimentacao->hora_devolucao = $agora->format('H:i:s');
                $movimentacao->tempo_utilizacao = $tempoUtilizacao;
                $movimentacao->situacao = 'Concluída';
                $movimentacao->save();

                // Libera a chave para uma nova retirada.
                $chave->situacao = 'Disponível';
                $chave->id_funcionario = null;
                $chave->save();
            });

            return redirect()
                ->route('devolver.chave')
                ->with('sucesso', 'Chave devolvida com sucesso!');

        } catch (\Throwable $erro) {

            return back()->with(
                'erro',
                $erro instanceof \RuntimeException
                    ? $erro->getMessage()
                    : 'Não foi possível registrar a devolução. Tente novamente.'
            );
        }
    }
}
