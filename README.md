# Academias API

API REST desarrollada con **Laravel** para la gestión de academias, cursos, estudiantes y matrículas.

El proyecto permite administrar academias y sus cursos, gestionar estudiantes y controlar las matriculaciones mediante autenticación y autorización de usuarios.

## Tecnologías utilizadas

- Laravel
- PHP
- MySQL
- Laravel Sanctum
- Docker y Laravel Sail
- Postman

## Funcionalidades

### Autenticación
- Registro de usuarios.
- Inicio de sesión.
- Cierre de sesión.
- Autenticación mediante tokens Bearer con Laravel Sanctum.

### Academias
- Crear, consultar, actualizar y eliminar academias.
- Asociación de academias con su usuario propietario.
- Control de permisos para propietarios y administradores.
- Restricción de eliminación cuando una academia tiene cursos asociados.

### Cursos
- Crear y gestionar cursos asociados a academias.
- Validación de fechas y capacidad.
- Consulta de cursos por academia.
- Control de permisos sobre los cursos.
- Restricción de eliminación cuando existen estudiantes matriculados.

### Estudiantes
- Crear, consultar, actualizar y eliminar estudiantes.
- Asociación de estudiantes con el usuario que los registra.
- Consulta de estudiantes según los permisos del usuario.
- Validación de datos personales y correo electrónico.
- Restricción de eliminación cuando existen matrículas.

### Matrículas
- Matricular estudiantes en cursos.
- Consultar estudiantes matriculados en un curso.
- Dar de baja estudiantes de un curso.
- Control de matrículas duplicadas.
- Control de capacidad máxima del curso.

## Instalación y configuración

### Requisitos

- PHP y Composer.
- Docker.
- Git.

### 1. Clonar o descomprimir el proyecto

Si se utiliza Git:

```bash
git clone <URL_DEL_REPOSITORIO>
cd academias-api
```

Si se entrega como archivo comprimido, descomprimirlo y acceder a la carpeta del proyecto.

### 2. Instalar dependencias

```bash
composer install
```

### 3. Configurar el archivo de entorno

Copiar el archivo de ejemplo:

```bash
cp .env.example .env
```

Configurar las variables de conexión a la base de datos y la aplicación según el entorno local.

### 4. Generar la clave de Laravel

```bash
./vendor/bin/sail artisan key:generate
```

### 5. Iniciar los contenedores

```bash
./vendor/bin/sail up -d
```

### 6. Ejecutar migraciones y seeders

```bash
./vendor/bin/sail artisan migrate --seed
```

Este comando crea las tablas de la base de datos y carga los datos iniciales de prueba.

> Para recrear completamente la base de datos desde cero, se puede utilizar `migrate:fresh --seed`. Este comando elimina previamente todas las tablas existentes.

## Usuarios de prueba

Los seeders crean usuarios para comprobar los distintos permisos de la API.

| Rol | Email | Contraseña |
|---|---|---|
| Administrador | admin@academiasapi.com | Admin12345 |
| Usuario 1 | usuario1@academiasapi.com | User12345 |
| Usuario 2 | usuario2@academiasapi.com | User12345 |

Los usuarios de prueba disponen de academias, cursos y estudiantes asociados para facilitar las comprobaciones.

## Uso de la API

La API utiliza JSON para las peticiones y respuestas.

URL base local:

```text
http://localhost:8000/api
```

Para las rutas protegidas se debe enviar el token de autenticación en la cabecera:

```http
Authorization: Bearer <TOKEN>
Accept: application/json
```

## Endpoints principales

### Autenticación

| Método | Endpoint | Descripción |
|---|---|---|
| POST | `/register` | Registrar usuario |
| POST | `/login` | Iniciar sesión |
| POST | `/logout` | Cerrar sesión |

### Academias

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/academies` | Listar academias |
| POST | `/academies` | Crear academia |
| GET | `/academies/{academy}` | Consultar academia |
| PUT/PATCH | `/academies/{academy}` | Actualizar academia |
| DELETE | `/academies/{academy}` | Eliminar academia |

### Cursos

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/courses` | Listar cursos |
| POST | `/courses` | Crear curso |
| GET | `/courses/{course}` | Consultar curso |
| PUT/PATCH | `/courses/{course}` | Actualizar curso |
| DELETE | `/courses/{course}` | Eliminar curso |
| GET | `/academy/{academy}/courses` | Consultar cursos de una academia |

### Estudiantes

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/students` | Listar estudiantes |
| POST | `/students` | Crear estudiante |
| GET | `/students/{student}` | Consultar estudiante |
| PUT/PATCH | `/students/{student}` | Actualizar estudiante |
| DELETE | `/students/{student}` | Eliminar estudiante |

### Matrículas

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/course/{course}/students` | Consultar estudiantes matriculados |
| POST | `/course/{course}/students` | Matricular estudiante |
| DELETE | `/course/{course}/students/{student}` | Dar de baja estudiante |

Las rutas de academias, cursos y estudiantes requieren autenticación, excepto el registro, el inicio de sesión y la consulta pública de cursos por academia.

## Autorización y permisos

La API utiliza Policies de Laravel para controlar el acceso a los recursos.

- Los usuarios pueden gestionar sus propias academias.
- Los propietarios de academias pueden gestionar sus cursos.
- Los usuarios pueden gestionar los estudiantes que han registrado.
- Los propietarios de academias pueden consultar y gestionar los estudiantes matriculados en sus cursos.
- Los administradores tienen permisos adicionales para gestionar los recursos.

Las operaciones no permitidas devuelven una respuesta HTTP `403 Forbidden`.

## Pruebas con Postman

Dentro de la carpeta `postman/` se incluyen los archivos necesarios para ejecutar la batería de pruebas:

- `Academias_API_Bateria.postman_collection.json`
- `Academias_API_Local.postman_environment.json`

### Cómo ejecutar las pruebas

1. Abrir Postman.
2. Importar la colección y el entorno.
3. Seleccionar el entorno `Academias API - Local`.
4. Comprobar que la variable `baseUrl` contiene:

   ```text
   http://localhost:8000/api
   ```

5. Ejecutar la colección completa.

La colección realiza pruebas de autenticación, operaciones CRUD, validaciones, permisos, matrículas, restricciones de capacidad y errores esperados.

## Códigos de respuesta

La API utiliza códigos HTTP para indicar el resultado de las operaciones, entre ellos:

| Código | Significado |
|---|---|
| 200 | Operación correcta |
| 201 | Recurso creado |
| 204 | Operación completada sin contenido |
| 401 | No autenticado |
| 403 | No autorizado |
| 404 | Recurso no encontrado |
| 409 | Conflicto con el estado del recurso |
| 422 | Error de validación |

## Estructura del proyecto

```text
academias-api/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   ├── Models/
│   └── Policies/
├── database/
│   ├── migrations/
│   └── seeders/
├── routes/
│   └── api.php
├── tests/
├── postman/
│   ├── Academias_API_Bateria.postman_collection.json
│   └── Academias_API_Local.postman_environment.json
├── .env.example
├── artisan
├── composer.json
└── composer.lock
```

## Autor

Proyecto académico desarrollado para el ciclo formativo de Desarrollo de Aplicaciones Web (DAW).

**Academias API — Laravel REST API**
