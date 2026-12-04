# Requerimientos Funcionales y No Funcionales - Mercanex

Resumen técnico basado en la Especificación de Requisitos de Software (`01_SRS_Mercanex_V3`).

## 1. Alcance y modelo de negocio

Mercanex es un marketplace web responsive bajo modelo **SaaS Freemium** orientado a la compraventa de bienes y
licencias digitales autorizadas:

- Claves de videojuegos y contenido descargable (DLC).
- Tarjetas de regalo y códigos de recarga/saldo.
- Códigos oficiales de suscripción y licencias digitales transferibles.

**Fuera de alcance:** productos físicos, envíos por transportadora, cuentas completas o compartidas, credenciales de
acceso, software pirateado o productos no autorizados.

**Modelo de pagos:** carrito multi-vendedor persistente con checkout unificado y dispersión automática mediante
**ePayco Pagos Divididos (Split 1:N)** en moneda COP, sin custodia de fondos ni comisión transaccional propia de
Mercanex (0% de comisión; monetización exclusiva por planes Freemium opcionales).

## 2. Roles del sistema

| Rol | Descripción | Capacidades principales |
| --- | --- | --- |
| Visitante | Usuario sin sesión iniciada | Consultar catálogo, buscar, filtrar y ver reputación pública |
| Comprador | Usuario registrado y verificado | Comprar en carrito multi-vendedor, recibir claves, chatear, valorar y reclamar |
| Vendedor | Comprador con tienda y subcuenta ePayco vinculada | Publicar bienes digitales, cargar inventario, consultar ventas y responder reclamos |
| Administrador | Usuario interno asignado por el equipo | Moderar publicaciones, revisar solicitudes de vendedor, gestionar reclamos y reportes |

## 3. Módulos funcionales (RF-01 a RF-08)

### RF-01. Autenticación y acceso
- `ERF-01.01` a `ERF-01.08`: registro de usuario, verificación obligatoria de correo, inicio y cierre de sesión,
  recuperación de contraseña, gestión de 2FA, cambio de correo y desactivación de cuenta.

### RF-02. Gestión de usuario, vendedor y tienda
- `ERF-02.01` a `ERF-02.08`: edición de perfil personal, solicitud de habilitación como vendedor, creación de tienda
  única por cuenta, vinculación y gestión de subcuenta de ePayco para Split 1:N.

### RF-03. Publicaciones e inventario digital
- `ERF-03.01` a `ERF-03.09`: creación, edición, pausa y revisión de publicaciones; carga segura y consulta de
  inventario de claves digitales; reemplazo de unidades no vendidas y prevención de publicaciones duplicadas.

### RF-04. Búsqueda y navegación
- `ERF-04.01` a `ERF-04.07`: consulta de catálogo, búsqueda por texto, filtros y ordenamiento, detalle de publicación,
  referencia de precio, perfil público del vendedor y gestión de favoritos.

### RF-05. Compra, pago y entrega digital
- `ERF-05.01` a `ERF-05.11`: carrito multi-vendedor con checkout unificado, reserva temporal de inventario, creación de
  orden general y subórdenes por vendedor, confirmación por webhook de ePayco, entrega automática tras pago aprobado,
  manejo de fallos de entrega e historial de compras y ventas.

### RF-06. Chat y notificaciones
- `ERF-06.01` a `ERF-06.09`: mensajería entre comprador y vendedor, conversaciones asociadas a una orden, envío de
  evidencias, reporte de mensajes, notificaciones internas y alertas por correo electrónico.

### RF-07. Valoraciones, reputación y reclamos
- `ERF-07.01` a `ERF-07.10`: calificación de compras verificadas, cálculo de reputación objetiva del vendedor,
  registro y atención de reclamos digitales con evidencias, y suspensión preventiva ante fallos reiterados.

### RF-08. Administración y control
- `ERF-08.01` a `ERF-08.10`: panel administrativo, moderación de publicaciones y usuarios, gestión de reclamos y
  reportes, mantenimiento de categorías/plataformas/regiones y bitácora de acciones administrativas.

## 4. Requisitos no funcionales clave (RNF-01 a RNF-08)

- **Usabilidad (`RNF-01`):** flujos principales en máximo 5 pasos internos, mensajes claros en español y modo
  claro/oscuro.
- **Rendimiento (`RNF-02`):** tiempos de respuesta ágiles en catálogo, búsquedas y mensajería.
- **Seguridad (`RNF-03`):** contraseñas con hash robusto, bloqueo ante intentos fallidos, HTTPS, cifrado de claves
  digitales almacenadas (AES-256) y protección de tokens/credenciales mediante variables de entorno.
- **Confiabilidad (`RNF-04`):** tolerancia a fallos externos e idempotencia ante webhooks o reintentos repetidos.
- **Compatibilidad (`RNF-05`):** diseño web responsive compatible con navegadores modernos en escritorio y móvil.
- **Respaldo y monitoreo (`RNF-07`):** respaldos automáticos diarios de PostgreSQL (retención de 30 días), alertas por
  fallos críticos y registro de errores sin exponer secretos.
- **Mantenibilidad (`RNF-08`):** control de versiones en GitHub, arquitectura modular, migraciones reproducibles y
  documentación técnica mínima actualizada.
