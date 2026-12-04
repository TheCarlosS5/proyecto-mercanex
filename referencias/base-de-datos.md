# Documentación de Base de Datos - Mercanex

La persistencia de Mercanex utiliza **PostgreSQL 16**. Las convenciones de nombrado siguen `ESTANDAR.md`: tablas en
plural con `snake_case`, clave primaria `id` y claves foráneas con el formato `<tabla_singular>_id`.

## 1. Esquema actual implementado (Entrega 1)

El script vigente se encuentra en [database-schema.sql](database-schema.sql) e incluye las cinco tablas base para
autenticación, tiendas y catálogo digital:

| Tabla | Propósito | Columnas principales |
| --- | --- | --- |
| `roles` | Catálogo de roles del sistema | `id`, `name` (UNIQUE), `description` |
| `users` | Cuentas registradas y control de acceso | `id`, `role_id` (FK), `full_name`, `email` (UNIQUE), `password_hash`, `is_active`, `created_at`, `updated_at` |
| `stores` | Tienda única asociada a cada vendedor | `id`, `user_id` (FK UNIQUE), `store_name`, `slug` (UNIQUE), `description`, `is_verified`, `created_at` |
| `categories` | Categorización del catálogo digital | `id`, `name` (UNIQUE), `slug` (UNIQUE) |
| `products` | Publicaciones de bienes y licencias | `id`, `store_id` (FK), `category_id` (FK), `title`, `description`, `price` (`>= 0`), `stock` (`>= 0`), `is_published`, `created_at`, `updated_at` |

### Reglas e integridad actuales

- **Unicidad de cuenta y tienda:** `users.email` y `stores.user_id` son únicos (máximo una tienda por usuario según
  restricción del SRS).
- **Integridad de precios y existencias:** `products.price` y `products.stock` incluyen restricciones `CHECK (>= 0)`.
- **Seguridad:** se almacena `password_hash`, nunca contraseñas en texto plano.

## 2. Entidades planificadas (Entrega 2 y evolución del SRS)

Para completar el flujo multi-vendedor descrito en la Especificación de Requisitos V3, el modelo se ampliará con:

- **Inventario digital (`digital_keys`):** claves o códigos cifrados (AES-256) asociados a cada publicación con estado
  (`available`, `reserved`, `delivered`, `invalid`) para evitar entregas duplicadas.
- **Carrito multi-vendedor (`carts`, `cart_items`):** almacenamiento persistente de publicaciones de distintos
  vendedores antes del checkout.
- **Órdenes y pagos (`orders`, `suborders`, `order_items`, `payments`):** orden general por checkout, subórdenes por
  vendedor y registro de transacciones Split 1:N con ePayco sin almacenar datos bancarios sensibles.
- **Confianza y soporte (`reviews`, `claims`, `messages`):** valoraciones por compra verificada, reclamos con
  evidencias y conversaciones comprador-vendedor.

## 3. Carga del esquema en local

```bash
createdb -U postgres mercanex
psql -U postgres -d mercanex -f referencias/database-schema.sql
```
