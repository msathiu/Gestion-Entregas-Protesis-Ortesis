# Sistema de Gestión de Prótesis y Órtesis

Aplicación web para registrar pacientes, controlar el inventario de prótesis y órtesis y gestionar su asignación, con control de stock y fechas de vencimiento.
Proyecto educativo de **Bases de Datos**, Ingeniería, ULA.

**Tecnologías:** PHP 8.3 (puro, con PDO) · Apache · PostgreSQL 15 · Docker Compose · Bootstrap 5.

---

## 1. Inicio rápido (para el profesor)

### Requisitos
- [Docker](https://docs.docker.com/get-docker/) y Docker Compose v2.
- Puertos libres: **8080** (web) y **5433** (PostgreSQL).

### Pasos

```bash
# 1. Entrar a la carpeta del proyecto
cd BaseDatos2

# 2. Crear el archivo de entorno (si no existe)
cp .env.example .env        # si no hay .env.example, ver sección 6

# 3. Construir y levantar los contenedores
docker compose up -d --build

# 4. Verificar que ambos estén activos
docker compose ps
```

Los scripts de `database/init/` se ejecutan **automáticamente** la primera vez que se crea el volumen y dejan la base con datos de prueba.

### Acceso
| Qué | Dirección |
|---|---|
| Página de inicio (pública) | http://localhost:8080 |
| Login | http://localhost:8080/login.php |
| Panel (requiere sesión) | http://localhost:8080/dashboard.php |
| PostgreSQL desde el equipo | `localhost:5433` |

---

## 2. Usuarios de la aplicación

Contraseña de **todos** los usuarios de prueba: `Clave123`

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | `admin@protesis.local` | `Clave123` |
| Técnico | `tecnico@protesis.local` | `Clave123` |
| Médico | `medico@protesis.local` | `Clave123` |

### Qué puede hacer cada rol

| Funcionalidad | Administrador | Técnico | Médico |
|---|:---:|:---:|:---:|
| Ver panel y reportes | Sí | Sí | Sí |
| Ver listado de pacientes y su ficha | Sí | Sí | Sí |
| Crear, editar y eliminar pacientes | Sí | Sí | No |
| Crear, editar y eliminar dispositivos | Sí | Sí | No |
| Asignar dispositivos y cambiar el estado de una asignación | Sí | Sí | No |

- **Administrador:** gestiona usuarios y todos los registros del sistema.
- **Técnico:** gestiona dispositivos y asignaciones.
- **Médico:** realiza evaluaciones y consulta pacientes (solo lectura).

Los permisos se validan **en el servidor**, no solo ocultando botones: si el médico escribe la URL de una acción de escritura, es bloqueado.

---

## 3. Roles y usuarios de PostgreSQL

Además de los roles de la aplicación (tabla `roles`), la base de datos tiene **roles propios de PostgreSQL** con permisos a nivel de tabla:

| Usuario de BD | Rol de BD | Permisos |
|---|---|---|
| `usr_admin` | `rol_admin` | Todos los permisos sobre las tablas |
| `usr_tecnico` | `rol_tecnico` | Lectura de pacientes y dispositivos; lectura, inserción y modificación de asignaciones; ejecuta `sp_asignar_dispositivo` |
| `usr_medico` | `rol_medico` | Solo lectura (pacientes, catálogos y vistas) |

Contraseñas de desarrollo: COMPLETAR (`usr_admin` / `usr_tecnico` / `usr_medico`, tomadas de `09_permisos.sql`).

Entrar como cada usuario:

```bash
docker exec -it protesis_postgres psql -U usr_medico -d NOMBRE_BD
```
Reemplazar `NOMBRE_BD` por el valor de tu `.env`.

Prueba rápida: con `usr_medico`, un `INSERT` en `asignaciones` debe fallar con *permission denied*.

---

## 4. Modelo de datos

```text
roles ──< usuarios ──< asignaciones >── dispositivos
                            │
                            └── pacientes >── condiciones
                                     └─────── estilos_vida
```

| Tabla | Descripción |
|---|---|
| `roles` | Administrador, técnico y médico |
| `usuarios` | Cuentas de acceso, con contraseña cifrada (`password_hash`) |
| `condiciones` | Catálogo de condiciones médicas |
| `estilos_vida` | Catálogo: sedentario, moderadamente activo, activo, deportista |
| `pacientes` | Documento (V/E), datos personales, teléfono, condición y estilo de vida |
| `dispositivos` | Prótesis u órtesis, zona corporal, stock y fecha de vencimiento |
| `asignaciones` | Une paciente, dispositivo y técnico, con fecha y estado |

### Temas de la materia y dónde verlos

| Tema | Dónde |
|---|---|
| INNER / LEFT / RIGHT JOIN, LIKE, GROUP BY / HAVING, CTE, subconsultas | `database/queries/consultas.sql` y `src/reportes.php` |
| Orden lógico de ejecución | Comentario en `database/queries/consultas.sql` |
| Índices, función `fn_edad`, vistas | `database/init/07_indices_vistas.sql` |
| Triggers (descuento y reposición de stock), procedimiento | `database/init/08_logica.sql` |
| `START TRANSACTION` / `ROLLBACK` / `COMMIT` | `database/queries/transaccion_demo.sql` y `src/asignar.php` |
| Roles y usuarios de PostgreSQL | `database/init/09_permisos.sql` |

---

## 5. Comandos útiles

```bash
docker compose up -d --build     # iniciar
docker compose stop              # detener sin borrar datos
docker compose ps                # ver estado de los contenedores
docker compose logs -f app       # logs de PHP/Apache (usar "db" para PostgreSQL)

# Reinicio total desde cero (BORRA todos los datos y recarga los scripts)
docker compose down -v && docker compose up -d --build

# Entrar a psql (ajustar usuario y base según .env)
docker exec -it protesis_postgres psql -U USUARIO -d NOMBRE_BD

# Ejecutar un archivo SQL
docker exec -i protesis_postgres psql -U USUARIO -d NOMBRE_BD < database/queries/consultas.sql
```

Dentro de `psql`: `\dt` tablas · `\d tabla` estructura · `\dv` vistas · `\df` funciones · `\du` roles · `\q` salir.

---

## 6. Archivo `.env`

El `.env` no se sube a Git por seguridad. Si no existe, créalo en la raíz del proyecto con este formato:

```env
POSTGRES_DB=COMPLETAR_nombre_de_la_base
POSTGRES_USER=COMPLETAR_usuario
POSTGRES_PASSWORD=COMPLETAR_contraseña
POSTGRES_PORT=5433
```

Usar los nombres de variable exactos que lee tu `docker-compose.yml`.

---

## 7. Estructura del proyecto

```text
BaseDatos2/
├── database/
│   ├── init/        # Esquema, datos, vistas, lógica y permisos (se ejecutan en orden)
│   └── queries/     # Consultas didácticas y demo de transacciones
├── src/             # Aplicación PHP
│   ├── config/      # Conexión PDO
│   ├── includes/    # Cabecera y pie compartidos
│   └── assets/      # CSS, JS e imágenes
├── Dockerfile
├── docker-compose.yml
├── .env             # Variables de entorno (no versionado)
└── .gitignore
```

---

## 8. Solución de problemas

| Problema | Solución |
|---|---|
| Puerto 8080 o 5433 ocupado | Cambiar el puerto en `docker-compose.yml` |
| La app muestra "Error de conexión" | Esperar unos segundos a que PostgreSQL esté sano y revisar `docker compose ps` |
| Los datos o el esquema no se actualizan | Los scripts de `init` solo corren con un volumen nuevo: usar `docker compose down -v && docker compose up -d --build` |
| No entra con los usuarios de prueba | Reiniciar desde cero (ver sección 5) para restaurar los datos originales |
