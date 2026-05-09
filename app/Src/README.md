# Documentación del Módulo de Citas Médicas

Este documento describe la estructura y configuración de los componentes creados para la gestión de citas médicas, organizados de forma modular en el directorio `app/Src`.

## Estructura de Archivos (Modular)

Los modelos se han organizado por módulos dentro de `app/Src` para mantener una separación clara de responsabilidades:

```text
app/Src/
├── CitasMedicas/
│   └── CitaMedica.php
├── Doctores/
│   └── Doctor.php
└── Pacientes/
    └── Paciente.php
```

## Base de Datos

### Migraciones
Se crearon las siguientes tablas con sus respectivos campos:

1.  **doctores**
    *   `id`: Autoincremental (Primary Key).
    *   `nombre`: VARCHAR(255) nullable.
    *   `telefono`: INTEGER nullable.
2.  **pacientes**
    *   `id`: Autoincremental (Primary Key).
    *   `nombre`: VARCHAR(255) nullable.
    *   `telefono`: INTEGER nullable.
3.  **citas_medicas**
    *   `id`: Autoincremental (Primary Key).
    *   `fecha`: DATETIME nullable.
    *   `doctor_id`: Foreign Key referenciando a `doctores(id)`.
    *   `paciente_id`: Foreign Key referenciando a `pacientes(id)`.

### Relaciones (Eloquent)
*   **Doctor** tiene muchas **CitasMedicas**.
*   **Paciente** tiene muchas **CitasMedicas**.
*   **CitaMedica** pertenece a un **Doctor** y a un **Paciente**.

## Datos de Prueba (Seeders)

Se han configurado seeders para poblar las tablas con datos iniciales:
*   `DoctorSeeder`: Inserta doctores de ejemplo.
*   `PacienteSeeder`: Inserta pacientes de ejemplo.
*   `CitaMedicaSeeder`: Crea citas vinculando los doctores y pacientes anteriores.

Para ejecutar las migraciones y los seeders, utiliza:
```bash
php artisan migrate --seed
```

---
*Documentación generada automáticamente el 9 de mayo de 2026.*
