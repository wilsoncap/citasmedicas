<?php

namespace App\Src\Pacientes\Repositories;

use App\Src\Pacientes\Modelos\Paciente;
use Illuminate\Database\Eloquent\Collection;

class PacienteRepository
{
    /**
     * @return Collection
     */
    public function getAll(): Collection
    {
        return Paciente::all();
    }

    /**
     * @param int $id
     * @return Paciente|null
     */
    public function findById(int $id): ?Paciente
    {
        return Paciente::find($id);
    }

    /**
     * @param array $data
     * @return Paciente
     */
    public function create(array $data): Paciente
    {
        return Paciente::create($data);
    }

    /**
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $paciente = $this->findById($id);
        if (!$paciente) {
            return false;
        }
        return $paciente->update($data);
    }

    /**
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $paciente = $this->findById($id);
        if (!$paciente) {
            return false;
        }
        return $paciente->delete();
    }
}
