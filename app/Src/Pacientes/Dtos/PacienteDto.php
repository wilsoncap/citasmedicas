<?php

namespace App\Src\Pacientes\Dtos;

class PacienteDto
{
    /**
     * @param string|null $nombre
     * @param int|null $telefono
     */
    public function __construct(
        public readonly ?string $nombre = null,
        public readonly ?int $telefono = null
    ) {}

    /**
     * @param array $data
     * @return self
     */
    public static function fromRequest(array $data): self
    {
        return new self(
            nombre: $data['nombre'] ?? null,
            telefono: isset($data['telefono']) ? (int) $data['telefono'] : null
        );
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return array_filter([
            'nombre' => $this->nombre,
            'telefono' => $this->telefono,
        ], fn($value) => $value !== null);
    }
}
