<?php

namespace App\Src\CitasMedicas\Services;

use App\Src\CitasMedicas\Dtos\CitaMedicaDto;
use App\Src\CitasMedicas\Repositories\CitaMedicaRepository;
use Illuminate\Database\Eloquent\Collection;
use App\Src\CitasMedicas\Modelos\CitaMedica;

class CitaMedicaService
{
    /**
     * @param CitaMedicaRepository $repository
     */
    public function __construct(
        protected CitaMedicaRepository $repository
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
     * @return CitaMedica|null
     */
    public function getById(int $id): ?CitaMedica
    {
        return $this->repository->findById($id);
    }

    /**
     * @param CitaMedicaDto $dto
     * @return CitaMedica
     */
    public function store(CitaMedicaDto $dto): CitaMedica
    {
        return $this->repository->create($dto->toArray());
    }

    /**
     * @param int $id
     * @param CitaMedicaDto $dto
     * @return bool
     */
    public function update(int $id, CitaMedicaDto $dto): bool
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
