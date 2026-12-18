# Changelog

Todos los cambios relevantes de este proyecto se documentan en este archivo.

## [1.1.0] - 2026-12-17

### Agregado
- **Próximos partidos en inicio (#9 / PR #14):** Visualización de próximos encuentros en la página principal.
- **Editar y cancelar partidos (#5 / PR #15):** Gestión para modificar datos o cancelar partidos programados.
- **Cambiar contraseña (#13 / PR #16 - H9):** Vista y flujo para que el usuario actualice su contraseña.
- **Equipo con 5 a 12 jugadores (#6 / PR #18):** Validación del tamaño mínimo y máximo de plantilla por equipo.
- **Rol de administrador (#7 / PR #20):** Control de permisos y acciones reservadas para administradores.
- **Historial entre dos equipos (#11 / PR #19):** Consulta de enfrentamientos previos entre dos equipos (`app/views/partidos/historial.php`).
- **Bloqueo tras intentos fallidos de inicio de sesión (#10 / PR #21):** Registro en `intentos_login` (`database/liga.sql`) y bloqueo temporal de 15 minutos tras 3 intentos fallidos.
- **Buscador por nombre (#12 / PR #17):** Búsqueda y limpieza de filtros en los listados de equipos y jugadores.
- **Perfil del jugador con promedios (#8 / PR #23):** Consulta de promedios en `app/models/Estadistica.php`, vista `app/views/jugadores/perfil.php` y enlaces desde jugadores y anotadores.
- **Plantillas de GitHub (#3 / PR #22):** Plantilla de historia de usuario (`.github/ISSUE_TEMPLATE/historia.md`) y de Pull Request (`.github/pull_request_template.md`).
- **Documentación y pruebas manuales (#4):** Registro de cambios en `CHANGELOG.md`, actualización de `README.md` y pruebas manuales de la versión `v1.1.0`.

### Notas de actualización
- En bases de datos locales existentes, ejecutar el bloque `CREATE TABLE intentos_login` incluido en `database/liga.sql`.