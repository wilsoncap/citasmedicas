<?php

namespace App\Src\Doctores\Repositories;

use App\Src\Doctores\Modelos\Doctor;
use Illuminate\Database\Eloquent\Collection;

class DoctorRepository
{
    /**
     * @return Collection
     */
    public function getAll(): Collection
    {
        return Doctor::all();
    }

    /**
     * @param int $id
     * @return Doctor|null
     */
    public function findById(int $id): ?Doctor
    {
        return Doctor::find($id);
    }

    /**
     * @param array $data
     * @return Doctor
     */
    public function create(array $data): Doctor
    {
        return Doctor::create($data);
    }

    /**
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $doctor = $this->findById($id);
        if (!$doctor) {
            return false;
        }
        return $doctor->update($data);
    }

    /**
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $doctor = $this->findById($id);
        if (!$doctor) {
            return false;
        }
        return $doctor->delete();
    }
}
