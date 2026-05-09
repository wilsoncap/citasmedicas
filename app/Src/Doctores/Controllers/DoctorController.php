<?php

namespace App\Src\Doctores\Controllers;

use App\Http\Controllers\Controller;
use App\Src\Doctores\Dtos\DoctorDto;
use App\Src\Doctores\Services\DoctorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    /**
     * @param DoctorService $service
     */
    public function __construct(
        protected DoctorService $service
    ) {}

    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $doctores = $this->service->listAll();
        return response()->json($doctores);
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $doctor = $this->service->getById($id);
        if (!$doctor) {
            return response()->json(['message' => 'Doctor no encontrado'], 404);
        }
        return response()->json($doctor);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $dto = DoctorDto::fromRequest($request->all());
        $doctor = $this->service->store($dto);
        return response()->json($doctor, 201);
    }

    /**
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $dto = DoctorDto::fromRequest($request->all());
        $updated = $this->service->update($id, $dto);
        
        if (!$updated) {
            return response()->json(['message' => 'No se pudo actualizar el doctor'], 404);
        }

        return response()->json(['message' => 'Doctor actualizado correctamente']);
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->service->destroy($id);
        
        if (!$deleted) {
            return response()->json(['message' => 'No se pudo eliminar el doctor'], 404);
        }

        return response()->json(['message' => 'Doctor eliminado correctamente']);
    }
}
