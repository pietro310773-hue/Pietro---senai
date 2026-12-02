<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach (Schema::getForeignKeys('ocorrencia_log') as $foreignKey) {
            if ($foreignKey['columns'] === ['id_ocorrencia'] && $foreignKey['foreign_table'] === 'ocorrencias') {
                Schema::table('ocorrencia_log', function (Blueprint $table) use ($foreignKey) {
                    $table->dropForeign($foreignKey['name']);
                });
            }
        }

        Schema::create('ocorrencias_gestao', function (Blueprint $table) {
            $table->id();
            $table->string('rm_aluno', 5);
            $table->foreignId('id_aluno')->constrained('aluno')->cascadeOnDelete();
            $table->string('turma_aluno', 10);
            $table->foreignId('gestao_responsavel')->constrained('gestao')->cascadeOnDelete();
            $table->string('ocorrido', 200);
            $table->text('procedimento_realizado');
            $table->timestamps();
        });

        DB::table('ocorrencias_inspetoras')->insertUsing(
            ['id', 'rm_aluno', 'id_aluno', 'turma_aluno', 'inspetora_responsavel', 'ocorrido', 'procedimento_realizado', 'created_at', 'updated_at'],
            DB::table('ocorrencias')
                ->select('ocorrencias.id', 'ocorrencias.rm_aluno', 'ocorrencias.id_aluno', 'ocorrencias.turma_aluno', 'ocorrencias.inspetora_responsavel', 'ocorrencias.ocorrido', 'ocorrencias.procedimento_realizado', 'ocorrencias.created_at', 'ocorrencias.updated_at')
                ->whereNotExists(function ($query) {
                    $query->selectRaw('1')
                        ->from('ocorrencias_inspetoras as existentes')
                        ->whereColumn('existentes.id', 'ocorrencias.id');
                })
        );

        Schema::drop('ocorrencias');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('ocorrencias', function (Blueprint $table) {
            $table->id();
            $table->string('rm_aluno', 5);
            $table->foreignId('id_aluno')->constrained('aluno')->cascadeOnDelete();
            $table->string('turma_aluno', 10);
            $table->foreignId('inspetora_responsavel')->constrained('inspetoras')->cascadeOnDelete();
            $table->string('ocorrido', 200);
            $table->text('procedimento_realizado');
            $table->timestamps();
        });

        DB::table('ocorrencias')->insertUsing(
            ['id', 'rm_aluno', 'id_aluno', 'turma_aluno', 'inspetora_responsavel', 'ocorrido', 'procedimento_realizado', 'created_at', 'updated_at'],
            DB::table('ocorrencias_inspetoras')->select('id', 'rm_aluno', 'id_aluno', 'turma_aluno', 'inspetora_responsavel', 'ocorrido', 'procedimento_realizado', 'created_at', 'updated_at')
        );

        Schema::dropIfExists('ocorrencias_gestao');

        Schema::table('ocorrencia_log', function (Blueprint $table) {
            $table->foreign('id_ocorrencia')->references('id')->on('ocorrencias')->cascadeOnDelete();
        });
    }
};
