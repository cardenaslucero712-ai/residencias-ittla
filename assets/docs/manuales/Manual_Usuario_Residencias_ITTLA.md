# Manual de Usuario

## Portal de Residencias Profesionales — ITTLA

Instituto Tecnológico de Tlalnepantla · TecNM

---

## 1. Introducción

El **Portal de Residencias Profesionales del ITTLA** es un sistema web que da soporte al proceso de Residencias Profesionales: permite a los alumnos registrar su anteproyecto y consultar su avance, a los docentes dar seguimiento a los proyectos y a personal administrativo gestionar la información y generar reportes.

Este manual está dirigido a todos los usuarios del portal (alumnos, docentes y personal administrativo). Describe, paso a paso, cómo registrarse, iniciar sesión y utilizar cada módulo según el tipo de usuario.

## 2. Requisitos

- Computadora o dispositivo con navegador web actualizado (Chrome, Edge, Firefox o Safari).
- Conexión a Internet o a la red institucional.
- Correo institucional vigente.
- Tener la sesión del servicio web (XAMPP) en ejecución.

## 3. Acceso al portal

El portal se abre desde el navegador con la dirección:

```
http://localhost/residencias_ittla/index.php
```

> Nota: la dirección puede variar si el portal se publica en un servidor institucional. En ese caso, use la URL proporcionada por el Departamento de Gestión Tecnológica y Vinculación.

### 3.1 Página de inicio

Al entrar se muestra la página institucional con el menú superior:

| Opción | Descripción |
| --- | --- |
| Inicio | Regresa a la parte superior de la página. |
| Proceso | Muestra requisitos, formatos descargables y el proceso general. |
| Planteles | Ubicación de los campus Central y Oriente. |
| Contacto | Datos de contacto y redes sociales. |
| Iniciar Sesión | Abre el formulario de inicio de sesión. |

En la sección **Proceso** se encuentran los requisitos para iniciar residencias:

- Servicio Social liberado.
- Actividades complementarias aprobadas.
- 80% de créditos cursados.
- Sin cursos especiales pendientes.
- 500 horas totales (de 4 a 6 meses).

### 3.2 Asistente virtual (chatbot)

En la esquina inferior derecha aparece el botón del asistente. Al hacer clic se abre un chat que responde preguntas frecuentes. Puede escribir palabras clave como:

- `registro`
- `requisitos`
- `carta`
- `trámites`
- `horas`
- `servicio social`
- `créditos`
- `especiales`

El asistente responde a partir de estas palabras clave. Si no reconoce la pregunta, mostrará un mensaje con sugerencias.

## 4. Registro de nuevos usuarios

Si aún no tiene cuenta:

1. Abra el inicio de sesión (menú **Iniciar Sesión**).
2. Pulse el enlace **"¿No tienes cuenta? Regístrate aquí"**.
3. Se mostrará el formulario **Crear cuenta**.

### 4.1 Campos generales

| Campo | Descripción | Obligatorio |
| --- | --- | --- |
| Nombre completo | Nombre de la persona. | Sí |
| Correo Institucional | Correo con formato válido y no registrado previamente. | Sí |
| Contraseña | Mínimo 6 caracteres. | Sí |
| Confirmar contraseña | Debe coincidir con la contraseña. | Sí |
| Tipo de usuario | Alumno, Docente o Administrativo. | Sí |

### 4.2 Campos según el tipo de usuario

El formulario muestra campos adicionales de forma automática al seleccionar el tipo de usuario:

**Si elige Alumno:**

| Campo | Descripción |
| --- | --- |
| Matrícula | Número de matrícula (no repetido). |
| Semestre | Número de 1 a 12. |
| Carrera | Nombre de la carrera. |
| Turno | Matutino o Vespertino. |

**Si elige Docente:**

| Campo | Descripción |
| --- | --- |
| Número de empleado | Clave del docente (no repetida). |
| Área | Área o academia a la que pertenece. |

**Si elige Administrativo:** no requiere campos adicionales.

4. Complete la información y pulse **Registrarme**.
5. Si todo es correcto, verá el mensaje *"Tu cuenta fue creada correctamente"* y podrá iniciar sesión.

Si existe un error, el portal lo indicará con un mensaje, por ejemplo:

| Mensaje | Causa |
| --- | --- |
| Revisa los datos… | Faltan campos o la contraseña es corta. |
| Las contraseñas no coinciden. | La confirmación no es igual a la contraseña. |
| Ese correo ya está registrado. | El correo ya existe. |
| La matrícula o el número de empleado ya están registrados. | Valor duplicado. |

## 5. Inicio y cierre de sesión

### 5.1 Iniciar sesión

1. En el menú superior, pulse **Iniciar Sesión**.
2. Escriba su **Correo Institucional** y **Contraseña**.
3. Pulse **Ingresar**.
4. Si los datos son correctos, entrará al panel (Dashboard). Si no, verá el mensaje *"Usuario o contraseña incorrectos"*.

