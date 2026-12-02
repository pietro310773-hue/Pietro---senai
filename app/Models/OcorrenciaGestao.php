<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OcorrenciaGestao extends Model
{
    protected $table = 'ocorrencias_gestao';

    protected $fillable = [
        'rm_aluno', 'id_aluno', 'turma_aluno', 'gestao_responsavel', 'ocorrido', 'procedimento_realizado',
    ];
}
