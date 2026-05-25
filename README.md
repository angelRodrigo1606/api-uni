# API Universidad

REST API construida con **Laravel 13** para la gestión de una universidad. Implementa autenticación JWT, patrón Repository, DTOs y CRUD completo sobre las entidades del sistema.

## Stack

| Capa | Tecnología |
|---|---|
| Framework | Laravel 13.11 |
| PHP | 8.5 |
| Base de datos | MySQL |
| Autenticación | JWT (`php-open-source-saver/jwt-auth`) |
| Testing | Python 3 + `requests` |

---

## Estructura del proyecto

```
app/
├── DTOs/                          # Data Transfer Objects (readonly)
│   ├── EstudianteDTO.php
│   ├── ProfesorDTO.php
│   ├── DireccionDTO.php
│   ├── CursoDTO.php
│   └── InscripcionDTO.php
│
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php     # register, login, me, logout, refresh
│   │   ├── EstudianteController.php
│   │   ├── ProfesorController.php
│   │   ├── DireccionController.php
│   │   ├── CursoController.php
│   │   └── InscripcionController.php
│   ├── Middleware/
│   │   └── ForceJsonResponse.php  # Fuerza Accept: application/json
│   └── Requests/                  # Form Requests por entidad
│       ├── Auth/
│       ├── Estudiante/
│       ├── Profesor/
│       ├── Direccion/
│       ├── Curso/
│       └── Inscripcion/
│
├── Models/
│   ├── User.php                   # Implementa JWTSubject
│   ├── Estudiante.php
│   ├── Profesor.php
│   ├── Direccion.php
│   ├── Curso.php
│   └── Inscripcion.php
│
├── Repositories/
│   ├── Contracts/                 # Interfaces
│   │   ├── RepositoryInterface.php
│   │   ├── EstudianteRepositoryInterface.php
│   │   ├── ProfesorRepositoryInterface.php
│   │   ├── DireccionRepositoryInterface.php
│   │   ├── CursoRepositoryInterface.php
│   │   └── InscripcionRepositoryInterface.php
│   ├── EstudianteRepository.php
│   ├── ProfesorRepository.php
│   ├── DireccionRepository.php
│   ├── CursoRepository.php
│   └── InscripcionRepository.php
│
└── Providers/
    └── AppServiceProvider.php     # Bindings interface → implementación
```

---

## Modelo de datos

```
estudiantes ──────────── direcciones   (1:1)
     │
     └──── inscripciones ──── cursos   (N:M)
                                 │
                            profesores (N:1)
```

| Tabla | PK | Campos |
|---|---|---|
| `estudiantes` | `estudiante_id` | `nombre` |
| `profesores` | `profesor_id` | `nombre` |
| `direcciones` | `direccion_id` | `estudiante_id`, `ciudad` |
| `cursos` | `curso_id` | `titulo`, `profesor_id` |
| `inscripciones` | `(estudiante_id, curso_id)` | — |

---

## Instalación

### 1. Clonar e instalar dependencias

```bash
git clone <repo-url>
cd api-uni
composer install
```

### 2. Configurar entorno

```bash
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
```

Editar `.env` con los datos de la base de datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=api_uni
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Base de datos

```bash
php artisan migrate
php artisan db:seed
```

Los seeders cargan datos de prueba:
- 8 estudiantes
- 4 profesores
- 6 cursos
- 8 direcciones
- 14 inscripciones

### 4. Servidor de desarrollo

```bash
php artisan serve
```

La API queda disponible en `http://127.0.0.1:8000/api`.

---

## Autenticación

La API usa **JWT Bearer Token**. Todas las rutas excepto `/auth/register` y `/auth/login` requieren el header:

```
Authorization: Bearer <token>
```

### Registro

```http
POST /api/auth/register
Content-Type: application/json

{
    "name": "Nombre Apellido",
    "email": "correo@ejemplo.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Respuesta `201`:**
```json
{
    "user": { "id": 1, "name": "Nombre Apellido", "email": "correo@ejemplo.com" },
    "token": "eyJ0eXAiOiJKV1QiLCJhbGci..."
}
```

### Login

```http
POST /api/auth/login
Content-Type: application/json

