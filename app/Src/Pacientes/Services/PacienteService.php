<?php

namespace App\Src\Pacientes\Services;

use App\Src\Pacientes\Dtos\PacienteDto;
use App\Src\Pacientes\Repositories\PacienteRepository;
use Illuminate\Database\Eloquent\Collection;
use App\Src\Pacientes\Modelos\Paciente;

class PacienteService
{
    /**
     * @param PacienteRepository $repository
     */
    public function __construct(
        protected PacienteRepository $repository
    ) {}

    /**
     * @return Collection
     */
    public function listAll(): Collection
    {
        return $this->repository->getAll();
    }

    /**
     * @param int $id
     * @return Paciente|null
     */
    public function getById(int $id): ?Paciente
    {
        return $this->repository->findById($id);
    }

    /**
     * @param PacienteDto $dto
     * @return Paciente
     */
    public function store(PacienteDto $dto): Paciente
    {
        return $this->repository->create($dto->toArray());
    }

    /**
     * @param int $id
     * @param PacienteDto $dto
     * @return bool
     */
    public function update(int $id, PacienteDto $dto): bool
    {
        return $this->repository->update($id, $dto->toArray());
    }

    /**
     * @param int $id
     * @return bool
     */
    public function destroy(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
