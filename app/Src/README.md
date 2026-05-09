# Documentación del Proyecto: Sistema de Citas Médicas

Este proyecto utiliza una **Arquitectura por Capas** organizada de forma modular dentro del directorio `app/Src`. Esta estructura separa las responsabilidades de la aplicación para facilitar su mantenimiento y escalabilidad.

## 🏗️ Arquitectura por Capas

Cada módulo (`Doctores`, `Pacientes`, `CitasMedicas`) sigue el siguiente flujo de datos:

1.  **Controller:** Recibe las peticiones HTTP, utiliza **DTOs** para estructurar los datos y delega la lógica al Servicio.
2.  **Service:** Contiene la **Lógica de Negocio**. Es el puente entre el controlador y los datos.
3.  **Repository:** Se encarga exclusivamente de la **Persistencia** (Consultas Eloquent).
4.  **DTO (Data Transfer Object):** Objetos que aseguran que los datos viajen de forma estructurada y tipada entre capas.

### Estructura de Directorios por Módulo

```text
app/Src/[Modulo]/
├── Controllers/    # Controladores de la API
├── Services/       # Lógica de negocio
├── Repositories/   # Acceso a datos (Eloquent)
├── Dtos/           # Objetos de transferencia de datos
└── Modelos/        # Modelos Eloquent (Doctor, Paciente, CitaMedica)
```

## 🌐 API Endpoints

| Módulo | Endpoint | Métodos |
| :--- | :--- | :--- |
| **Doctores** | `/api/doctores` | GET, POST, PUT, DELETE |
| **Pacientes** | `/api/pacientes` | GET, POST, PUT, DELETE |
| **Citas** | `/api/citas` | GET, POST, PUT, DELETE |

## 🚀 Guía de Consumo (Postman)

Asegúrate de enviar el header `Content-Type: application/json` en tus peticiones POST y PUT.

### 1. Doctores
**POST / PUT** `/api/doctores`
```json
{
    "nombre": "Dr. Strange",
    "telefono": 555888999
}
```

### 2. Pacientes
**POST / PUT** `/api/pacientes`
```json
{
    "nombre": "Steve Rogers",
    "telefono": 555777666
}
```

### 3. Citas Médicas
**POST / PUT** `/api/citas`
```json
{
    "fecha": "2026-05-20 10:00:00",
    "doctor_id": 1,
    "paciente_id": 1
}
```

## 🗄️ Base de Datos

### Relaciones
*   Un **Doctor** tiene muchas **Citas Médicas**.
*   Un **Paciente** tiene muchas **Citas Médicas**.
*   Una **Cita Médica** pertenece a un **Doctor** y a un **Paciente**.

### Datos de Prueba (Seeders)
Para inicializar la base de datos con datos de ejemplo:
```bash
php artisan migrate --seed
```

---
*Documentación actualizada el 9 de mayo de 2026 para reflejar la arquitectura por capas y guía de consumo.*
