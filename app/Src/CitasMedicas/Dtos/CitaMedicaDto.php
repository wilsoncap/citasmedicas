<?php

namespace App\Src\CitasMedicas\Dtos;

class CitaMedicaDto
{
    /**
     * @param string|null $fecha
     * @param int|null $doctor_id
     * @param int|null $paciente_id
     */
    public function __construct(
        public readonly ?string $fecha = null,
        public readonly ?int $doctor_id = null,
        public readonly ?int $paciente_id = null
    ) {}

    /**
     * @param array $data
     * @return self
     */
    public static function fromRequest(array $data): self
    {
        return new self(
            fecha: $data['fecha'] ?? null,
            doctor_id: isset($data['doctor_id']) ? (int) $data['doctor_id'] : null,
            paciente_id: isset($data['paciente_id']) ? (int) $data['paciente_id'] : null
        );
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return array_filter([
            'fecha' => $this->fecha,
            'doctor_id' => $this->doctor_id,
            'paciente_id' => $this->paciente_id,
        ], fn($value) => $value !== null);
    }
}
