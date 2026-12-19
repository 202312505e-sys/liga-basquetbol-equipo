# Liga de Básquetbol

Aplicación web para administrar una liga de básquetbol: equipos, jugadores, partidos, resultados con estadísticas, tabla de posiciones, máximos anotadores, historial entre equipos y perfil del jugador con promedios.

**Práctica Calificada – Universidad Tecnológica de los Andes (UTEA)**

- **Autor base (v1.0.0):** Denis Alexander Meza Huarcaya
- **Equipo de desarrollo (v1.1.0):** Denis Alexander Meza Huarcaya, Israel Faraón Quispitupa Ccama (`ISRAELF91`) y Rodrigo (`Rodrigo-coder1`)
- **Repositorio:** https://github.com/202312505e-sys/liga-basquetbol-equipo
- **Sitio publicado:** https://liga-basquetbol.infinityfreeapp.com

## Tecnologías

- PHP con arquitectura MVC propia, sin framework
- MySQL con PDO
- Apache (XAMPP) para trabajar en local
- Git y GitHub
- InfinityFree para la publicación

## Estructura del proyecto

```text
public/         Punto de entrada (index.php), css e imágenes
app/
  core/         Database y funciones de ayuda
  controllers/  Controladores
  models/       Modelos (consultas con PDO)
  views/        Vistas
config/         database.example.php
database/       liga.sql (local) y liga_hosting.sql (hosting)
doc/            Documentación técnica (practica_liga.md) y diagramas
.github/        Plantillas de issue (historia.md) y pull request (pull_request_template.md)
CHANGELOG.md    Registro de cambios por versión
```

## Funcionalidades agregadas en v1.1.0

- **Próximos partidos en inicio** (`#9` / PR `#14`).
- **Editar y cancelar partidos** (`#5` / PR `#15`).
- **Cambio de contraseña del usuario autenticado** (`#13` / PR `#16`).
- **Validación de equipos con 5 a 12 jugadores** (`#6` / PR `#18`).
- **Rol de administrador y control de permisos** (`#7` / PR `#20`).
- **Historial de enfrentamientos entre dos equipos** (`#11` / PR `#19`).
- **Bloqueo temporal de inicio de sesión** por 15 minutos tras 3 intentos fallidos (`#10` / PR `#21`, tabla `intentos_login`).
- **Buscador por nombre** en equipos y jugadores (`#12` / PR `#17`).
- **Perfil del jugador con promedios** (`#8` / PR `#23`).

## Instalación local

1. Clonar o copiar el proyecto dentro de `htdocs` de XAMPP, en una carpeta llamada `liga-basquetbol-equipo` 
2. Importar `database/liga.sql` desde phpMyAdmin o MySQL Workbench.
3. Copiar `config/database.example.php` como `config/database.php` y completar las credenciales locales.
4. Encender Apache y MySQL y abrir `http://localhost/liga-basquetbol-equipo/public/`.

### Configuración de administrador

Registrar un usuario desde la aplicación y ejecutar en la base de datos:

```sql
UPDATE usuarios SET rol = 'admin' WHERE email = 'tu_correo';
```

### Actualización desde v1.0.0

Si ya tenías una base de datos local creada antes de la `v1.1.0`, ejecuta el bloque `CREATE TABLE intentos_login` incluido en `database/liga.sql` para habilitar el bloqueo por intentos fallidos de inicio de sesión.

## Documentación

- Documentación técnica: `doc/practica_liga.md`
- Diagramas: `doc/diagramas/`
- Historial de cambios: `CHANGELOG.md`

## Estado

Versión `1.1.0` en cierre sobre la rama `develop`.
