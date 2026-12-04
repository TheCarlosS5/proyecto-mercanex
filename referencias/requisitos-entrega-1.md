# Requisitos y Criterios de Aceptación — Entrega 1

Documento de alcance funcional y criterios de aceptación para el hito **Entrega 1 - Autenticación, Usuarios y Catálogo** de **Mercanex**, complementario a [requerimientos-funcionales.md](requerimientos-funcionales.md).

## 1. Objetivo de la Entrega 1

Establecer la base de identidad, autenticación y exploración de bienes digitales para los roles **Visitante** y **Comprador**, junto con la estructura inicial en PHP, PostgreSQL y pruebas técnicas del proyecto.

## 2. Actores involucrados

| Actor | Descripción | Alcance en Entrega 1 |
| --- | --- | --- |
| Visitante | Usuario sin sesión iniciada | Consultar el catálogo básico, buscar y filtrar publicaciones disponibles. |
| Comprador | Usuario registrado con correo electrónico | Registrarse en la plataforma e iniciar sesión de forma segura. |
| Equipo técnico | Desarrolladores y QA del proyecto | Validar reglas de entrada, esquema SQL inicial y pruebas funcionales básicas. |

## 3. Requisitos funcionales prioritarios

### RF-01 — Registro de usuarios (`ERF-01.01`)
- **Descripción:** El sistema debe permitir el registro inicial de cuentas validando nombre completo, correo electrónico y contraseña antes de persistir datos en la base de datos.
- **Trazabilidad técnica:** [register-user.php](../php/usuarios/register-user.php), [register-user-test.php](../tests/register-user-test.php), tabla `users` en [database-schema.sql](database-schema.sql).
- **Criterios de aceptación:**
  - El nombre completo debe tener al menos 3 caracteres después de eliminar espacios laterales.
  - El correo electrónico debe tener un formato válido y normalizarse en minúsculas.
  - La contraseña debe tener mínimo 8 caracteres y nunca almacenarse en texto plano.
  - Ante entradas inválidas, el sistema retorna mensajes claros en español por cada campo con error.

### RF-01 — Inicio de sesión (`ERF-01.03`)
- **Descripción:** El sistema debe ofrecer una pantalla de inicio de sesión con campos de correo electrónico, contraseña y acción de ingreso para usuarios registrados.
- **Trazabilidad técnica:** [pruebas-inicio-sesion.md](../qa/pruebas-inicio-sesion.md), tabla `users` en [database-schema.sql](database-schema.sql).
- **Criterios de aceptación:**
  - La vista solicita correo electrónico y contraseña como campos obligatorios.
  - Los mensajes de error de autenticación no deben revelar si el fallo corresponde al correo o a la contraseña.
  - Las pruebas funcionales básicas quedan documentadas en la carpeta `qa/`.

### RF-04 — Catálogo y filtrado básico (`ERF-04.01`, `ERF-04.02`, `ERF-04.03`)
- **Descripción:** El sistema debe mostrar el catálogo inicial de productos digitales y permitir su consulta filtrada por texto, categoría, plataforma y precio máximo.
- **Trazabilidad técnica:** [catalogo.php](../php/catalogo/catalogo.php), [catalog-service.php](../php/catalogo/catalog-service.php), [catalog-service-test.php](../tests/catalog-service-test.php), tablas `categories` y `products` en [database-schema.sql](database-schema.sql).
- **Criterios de aceptación:**
  - La vista inicial muestra el título, descripción general y listado de bienes/licencias digitales.
  - El servicio de filtrado excluye automáticamente publicaciones inactivas o con stock igual a cero.
  - Se puede filtrar por término de búsqueda (título o descripción), categoría, plataforma y precio máximo sin mutar la lista original.
  - Si se envía un precio máximo negativo, el servicio lanza `InvalidArgumentException` con mensaje en español.

## 4. Casos de uso resumidos (Entrega 1)

1. **CU-01 Registrar usuario:** El Visitante envía nombre, correo y contraseña -> el sistema valida formato y longitud -> habilita el flujo de creación de cuenta en estado pendiente/activo según esquema.
2. **CU-02 Iniciar sesión:** El Comprador ingresa correo y contraseña -> el sistema valida campos obligatorios -> concede o rechaza acceso con retroalimentación clara.
3. **CU-03 Consultar y filtrar catálogo:** El Visitante accede al catálogo -> aplica filtros opcionales (texto, categoría, plataforma, precio máximo) -> visualiza únicamente productos activos con stock disponible.
