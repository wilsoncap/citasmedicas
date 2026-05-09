<?php

namespace App\Src\Doctores\Services;

use App\Src\Doctores\Dtos\DoctorDto;
use App\Src\Doctores\Repositories\DoctorRepository;
use Illuminate\Database\Eloquent\Collection;
use App\Src\Doctores\Modelos\Doctor;

class DoctorService
{
    /**
     * @param DoctorRepository $repository
     */
    public function __construct(
        protected DoctorRepository $repository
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
     * @return Doctor|null
     */
    public function getById(int $id): ?Doctor
    {
        return $this->repository->findById($id);
    }

    /**
     * @param DoctorDto $dto
     * @return Doctor
     */
    public function store(DoctorDto $dto): Doctor
    {
        return $this->repository->create($dto->toArray());
    }

    /**
     * @param int $id
     * @param DoctorDto $dto
     * @return bool
     */
    public function update(int $id, DoctorDto $dto): bool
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
