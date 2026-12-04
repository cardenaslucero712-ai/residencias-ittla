# Manual Técnico

## Portal de Residencias Profesionales — ITTLA

Instituto Tecnológico de Tlalnepantla · TecNM

---

## 1. Objetivo y alcance

Este documento describe la arquitectura, la base de datos, los módulos y los procedimientos de instalación y mantenimiento del **Portal de Residencias Profesionales del ITTLA**. Está dirigido al personal de desarrollo y soporte técnico responsable de instalar, operar y dar mantenimiento al sistema.

## 2. Arquitectura del sistema

El portal es una aplicación web monolítica basada en el stack **LAMP** (Linux/Apache/MySQL/PHP), desplegada en entorno **XAMPP** para desarrollo. No utiliza frameworks: el código está escrito en **PHP nativo** con **PDO** para el acceso a datos, HTML5, CSS3 y JavaScript (vanilla) para el cliente.

Capas:

| Capa | Tecnología | Responsabilidad |
| --- | --- | --- |
| Presentación | HTML5, CSS3, JS | Vistas, formularios, chatbot. |
| Lógica de aplicación | PHP 8.x | Autenticación, registro y consultas. |
| Acceso a datos | PDO (prepared statements) | Comunicación con MySQL. |
| Persistencia | MySQL / MariaDB | Almacenamiento de datos. |

Flujo general: el navegador envía peticiones HTTP a los archivos `.php`; éstos validan la sesión, ejecutan consultas con PDO y responden con HTML o redirecciones.

## 3. Tecnologías y requisitos

| Componente | Versión / Requisito |
| --- | --- |
| Servidor web | Apache 2.4 (incluido en XAMPP) |
| Lenguaje | PHP 8.0 o superior (extensiones `pdo_mysql`, `session`, `filter`) |
| Base de datos | MySQL 5.7+ / MariaDB 10.4+ |
| Navegador | Chrome, Edge, Firefox o Safari actualizado |
| Librerías externas | Font Awesome 6 (CDN) |
| Herramientas opcionales | phpMyAdmin, phpMyAdmin incluido en XAMPP |

## 4. Instalación y puesta en marcha

1. **Instalar XAMPP** y arrancar los servicios **Apache** y **MySQL**.
2. **Copiar el proyecto** en la carpeta de documentos web:
   `C:\xampp\htdocs\residencias_ittla`
3. **Crear e importar la base de datos**. El script usa `CREATE DATABASE IF NOT EXISTS`, por lo que una sola ejecución crea la base y las tablas.

   Desde la consola (PowerShell):

   ```
   Get-Content -Raw "C:\xampp\htdocs\residencias_ittla\sql\database.sql" | & "C:\xampp\mysql\bin\mysql.exe" -u root --default-character-set=utf8mb4
   ```

   O bien, desde **phpMyAdmin**: pestaña *Importar* → seleccionar `sql/database.sql` → *Continuar*.

4. **Verificar la configuración** en `php/config.php` (host, usuario, contraseña y nombre de la base).
5. **Abrir el portal** en el navegador:
   `http://localhost/residencias_ittla/index.php`
6. **Iniciar sesión** con las credenciales de prueba (ver sección 14).

> El script `database.sql` es **idempotente**: usa `INSERT IGNORE`, por lo que puede ejecutarse nuevamente sin provocar errores por datos duplicados.

## 5. Estructura de directorios

```
residencias_ittla/
├── index.php                # Página pública de inicio
├── login.php                # Inicio de sesión y registro de usuarios
├── dashboard.php            # Panel principal (según rol)
├── control_proyecto.php     # Registro de anteproyecto (alumno)
├── seguimiento.php          # Estatus del proyecto (alumno)
├── gestion_proyectos.php    # Listado de proyectos (docente/admin)
├── reportes.php             # Exportación CSV (administrativo)
├── css/
│   └── style.css            # Hoja de estilos global
├── js/
│   └── main.js              # Lógica del chatbot
├── php/
│   ├── config.php           # Conexión PDO y constantes
│   ├── auth.php             # Procesa el inicio de sesión
│   ├── registro.php         # Procesa el alta de usuarios
│   └── logout.php           # Cierra la sesión
├── sql/
│   └── database.sql         # Script de creación de la base de datos
└── assets/
    └── docs/                # Logos, PDF y manuales
```

## 6. Base de datos

Nombre de la base: **`residencias_ittla`** (codificación recomendada: `utf8mb4`).

### 6.1 Modelo de datos

Relaciones principales:

- `usuarios` (1) ── (0..1) `alumnos` — un usuario alumno tiene un registro de alumno.
- `usuarios` (1) ── (0..1) `docentes` — un usuario docente tiene un registro de docente.
- `usuarios` (1) ── (0..N) `proyectos` — proyectos registrados por alumno (`id_alumno`).
- `usuarios` (1) ── (0..N) `proyectos` — proyectos asesorados (`id_asesor`, opcional).
- `proyectos` (1) ── (0..N) `seguimiento` — avances asociados al proyecto.

