<?php

namespace App\Src\CitasMedicas\Controllers;

use App\Http\Controllers\Controller;
use App\Src\CitasMedicas\Dtos\CitaMedicaDto;
use App\Src\CitasMedicas\Services\CitaMedicaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CitaMedicaController extends Controller
{
    /**
     * @param CitaMedicaService $service
     */
    public function __construct(
        protected CitaMedicaService $service
    ) {}

    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $citas = $this->service->listAll();
        return response()->json($citas);
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $cita = $this->service->getById($id);
        if (!$cita) {
            return response()->json(['message' => 'Cita médica no encontrada'], 404);
        }
        return response()->json($cita);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $dto = CitaMedicaDto::fromRequest($request->all());
        $cita = $this->service->store($dto);
        return response()->json($cita, 201);
    }

    /**
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $dto = CitaMedicaDto::fromRequest($request->all());
        $updated = $this->service->update($id, $dto);
        
        if (!$updated) {
            return response()->json(['message' => 'No se pudo actualizar la cita médica'], 404);
        }

        return response()->json(['message' => 'Cita médica actualizada correctamente']);
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->service->destroy($id);
        
        if (!$deleted) {
            return response()->json(['message' => 'No se pudo eliminar la cita médica'], 404);
        }

        return response()->json(['message' => 'Cita médica eliminada correctamente']);
    }
}
