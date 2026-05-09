# Sistema de Citas Médicas - Laravel 12

Este es un proyecto de ejemplo desarrollado en Laravel 12 que implementa una arquitectura modular por capas (Controller -> Service -> Repository -> DTO) para la gestión de médicos, pacientes y citas.

## 🚀 Guía de Instalación

Sigue estos pasos para configurar el proyecto localmente después de clonarlo:

### 1. Requisitos Previos
*   PHP >= 8.2
*   Composer
*   Node.js & NPM
*   MySQL o SQLite

### 2. Instalación de Dependencias
Instala las dependencias de PHP y JavaScript:
```bash
composer install
npm install
```

### 3. Configuración del Entorno
Copia el archivo de ejemplo `.env` y genera la clave de la aplicación:
```bash
cp .env.example .env
php artisan key:generate
```

> **Nota:** Configura tus credenciales de base de datos en el archivo `.env` recién creado.

### 4. Base de Datos y Datos de Prueba
Ejecuta las migraciones para crear las tablas y carga los datos de prueba (seeders):
```bash
php artisan migrate --seed
```

### 5. Compilación de Assets (Frontend)
Compila los archivos de CSS y JS:
```bash
npm run dev
# o para producción:
npm run build
```

### 6. Ejecución del Servidor
Inicia el servidor local de desarrollo:
```bash
php artisan serve
```

El proyecto estará disponible en `http://localhost:8000`.

---

## 🏗️ Arquitectura y Documentación Interna

El núcleo del negocio se encuentra en `app/Src/`, organizado modularmente. Para más detalles sobre la arquitectura por capas, los DTOs y la guía de consumo de la API (Postman), consulta:

👉 **[Documentación de Arquitectura y API (app/Src/README.md)](app/Src/README.md)**

## 🌐 Endpoints Principales
*   `GET /api/doctores` - Listar doctores
*   `GET /api/pacientes` - Listar pacientes
*   `GET /api/citas` - Listar citas médicas

---
Desarrollado para fines educativos.