### 5.2 Cerrar sesión

En la barra superior del panel, pulse **Cerrar Sesión** (icono de salida). El portal lo regresará a la página de inicio.

## 6. Guía por tipo de usuario

Al iniciar sesión, el menú lateral se adapta a su rol.

### 6.1 Alumno

El alumno cuenta con las opciones: **Inicio**, **Control de Proyecto** y **Mi Seguimiento**.

#### 6.1.1 Panel de inicio (Dashboard)

Muestra un mensaje de bienvenida, el estado del trámite y notificaciones generales (por ejemplo, el recordatorio de subir el reporte mensual).

#### 6.1.2 Control de Proyecto (registrar anteproyecto)

1. En el menú lateral, pulse **Control de Proyecto**.
2. Complete el formulario **Registro de Anteproyecto**:

| Campo | Descripción |
| --- | --- |
| Título del Proyecto | Nombre del proyecto de residencias. |
| Empresa o Institución | Nombre de la empresa u organismo. |
| Área de la Empresa | Departamento o área donde se desarrollará. |
| Breve Descripción | Texto con los objetivos principales del proyecto. |

3. Pulse **Registrar Proyecto**.
4. Aparecerá el mensaje *"Proyecto registrado exitosamente"*.

El proyecto queda registrado con estatus **Pendiente**.

#### 6.1.3 Mi Seguimiento

- Muestra el **estatus del proyecto** (Pendiente, En proceso, Finalizado).
- Presenta una **barra de avance** y una **línea de tiempo** con las fases y comentarios registrados.
- Si aún no ha registrado proyecto, se indica que debe ir al módulo **Control de Proyecto**.

### 6.2 Docente

El docente cuenta con: **Inicio** y **Gestión de Proyectos**.

#### 6.2.1 Gestión de Proyectos

Muestra una tabla con todos los proyectos registrados por los alumnos:

| Columna | Descripción |
| --- | --- |
| Alumno | Nombre del alumno que registró el proyecto. |
| Proyecto | Título del proyecto. |
| Empresa | Empresa u organismo. |
| Estatus | Pendiente, En proceso o Finalizado. |
| Fecha | Fecha de registro. |
| Acciones | Botones para ver y validar el proyecto. |

### 6.3 Administrativo

El personal administrativo cuenta con: **Inicio**, **Gestión de Proyectos** y **Generación de Datos**.

#### 6.3.1 Gestión de Proyectos

Igual que en el rol Docente: consulta de todos los proyectos registrados.

#### 6.3.2 Generación de Datos (reportes)

1. En el menú lateral, pulse **Generación de Datos**.
2. Pulse **Descargar Reporte CSV**.
3. Se descargará un archivo CSV con la información de todos los proyectos: ID, Alumno, Proyecto, Empresa, Estatus y Fecha de registro.

El archivo se nombra con la fecha, por ejemplo: `reporte_residencias_2026-12-03.csv`, y puede abrirse en Excel.

## 7. Preguntas frecuentes

**¿Cuáles son los requisitos para iniciar residencias?**
Servicio Social liberado, actividades complementarias aprobadas, 80% de créditos y sin cursos especiales pendientes.

**¿Cuánto tiempo duran las residencias?**
Deben cubrirse 500 horas en un periodo de 4 a 6 meses.

**¿Cómo registro mi anteproyecto?**
Desde el módulo **Control de Proyecto**, una vez que inicie sesión como alumno.

**¿Cómo solicito la carta provisional?**
En el Departamento de Gestión Tecnológica y Vinculación.

**Olvidé mi contraseña, ¿qué hago?**
Actualmente el portal no incluye recuperación automática. Contacte al personal administrativo para restablecer su acceso.

## 8. Solución de problemas

| Situación | Posible solución |
| --- | --- |
| No puedo iniciar sesión | Verifique el correo y la contraseña. Confirme que su cuenta esté registrada. |
| El registro indica correo duplicado | Use otro correo o recupere su cuenta existente. |
| No veo las opciones del menú | Asegúrese de haber iniciado sesión; el menú depende de su rol. |
| Error de conexión al guardar | Verifique que el servicio de base de datos esté en ejecución. |
| El chatbot no responde | Use palabras clave sugeridas o consulte el contacto institucional. |

## 9. Contacto

**Gestión Tecnológica y Vinculación** — Instituto Tecnológico de Tlalnepantla
Teléfono: 55 53 90 02 09 Ext. 226
Correo: martha.es@tlalnepantla.tecnm.mx

## 10. Credenciales de prueba

| Tipo de usuario | Correo | Contraseña |
| --- | --- | --- |
| Administrativo | admin@tlalnepantla.tecnm.mx | admin123 |
| Alumno | juan.perez@tlalnepantla.tecnm.mx | password |
| Docente | garcia@tlalnepantla.tecnm.mx | password |

> Estas credenciales son de ejemplo para pruebas internas. Se recomienda cambiarlas en un entorno real.
