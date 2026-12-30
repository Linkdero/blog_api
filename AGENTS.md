# blog_api — guía para agentes

Lee y sigue `ESTANDARES_BACKEND.md` antes de modificar el proyecto.

- Backend 100% Laravel: solo API, sin frontend ni dependencias Node.
- Respuestas globales `{status, message, data}`; no construir el sobre en cada endpoint.
- Tablas `tbl_*` y columnas `{tabla}_{campo}`; cada entidad nueva incluye migración, modelo, controlador, servicio, ruta, request, factory, semilla y pruebas.
- Código de cada entidad en su carpeta propia; funciones con prefijo `get`/`set`; sin DTO; aplicar SOLID y ACID.
- La base SQLite es compartida con `admin_api` (`../shared/database/blog.sqlite`). No ejecutar `migrate:fresh` sin coordinar ambos servicios.
- `admin_api` es dueño de identidad/roles; `blog_api` es dueño del contenido del blog.
- Los servicios se consultan por HTTP con tokens de servicio por habilidad; los usuarios del blog son solo lectura.
- Formatear con `vendor/bin/pint` y ejecutar `php artisan test --compact` antes de terminar.
