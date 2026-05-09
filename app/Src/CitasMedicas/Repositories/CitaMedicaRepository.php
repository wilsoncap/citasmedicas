<?php

namespace App\Src\CitasMedicas\Repositories;

use App\Src\CitasMedicas\Modelos\CitaMedica;
use Illuminate\Database\Eloquent\Collection;

class CitaMedicaRepository
{
    /**
     * @return Collection
     */
    public function getAll(): Collection
    {
        return CitaMedica::with(['doctor', 'paciente'])->get();
    }

    /**
     * @param int $id
     * @return CitaMedica|null
     */
    public function findById(int $id): ?CitaMedica
    {
        return CitaMedica::with(['doctor', 'paciente'])->find($id);
    }

    /**
     * @param array $data
     * @return CitaMedica
     */
    public function create(array $data): CitaMedica
    {
        return CitaMedica::create($data);
    }

    /**
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $cita = $this->findById($id);
        if (!$cita) {
            return false;
        }
        return $cita->update($data);
    }

    /**
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $cita = $this->findById($id);
        if (!$cita) {
            return false;
        }
        return $cita->delete();
    }
}
