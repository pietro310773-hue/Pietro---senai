<?php

namespace App\Http\Controllers;

use App\Models\OcorrenciaInspetora;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OcorrenciaInspetoraController
{
    public function index(): JsonResponse
    {
        return response()->json(['ocorrencias' => OcorrenciaInspetora::all()]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'rm_aluno' => ['required', 'string', 'max:5'],
            'id_aluno' => ['required', 'integer', 'exists:aluno,id'],
            'turma_aluno' => ['required', 'string', 'max:10'],
            'inspetora_responsavel' => ['required', 'integer', 'exists:inspetoras,id'],
            'ocorrido' => ['required', 'string', 'max:200'],
            'procedimento_realizado' => ['required', 'string'],
        ]);

        return response()->json(['ocorrencia' => OcorrenciaInspetora::create($data)], 201);
    }

    public function show(OcorrenciaInspetora $ocorrencia): JsonResponse
    {
        return response()->json(['ocorrencia' => $ocorrencia]);
    }

    public function update(Request $request, OcorrenciaInspetora $ocorrencia): JsonResponse
    {
        $data = $request->validate([
            'rm_aluno' => ['sometimes', 'required', 'string', 'max:5'],
            'id_aluno' => ['sometimes', 'required', 'integer', 'exists:aluno,id'],
            'turma_aluno' => ['sometimes', 'required', 'string', 'max:10'],
            'inspetora_responsavel' => ['sometimes', 'required', 'integer', 'exists:inspetoras,id'],
            'ocorrido' => ['sometimes', 'required', 'string', 'max:200'],
            'procedimento_realizado' => ['sometimes', 'required', 'string'],
        ]);

        $ocorrencia->update($data);

        return response()->json(['ocorrencia' => $ocorrencia]);
    }

    public function destroy(OcorrenciaInspetora $ocorrencia): JsonResponse
    {
        $ocorrencia->delete();

        return response()->json(['message' => 'Ocorrência removida com sucesso.']);
    }
}