### 6.2 Diccionario de datos

**Tabla `usuarios`**

| Campo | Tipo | Restricción | Descripción |
| --- | --- | --- | --- |
| id | INT | PK, AUTO_INCREMENT | Identificador del usuario. |
| nombre | VARCHAR(100) | NOT NULL | Nombre completo. |
| email | VARCHAR(100) | UNIQUE, NOT NULL | Correo institucional (login). |
| password | VARCHAR(255) | NOT NULL | Contraseña cifrada (bcrypt). |
| rol | ENUM | NOT NULL | `alumno`, `docente`, `administrativo`. |
| fecha_creacion | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Fecha de alta. |

**Tabla `alumnos`**

| Campo | Tipo | Restricción | Descripción |
| --- | --- | --- | --- |
| id_usuario | INT | PK, FK → usuarios(id) | Usuario asociado (ON DELETE CASCADE). |
| matricula | VARCHAR(20) | UNIQUE, NOT NULL | Matrícula del alumno. |
| carrera | VARCHAR(100) | NOT NULL | Carrera. |
| semestre | INT | NOT NULL | Semestre (1–12). |
| turno | ENUM | NOT NULL | `matutino`, `vespertino`. |

**Tabla `docentes`**

| Campo | Tipo | Restricción | Descripción |
| --- | --- | --- | --- |
| id_usuario | INT | PK, FK → usuarios(id) | Usuario asociado (ON DELETE CASCADE). |
| numero_empleado | VARCHAR(20) | UNIQUE, NOT NULL | Clave del docente. |
| area | VARCHAR(100) | NOT NULL | Área o academia. |

**Tabla `proyectos`**

| Campo | Tipo | Restricción | Descripción |
| --- | --- | --- | --- |
| id | INT | PK, AUTO_INCREMENT | Identificador del proyecto. |
| id_alumno | INT | NOT NULL, FK → usuarios(id) | Alumno que registra (ON DELETE CASCADE). |
| id_asesor | INT | FK → usuarios(id) | Asesor (ON DELETE SET NULL). |
| titulo | VARCHAR(200) | NOT NULL | Título del proyecto. |
| empresa | VARCHAR(150) | NOT NULL | Empresa u organismo. |
| area_empresa | VARCHAR(100) | — | Área dentro de la empresa. |
| estatus | ENUM | DEFAULT `pendiente` | `pendiente`, `en_proceso`, `finalizado`, `rechazado`. |
| fecha_registro | DATE | NOT NULL | Fecha de registro. |

**Tabla `seguimiento`**

| Campo | Tipo | Restricción | Descripción |
| --- | --- | --- | --- |
| id | INT | PK, AUTO_INCREMENT | Identificador del avance. |
| id_proyecto | INT | NOT NULL, FK → proyectos(id) | Proyecto asociado (ON DELETE CASCADE). |
| fase | VARCHAR(100) | NOT NULL | Nombre de la fase. |
| progreso | INT | DEFAULT 0 | Porcentaje de avance. |
| comentarios | TEXT | — | Observaciones. |
| fecha_actualizacion | TIMESTAMP | DEFAULT / ON UPDATE | Última actualización. |

**Tabla `faq`**

| Campo | Tipo | Restricción | Descripción |
| --- | --- | --- | --- |
| id | INT | PK, AUTO_INCREMENT | Identificador. |
| pregunta | VARCHAR(255) | NOT NULL | Pregunta frecuente. |
| respuesta | TEXT | NOT NULL | Respuesta. |

## 7. Descripción de los módulos

| Archivo | Rol que lo usa | Función |
| --- | --- | --- |
| `index.php` | Público | Página informativa, descargas y chatbot. |
| `login.php` | Público | Inicio de sesión y alta de usuarios. |
| `dashboard.php` | Todos | Panel con menú lateral según rol. |
| `control_proyecto.php` | Alumno | Registro de anteproyecto. |
| `seguimiento.php` | Alumno | Estatus y línea de tiempo del proyecto. |
| `gestion_proyectos.php` | Docente / Admin | Listado de proyectos registrados. |
| `reportes.php` | Administrativo | Exportación de proyectos a CSV. |

**Control de acceso:** cada página privada inicia con `session_start()` y valida `$_SESSION['user_rol']`; si el rol no corresponde, redirige al `dashboard.php` o al `login.php`.

## 8. Archivos de procesamiento (endpoints)

| Endpoint | Método | Entrada | Salida |
| --- | --- | --- | --- |
| `php/auth.php` | POST | `email`, `password` | Redirige a `dashboard.php` o `login.php?error=1`. |
| `php/registro.php` | POST | datos personales + campos por rol | Redirige a `login.php?reg_ok=1` o `login.php?reg_error=...`. |
| `php/logout.php` | GET | — | Destruye la sesión y redirige a `index.php`. |
| `reportes.php?export=1` | GET | `export=1` | Descarga CSV de proyectos. |

Códigos de resultado del registro (`reg_error`): `datos`, `password`, `email`, `duplicado`, `db`.

