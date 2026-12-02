<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OcorrenciaInspetora extends Model
{
    protected $table = 'ocorrencias_inspetoras';

    protected $fillable = [
        'rm_aluno', 'id_aluno', 'turma_aluno', 'inspetora_responsavel', 'ocorrido', 'procedimento_realizado',
    ];
}
