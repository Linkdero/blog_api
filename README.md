# blog_api

API Laravel 13 del blog personal. Sigue los estándares de `ESTANDARES_BACKEND.md`.

- Respuestas globales `{status, message, data}`.
- Tablas y columnas con prefijo `tbl_` / `{entidad}_`.
- Sanctum para tokens de usuario y tokens de servicio entre APIs.
- Base de datos MySQL compartida con `admin_api`: `erp_admin` (`DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`).

## Desarrollo

```bash
php artisan serve --host=127.0.0.1 --port=8001
```

El frontend `blog_front` corre en `http://localhost:3001` y consume el backend mediante su proxy `/backend/*`.

## Seguridad entre servicios

- **Usuarios del blog:** solo lectura de contenido publicado.
- **Usuarios del admin:** CRUD completo según su rol (`admin`, `editor`, `lector`).
- **Tokens de servicio:** cada API emite/valida tokens con habilidades específicas; nunca se comparten tokens de usuario entre servicios.
- El detalle de implementación se define en las normas N18–N20 y se construye en la siguiente iteración.
