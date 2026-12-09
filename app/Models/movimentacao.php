<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class movimentacao extends Model
{
    protected $table = 'movimentacao';

    protected $fillable = [
        'id_chave',
        'id_funcionario_retirada',
        'id_funcionario_devolucao',
        'data_retirada',
        'hora_retirada',
        'data_devolucao',
        'hora_devolucao',
        'tempo_utilizacao',
        'tipo_devolucao',
        'situacao'
    ];

    // Relacionamento com a chave
    public function chave()
    {
        return $this->belongsTo(chave::class, 'id_chave');
    }

    public function funcionarioRetirada()
    {
        return $this->belongsTo(
            funcionario::class,
            'id_funcionario_retirada'
        );
    }
}
