<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class chave extends Model
{
    protected $table = 'chave';

    protected $fillable = [
        'codigo',
        'id_ambiente',
        'situacao',
        'id_funcionario'
    ];

    public function ambiente(): BelongsTo
    {
        return $this->belongsTo(ambiente::class, 'id_ambiente');
    }
}