# Mercanex

Mercanex es una plataforma web tipo marketplace (modelo SaaS Freemium) para comprar y vender bienes y licencias
digitales de forma segura: claves de videojuegos, contenido descargable, tarjetas de regalo, códigos de recarga,
suscripciones oficiales y licencias de software autorizadas.

Opera con carrito multi-vendedor, checkout unificado y pagos divididos mediante **ePayco Pagos Divididos (Split 1:N)**
bajo esquema de no custodia de fondos y entrega automática del inventario digital tras la confirmación del pago.

## Integrantes

- Camilo Andrés Tamayo Durán (`@copito111`) — Requisitos y coordinación Scrum
- Carlos Stiven Gutiérrez Ramírez (`@TheCarlosS5`) — UI/UX y Frontend
- Kevin Fernando Martínez Pérez (`@Fernando1658`) — Calidad y Seguridad
- Samuel Santiago Ramírez Fierro (`@Santiagopro23YT`) — Backend y Base de Datos
- Santiago Ortiz Claros (`@Ortiz-png`) — UML y DevOps

## Tecnologías

- **Frontend:** HTML5, CSS3, JavaScript y Tailwind CSS
- **Backend:** PHP 8.2+ y Laravel 11
- **Base de datos:** PostgreSQL 16
- **Pagos:** ePayco Pagos Divididos (Split 1:N) en modo pruebas/sandbox para desarrollo académico

## Requisitos del entorno

- Git
- PHP 8.2 o superior con extensiones `pdo_pgsql`, `pgsql`, `mbstring`, `openssl` y `json`
- Servidor web Apache o Nginx (por ejemplo, mediante Laragon en desarrollo local)
- PostgreSQL 16 o superior (`psql` disponible en consola)
- Navegador web moderno (Chrome, Firefox, Edge o Safari)

## Estructura del proyecto

```text
proyecto-mercanex/
├── .github/workflows/       # Integración continua (GitHub Actions)
├── php/                     # Lógica y vistas PHP organizadas por módulo
│   ├── catalogo/            # Publicaciones y catálogo digital
│   └── usuarios/            # Validación y gestión de usuarios
├── referencias/             # Documentación técnica, manuales y scripts SQL
│   ├── base-de-datos.md
│   ├── database-schema.sql
│   ├── manual-usuario.md
│   └── requerimientos-funcionales.md
├── tests/                   # Pruebas técnicas y de validación
├── .editorconfig            # Reglas de formato del editor
├── ESTANDAR.md              # Estándar de codificación y Git del equipo
└── README.md                # Documentación principal
```

## Instalación y configuración local

1. Clonar el repositorio y ubicarse en la rama `develop`:

```bash
git clone https://github.com/TheCarlosS5/proyecto-mercanex.git
cd proyecto-mercanex
git switch develop
```

2. Crear la base de datos en PostgreSQL y cargar el esquema SQL inicial:

```bash
createdb -U postgres mercanex
psql -U postgres -d mercanex -f referencias/database-schema.sql
```

3. Configurar las variables de entorno locales sin subir credenciales al repositorio:

- Crear un archivo `.env` local (excluido del control de versiones) con los parámetros de conexión a PostgreSQL,
  servicio de correo y llaves de prueba de ePayco Sandbox.
- Nunca incluir contraseñas, tokens ni claves reales en commits o Pull Requests.

4. Ejecutar las pruebas unitarias disponibles desde la raíz del proyecto:

```bash
php tests/register-user-test.php
```

## Convenciones de trabajo

- **Ramas principales:** `main` (estable), `develop` (integración) y `qa` (validación previa a `main`).
- **Commits:** formato `tipo: descripción breve` en español, máximo 72 caracteres y sin punto final (por ejemplo,
  `docs: completar readme con guia de instalacion`).
- **Pull Requests:** enviar cambios hacia `develop`, enlazar el issue resuelto con `Closes #N` y solicitar revisión
  de al menos un compañero del equipo antes de hacer merge.

## Estándar y documentación del proyecto

- [Estándar de codificación y flujo Git](ESTANDAR.md)
- [Requerimientos funcionales y no funcionales](referencias/requerimientos-funcionales.md)
- [Documentación de base de datos](referencias/base-de-datos.md)
- [Esquema SQL inicial](referencias/database-schema.sql)
- [Manual básico de usuario](referencias/manual-usuario.md)
