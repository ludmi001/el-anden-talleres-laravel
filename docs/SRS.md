# Especificación de requisitos · Centro Cultural El Telón Rojo

## 1. Introducción

**Propósito.** Organizar los talleres de música del centro y registrar quién se anota en cada uno.

**Alcance.** El sistema publica la oferta de talleres y permite administrar talleres e inscripciones. También ofrece una API para consultar y actualizar esos datos.

| Término | Significado |
| --- | --- |
| ABM | Alta, baja y modificación. |
| API REST | Interfaz HTTP para consultar y gestionar recursos. |
| Cupo disponible | Cupo máximo del taller menos la cantidad de inscripciones vigentes. |
| SRS | Especificación de requisitos de software. |

## 2. Descripción general

La web Blade y la API comparten la misma base de datos y las mismas reglas. Un docente puede dictar varios talleres y cada taller puede tener varias inscripciones.

| Usuario | Uso |
| --- | --- |
| Visitante | Consulta talleres y se anota. |
| Administración del centro | Gestiona la oferta y el listado de inscriptos. |
| Cliente de la API | Consulta talleres, ejecuta el ABM y genera inscripciones por HTTP. |

**Restricciones.** Laravel 12, PHP 8.4.1 o superior y SQLite en el entorno local. La gestión y la API son públicas. Los docentes se cargan con un seeder.

**Supuestos.** El cupo se aplica a todo el taller y el email identifica a la persona dentro de ese taller. Los datos iniciales son de demostración. La referencia del mapa de Contacto es el Teatro Colón.

## 3. Requisitos funcionales

| Código | Descripción | Entradas | Resultado esperado | Criterio de aceptación |
| --- | --- | --- | --- | --- |
| RF-01 | Consultar el inicio y la ubicación. | Enlace de navegación. | Presentación del centro o datos de contacto. | Desde Inicio se puede abrir Contacto y ver dirección, horarios y teléfono. |
| RF-02 | Listar y filtrar los talleres públicos. | Categoría y nombre, ambos opcionales. | Se muestran los talleres que coinciden con los filtros, con docente, día, hora, precio y cupos. | Elegir Cuerdas aplica el filtro automáticamente. Buscar “guitarra” con esa categoría devuelve los talleres de cuerdas cuyo título contiene esa palabra. |
| RF-03 | Consultar el detalle. | ID del taller. | Se muestran los datos del taller y el formulario de inscripción. | El detalle de Guitarra inicial muestra cero cupos con los datos iniciales. |
| RF-04 | Crear un taller desde gestión. | Nombre, descripción opcional, categoría, docente, día, hora, duración, cupo, precio y fecha de inicio. | El taller se guarda y aparece en gestión con cero inscripciones. | Un alta válida vuelve al listado con confirmación y el taller aparece en la tabla. |
| RF-05 | Listar los talleres en gestión. | Acceso a Gestión. | Se muestra cada taller con su cantidad de inscriptos sobre el cupo. | Con los datos iniciales, Guitarra inicial aparece con 8/8. |
| RF-06 | Editar un taller. | ID y datos actualizados. | Los cambios válidos se guardan. | Intentar bajar a 7 el cupo de un taller con 8 inscriptos muestra un error y conserva el cupo anterior. |
| RF-07 | Eliminar un taller. | ID del taller. | Se elimina el taller vacío o se muestra un error. | Canto popular se puede eliminar con la base recién sembrada. Guitarra inicial devuelve un error y sigue en el listado. |
| RF-08 | Inscribir a una persona. | Taller, nombre, email y teléfono opcional. | Se guarda la inscripción y se actualizan los cupos. | Inscribirse en un taller vacío reduce en uno los cupos. Repetir el email en ese taller muestra un error. |
| RF-09 | Consultar a los inscriptos. | ID del taller. | Se muestran los inscriptos del taller, de la fecha más reciente a la más antigua. | Las filas solo corresponden al taller elegido y sus fechas están en orden descendente. |
| RF-10 | Cancelar una inscripción. | ID de la inscripción. | Se elimina la inscripción y se libera un cupo. | Al cancelar una inscripción de Guitarra inicial, el taller pasa de 8/8 a 7/8. |
| RF-11 | Consultar talleres por API. | GET de listado o detalle con ID. | JSON con docente y cupos disponibles. | El listado responde 200 y el detalle con un ID inexistente responde 404. |
| RF-12 | Administrar talleres por API. | POST, PUT o DELETE con ID y datos según corresponda. | El cambio se aplica o se devuelve un error en JSON. | El alta válida responde 201, un cupo inválido responde 422 y borrar un taller con inscripciones responde 409. |
| RF-13 | Inscribir por API. | POST con ID del taller y datos de la persona. | Se devuelve la inscripción creada o el error. | El alta válida responde 201. Un taller completo o un email repetido en el mismo taller responde 422. |
| RF-14 | Adjuntar o reemplazar la foto de un taller desde Gestión. | Archivo JPG, PNG o WebP de hasta 2 MB, opcional. | Se puede ver la foto antes de guardar y luego se muestra en la cartelera y en el detalle. | Si se edita sin elegir otro archivo, se conserva la foto anterior. Un archivo inválido muestra un error. |

## 4. Reglas de negocio

| Código | Regla | Requisitos |
| --- | --- | --- |
| RN-01 | El taller debe tener al menos un cupo disponible para aceptar una inscripción. | RF-08, RF-13 |
| RN-02 | Un email puede registrarse una sola vez por taller. | RF-08, RF-13 |
| RN-03 | El cupo editado debe ser igual o mayor que la cantidad de inscriptos. | RF-06, RF-12 |
| RN-04 | Solo se puede eliminar un taller si no tiene inscripciones. | RF-07, RF-12 |

## 5. Requisitos no funcionales

| Código | Requisito |
| --- | --- |
| RNF-01 | El servidor valida los datos antes de guardarlos. La web conserva los campos ingresados y muestra los errores. |
| RNF-02 | La API devuelve JSON y usa los códigos 200, 201, 204, 404, 409 y 422 según la operación. El 204 se devuelve sin contenido. |
| RNF-03 | Los listados cargan los docentes y los conteos de forma anticipada para evitar consultas N+1. |
| RNF-04 | El proyecto funciona con Laravel 12, PHP 8.4.1 o superior y SQLite. |
| RNF-05 | Los tests usan SQLite en memoria para aislar los datos del entorno de desarrollo. |

## 6. Interfaz de la API

Los métodos, códigos y ejemplos están en el [README](../README.md#api). La [colección de Postman](api/El-Telon-Rojo.postman_collection.json) cubre las operaciones y las cuatro reglas de negocio.