{
    "email": "correo@ejemplo.com",
    "password": "password123"
}
```

**Respuesta `200`:**
```json
{
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGci...",
    "token_type": "bearer",
    "expires_in": 3600
}
```

### Otros endpoints de auth

| Método | Ruta | Descripción |
|---|---|---|
| `GET` | `/api/auth/me` | Usuario autenticado |
| `POST` | `/api/auth/logout` | Invalidar token |
| `POST` | `/api/auth/refresh` | Renovar token |

---

## Endpoints

> Todos los endpoints requieren `Authorization: Bearer <token>`

### Estudiantes

| Método | Ruta | Descripción |
|---|---|---|
| `GET` | `/api/estudiantes` | Listar todos |
| `POST` | `/api/estudiantes` | Crear |
| `GET` | `/api/estudiantes/{id}` | Ver con dirección y cursos |
| `PUT` | `/api/estudiantes/{id}` | Actualizar |
| `DELETE` | `/api/estudiantes/{id}` | Eliminar |
| `GET` | `/api/estudiantes/{id}/cursos` | Cursos del estudiante |

**Body para crear/actualizar:**
```json
{ "nombre": "Ana García" }
```

### Profesores

| Método | Ruta | Descripción |
|---|---|---|
| `GET` | `/api/profesores` | Listar todos |
| `POST` | `/api/profesores` | Crear |
| `GET` | `/api/profesores/{id}` | Ver con cursos |
| `PUT` | `/api/profesores/{id}` | Actualizar |
| `DELETE` | `/api/profesores/{id}` | Eliminar |

**Body para crear/actualizar:**
```json
{ "nombre": "Dr. Roberto Vega" }
```

### Direcciones

| Método | Ruta | Descripción |
|---|---|---|
| `GET` | `/api/direcciones` | Listar todas |
| `POST` | `/api/direcciones` | Crear |
| `GET` | `/api/direcciones/{id}` | Ver |
| `PUT` | `/api/direcciones/{id}` | Actualizar |
| `DELETE` | `/api/direcciones/{id}` | Eliminar |

**Body para crear:**
```json
{ "estudiante_id": 1, "ciudad": "Madrid" }
```

### Cursos

| Método | Ruta | Descripción |
|---|---|---|
| `GET` | `/api/cursos` | Listar con profesor |
| `POST` | `/api/cursos` | Crear |
| `GET` | `/api/cursos/{id}` | Ver con profesor y estudiantes |
| `PUT` | `/api/cursos/{id}` | Actualizar |
| `DELETE` | `/api/cursos/{id}` | Eliminar |
| `GET` | `/api/cursos/{id}/estudiantes` | Estudiantes del curso |

**Body para crear/actualizar:**
```json
{ "titulo": "Programación Web", "profesor_id": 3 }
```

### Inscripciones

| Método | Ruta | Descripción |
|---|---|---|
| `GET` | `/api/inscripciones` | Listar todas |
| `POST` | `/api/inscripciones` | Inscribir estudiante |
| `GET` | `/api/inscripciones/{estudiante_id}/{curso_id}` | Ver inscripción |
| `DELETE` | `/api/inscripciones/{estudiante_id}/{curso_id}` | Eliminar inscripción |

**Body para crear:**
```json
{ "estudiante_id": 1, "curso_id": 3 }
```

---

## Respuestas de error

La API siempre responde en JSON gracias al middleware `ForceJsonResponse`.

| Código | Situación |
|---|---|
| `401` | No autenticado o token inválido/expirado |
| `404` | Recurso no encontrado |
| `409` | Conflicto (ej: inscripción duplicada) |
| `422` | Error de validación |

**Ejemplo `401`:**
```json
{ "message": "No autenticado. Por favor inicia sesión." }
```

**Ejemplo `422`:**
```json
{
    "message": "The nombre field is required.",
    "errors": {
        "nombre": ["The nombre field is required."]
    }
}
```

---

## Pruebas de seguridad JWT

El archivo `test_jwt.py` prueba el flujo completo de autenticación. Requiere Python 3 y la librería `requests`:

```bash
pip install requests
python3 test_jwt.py
```

Cubre 10 escenarios:

1. Registro de usuario
2. Login con credenciales correctas
3. Login con credenciales incorrectas (`401`)
4. Acceso sin token (`401`)
5. Acceso con token válido (`200`)
6. Acceso con token manipulado (`401`)
7. Obtener usuario autenticado (`/auth/me`)
8. Refresh del token
9. Logout
10. Uso del token tras logout (`401`)

---

## Arquitectura

### Patrón Repository

Los controllers nunca acceden directamente a los modelos. El flujo es:

```
Request → FormRequest (validación)
        → Controller
        → DTO (fromRequest)
        → RepositoryInterface (contrato)
        → Repository (implementación con Eloquent)
        → JsonResponse
```

Los bindings `Interface → Implementación` se registran en `AppServiceProvider`, lo que permite cambiar la capa de persistencia sin tocar los controllers.

### DTOs

Clases `readonly` de PHP 8.3 que encapsulan los datos de entrada validados. Cada uno expone un método estático `fromRequest(Request $request)`.

---

## Licencia

MIT
