<?php

namespace App\Http\Controllers;

use App\Models\OcorrenciaGestao;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OcorrenciaGestaoController
{
    public function index(): JsonResponse
    {
        return response()->json(['ocorrencias' => OcorrenciaGestao::all()]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'rm_aluno' => ['required', 'string', 'max:5'],
            'id_aluno' => ['required', 'integer', 'exists:aluno,id'],
            'turma_aluno' => ['required', 'string', 'max:10'],
            'gestao_responsavel' => ['required', 'integer', 'exists:gestao,id'],
            'ocorrido' => ['required', 'string', 'max:200'],
            'procedimento_realizado' => ['required', 'string'],
        ]);

        return response()->json(['ocorrencia' => OcorrenciaGestao::create($data)], 201);
    }

    public function show(OcorrenciaGestao $ocorrencia): JsonResponse
    {
        return response()->json(['ocorrencia' => $ocorrencia]);
    }

    public function update(Request $request, OcorrenciaGestao $ocorrencia): JsonResponse
    {
        $data = $request->validate([
            'rm_aluno' => ['sometimes', 'required', 'string', 'max:5'],
            'id_aluno' => ['sometimes', 'required', 'integer', 'exists:aluno,id'],
            'turma_aluno' => ['sometimes', 'required', 'string', 'max:10'],
            'gestao_responsavel' => ['sometimes', 'required', 'integer', 'exists:gestao,id'],
            'ocorrido' => ['sometimes', 'required', 'string', 'max:200'],
            'procedimento_realizado' => ['sometimes', 'required', 'string'],
        ]);

        $ocorrencia->update($data);

        return response()->json(['ocorrencia' => $ocorrencia]);
    }

    public function destroy(OcorrenciaGestao $ocorrencia): JsonResponse
    {
        $ocorrencia->delete();

        return response()->json(['message' => 'Ocorrência removida com sucesso.']);
    }
}
