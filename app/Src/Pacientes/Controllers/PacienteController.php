<?php

namespace App\Src\Pacientes\Controllers;

use App\Http\Controllers\Controller;
use App\Src\Pacientes\Dtos\PacienteDto;
use App\Src\Pacientes\Services\PacienteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PacienteController extends Controller
{
    /**
     * @param PacienteService $service
     */
    public function __construct(
        protected PacienteService $service
    ) {}

    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $pacientes = $this->service->listAll();
        return response()->json($pacientes);
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $paciente = $this->service->getById($id);
        if (!$paciente) {
            return response()->json(['message' => 'Paciente no encontrado'], 404);
        }
        return response()->json($paciente);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $dto = PacienteDto::fromRequest($request->all());
        $paciente = $this->service->store($dto);
        return response()->json($paciente, 201);
    }

    /**
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $dto = PacienteDto::fromRequest($request->all());
        $updated = $this->service->update($id, $dto);
        
        if (!$updated) {
            return response()->json(['message' => 'No se pudo actualizar el paciente'], 404);
        }

        return response()->json(['message' => 'Paciente actualizado correctamente']);
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->service->destroy($id);
        
        if (!$deleted) {
            return response()->json(['message' => 'No se pudo eliminar el paciente'], 404);
        }

        return response()->json(['message' => 'Paciente eliminado correctamente']);
    }
}