## 9. Seguridad

Medidas implementadas:

- **Contraseñas cifradas** con `password_hash()` (bcrypt) y validadas con `password_verify()`; no se almacenan en texto plano.
- **Consultas preparadas (PDO)** con parámetros enlazados, lo que evita inyección SQL.
- **Control de sesión** en todas las páginas privadas.
- **Validación de tipo** de usuario contra una lista permitida (`alumno`, `docente`, `administrativo`).
- **Transacciones** al crear usuarios, para no dejar registros incompletos.

Recomendaciones de mejora (no implementadas actualmente):

- Escapar la salida con `htmlspecialchars()` para prevenir XSS en las vistas.
- Implementar protección **CSRF** en los formularios.
- Mover las credenciales de la base de datos a variables de entorno.
- Restringir el alta del rol **administrativo** a un usuario con privilegios.
- Evitar mostrar detalles de error (`die($e->getMessage())`) en producción.

## 10. Configuración

Archivo `php/config.php`:

| Constante | Valor por defecto | Descripción |
| --- | --- | --- |
| `DB_HOST` | `localhost` | Servidor de base de datos. |
| `DB_USER` | `root` | Usuario. |
| `DB_PASS` | (vacío) | Contraseña. |
| `DB_NAME` | `residencias_ittla` | Nombre de la base. |
| `BASE_URL` | `/residencias_ittla/` | Ruta base (referencia). |

La conexión se realiza con PDO y se configuran los atributos `ERRMODE_EXCEPTION` y `FETCH_ASSOC`.

## 11. Flujos principales

**Autenticación**

1. El usuario envía `email` y `password` a `php/auth.php`.
2. El sistema busca el usuario por correo (`SELECT ... WHERE email = ?`).
3. Verifica la contraseña con `password_verify()`.
4. Si es válida, guarda en sesión `user_id`, `user_nombre` y `user_rol` y redirige al dashboard.

**Alta de usuario**

1. El usuario completa el formulario de registro (campos según rol).
2. `php/registro.php` valida datos y verifica que el correo no exista.
3. Con una transacción: inserta en `usuarios` y, según el rol, en `alumnos` o `docentes`.
4. Confirma (commit) y redirige al login con mensaje de éxito.

**Registro de proyecto (alumno)**

1. El alumno completa `control_proyecto.php`.
2. Se inserta en `proyectos` con `id_alumno = $_SESSION['user_id']` y `fecha_registro = hoy`.
3. El estatus inicial es `pendiente`.

**Exportación (administrativo)**

1. `reportes.php?export=1` genera cabeceras CSV.
2. Recorre los proyectos con `JOIN` a `usuarios` y escribe cada fila con `fputcsv()`.

## 12. Mantenimiento y respaldo

- **Respaldo de la base de datos** (PowerShell):

  ```
  & "C:\xampp\mysql\bin\mysqldump.exe" -u root residencias_ittla > residencias_backup.sql
  ```

- **Restauración**: importar el archivo `.sql` con el mismo procedimiento de la sección 4.
- El script `database.sql` puede reejecutarse de forma segura (semillas con `INSERT IGNORE`).
- Se recomienda versionar el código y programar respaldos periódicos.

## 13. Solución de problemas

| Síntoma | Causa probable | Solución |
| --- | --- | --- |
| "Error de conexión" | MySQL detenido o base inexistente | Iniciar MySQL en XAMPP y verificar/importar la base. |
| "La base de datos no existe" | No se importó `database.sql` | Importar el script (sección 4). |
| Pantalla en blanco | Error PHP no mostrado | Revisar `php_error.log` o activar `display_errors`. |
| Login siempre falla | Contraseña incorrecta o hash inválido | Verificar credenciales; revisar el valor de `password` en `usuarios`. |
| No descarga el CSV | Sesión sin rol administrativo | Iniciar sesión como administrativo. |

## 14. Credenciales de prueba

| Rol | Correo | Contraseña |
| --- | --- | --- |
| Administrativo | admin@tlalnepantla.tecnm.mx | admin123 |
| Alumno | juan.perez@tlalnepantla.tecnm.mx | password |
| Docente | garcia@tlalnepantla.tecnm.mx | password |

> Cambiar estas credenciales antes de poner el portal en producción.

## 15. Observaciones y mejoras sugeridas

- El campo **Breve Descripción** del formulario de anteproyecto no se guarda en la base de datos.
- La barra de avance en `seguimiento.php` muestra un valor fijo (25%).
- Los botones de acción en `gestion_proyectos.php` no tienen lógica asociada aún.
- Las tarjetas "Estatus Actual" y "Notificaciones" del dashboard son informativas.
- La constante `BASE_URL` está definida pero no se utiliza.
- La imagen de fondo `assets/hero-bg.jpg` referenciada en `style.css` no existe (se usa solo el degradado).

Posibles mejoras: recuperación de contraseña, gestión de usuarios desde el panel administrativo, carga de documentos, notificaciones por correo y auditoría de cambios.
