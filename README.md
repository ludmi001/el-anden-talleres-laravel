# Centro Cultural El Telón Rojo

**Estudiante:** Ludmila Cellotto Manni

Sistema de inscripciones a talleres de música para el trabajo final de Producción Web. Desde la web podés consultar los talleres, anotarte y administrar los cupos. Podés filtrar la cartelera por categoría y buscar por nombre. La API permite trabajar con los datos de talleres e inscripciones por HTTP.

[Especificación de requisitos](docs/SRS.md) · [Diagrama editable](docs/der.dbml) · [Colección de Postman](docs/api/El-Telon-Rojo.postman_collection.json) · [Capturas](#capturas)

## Instalación

Necesitás PHP 8.4.1 o superior con PDO SQLite y Composer 2. Desde la raíz del proyecto, en PowerShell:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Path database/database.sqlite
php artisan migrate:fresh --seed
php artisan serve
```

En Bash, usá `cp .env.example .env` y `touch database/database.sqlite` para crear los archivos. Abrí [el sitio local](http://127.0.0.1:8000).

Los seeders cargan 5 docentes, 15 talleres y 60 inscripciones. Guitarra inicial (ID 1) queda completo y Canto popular (ID 2) queda sin inscriptos. `migrate:fresh --seed` vuelve a crear todas las tablas y repone los datos de demostración.

Desde **Gestión** podés cargar o reemplazar la foto de un taller al crearlo o editarlo. Se aceptan JPG, PNG o WebP de hasta 2 MB. Los archivos se guardan en el disco local de Laravel.

## Tests

```sh
php artisan test
```

Los seis tests de feature usan SQLite en memoria. Para probar la API, importá [la colección](docs/api/El-Telon-Rojo.postman_collection.json) en Postman y ejecutala completa, en el orden original, sobre una base recién sembrada. Revisá que `baseUrl` coincida con la dirección del servidor. También se puede ejecutar con `newman run docs/api/El-Telon-Rojo.postman_collection.json`.

## Rutas web

| Método | URL | Controlador |
| --- | --- | --- |
| GET | `/` | `PaginaController@inicio` |
| GET | `/contacto` | `PaginaController@contacto` |
| GET | `/talleres` | `PaginaController@talleres` |
| GET | `/talleres/{taller}` | `PaginaController@detalle` |
| GET | `/talleres/{taller}/foto` | `PaginaController@foto` |
| POST | `/talleres/{taller}/inscripciones` | `InscripcionController@store` |
| GET | `/gestion/talleres` | `TallerController@index` |
| GET | `/gestion/talleres/create` | `TallerController@create` |
| POST | `/gestion/talleres` | `TallerController@store` |
| GET | `/gestion/talleres/{taller}/edit` | `TallerController@edit` |
| PUT / PATCH | `/gestion/talleres/{taller}` | `TallerController@update` |
| DELETE | `/gestion/talleres/{taller}` | `TallerController@destroy` |
| GET | `/gestion/talleres/{taller}/inscripciones` | `InscripcionController@index` |
| DELETE | `/gestion/inscripciones/{inscripcion}` | `InscripcionController@destroy` |

## API

Mandá `Accept: application/json` en cada solicitud y `Content-Type: application/json` cuando envíes un cuerpo JSON.

| Método | URL | Respuestas |
| --- | --- | --- |
| GET | `/api/talleres` | 200 |
| GET | `/api/talleres/{taller}` | 200, 404 |
| POST | `/api/talleres` | 201, 422 |
| PUT / PATCH | `/api/talleres/{taller}` | 200, 404, 422 |
| DELETE | `/api/talleres/{taller}` | 204, 404, 409 |
| POST | `/api/talleres/{taller}/inscripciones` | 201, 404, 422 |

### GET /api/talleres/1

La solicitud se envía sin cuerpo. Ejemplo de respuesta 200:

```json
{
  "id": 1,
  "docente_id": 1,
  "nombre": "Guitarra inicial",
  "descripcion": "Aprendé tus primeros acordes y tocá canciones en grupo.",
  "categoria": "Cuerdas",
  "dia_semana": "Viernes",
  "hora_inicio": "18:00",
  "duracion_minutos": 90,
  "cupo": 8,
  "precio": "15000.00",
  "fecha_inicio": "2027-04-16",
  "created_at": "2026-12-04T15:00:00.000000Z",
  "updated_at": "2026-12-04T15:00:00.000000Z",
  "inscripciones_count": 8,
  "docente": {
    "id": 1,
    "nombre": "Valeria Luna",
    "email": "valeria.luna@example.com",
    "especialidad": "Guitarra",
    "created_at": "2026-12-04T15:00:00.000000Z",
    "updated_at": "2026-12-04T15:00:00.000000Z"
  },
  "cupos_disponibles": 0
}
```

### POST /api/talleres

Cuerpo de la solicitud:

```json
{
  "docente_id": 1,
  "nombre": "Guitarra rítmica",
  "descripcion": "Practicá rasgueos y acompañamientos para tocar en grupo.",
  "categoria": "Cuerdas",
  "dia_semana": "Viernes",
  "hora_inicio": "18:00",
  "duracion_minutos": 90,
  "cupo": 12,
  "precio": 15000,
  "fecha_inicio": "2027-04-16"
}
```

Ejemplo de respuesta 201:

```json
{
  "id": 16,
  "docente_id": 1,
  "nombre": "Guitarra rítmica",
  "descripcion": "Practicá rasgueos y acompañamientos para tocar en grupo.",
  "categoria": "Cuerdas",
  "dia_semana": "Viernes",
  "hora_inicio": "18:00",
  "duracion_minutos": 90,
  "cupo": 12,
  "precio": "15000.00",
  "fecha_inicio": "2027-04-16",
  "created_at": "2026-12-04T15:00:00.000000Z",
  "updated_at": "2026-12-04T15:00:00.000000Z",
  "inscripciones_count": 0,
  "docente": {
    "id": 1,
    "nombre": "Valeria Luna",
    "email": "valeria.luna@example.com",
    "especialidad": "Guitarra",
    "created_at": "2026-12-04T15:00:00.000000Z",
    "updated_at": "2026-12-04T15:00:00.000000Z"
  },
  "cupos_disponibles": 12
}
```

### POST /api/talleres/2/inscripciones

Cuerpo de la solicitud:

```json
{
  "nombre_alumno": "Sofía Pérez",
  "email": "sofia.perez@example.com",
  "telefono": "11 5555-0199"
}
```

Ejemplo de respuesta 201:

```json
{
  "id": 61,
  "taller_id": 2,
  "nombre_alumno": "Sofía Pérez",
  "email": "sofia.perez@example.com",
  "telefono": "11 5555-0199",
  "created_at": "2026-12-04T15:00:00.000000Z",
  "updated_at": "2026-12-04T15:00:00.000000Z"
}
```

## Diagrama entidad-relación

![Diagrama entidad-relación](docs/der.png)

## Capturas

### Inicio

Portada de El Telón Rojo con el carrusel y el acceso a la cartelera.

![Inicio](docs/capturas/01-inicio.png)

### Filtro por categoría

Listado con el filtro Cuerdas aplicado.

![Filtro por categoría](docs/capturas/02-talleres-filtro.png)

### Detalle del taller

Datos de Canto popular y formulario de inscripción.

![Detalle del taller](docs/capturas/03-detalle-taller.png)

### Validación de inscripción

Campos con errores después de enviar el formulario.

![Validación de inscripción](docs/capturas/04-inscripcion-validacion.png)

### Taller completo

Mensaje al intentar inscribirse en Guitarra inicial.

![Taller completo](docs/capturas/05-taller-completo.png)

### Gestión de talleres

Listado con la cantidad de inscriptos sobre el cupo.

![Gestión de talleres](docs/capturas/06-gestion-talleres.png)

### Edición del taller

Formulario para cambiar los datos del taller o cargar una foto.

![Edición del taller](docs/capturas/07-edicion-taller.png)

### Baja rechazada

Mensaje al intentar eliminar un taller con inscripciones.

![Baja rechazada](docs/capturas/08-baja-rechazada.png)

### Listado de inscriptos

Personas anotadas ordenadas por fecha de inscripción.

![Listado de inscriptos](docs/capturas/09-listado-inscriptos.png)

### Alta por API

Respuesta 201 del alta con la colección de Postman ejecutada en Newman.

![Alta por API](docs/capturas/10-api-201.png)

### Validación por API

Respuesta 422 con los errores de un alta inválida al ejecutar la colección con Newman.

![Validación por API](docs/capturas/11-api-422.png)

#Desde **Gestión** podés cargar o reemplazar la foto de un taller al crearlo o editarlo. Se aceptan JPG, PNG o WebP de hasta 2 MB. Los archivos se guardan en el disco local de Laravel.

## Tests automatizados

Salida de php artisan test con los seis tests aprobados.

![Tests automatizados](docs/capturas/12-tests.png)
