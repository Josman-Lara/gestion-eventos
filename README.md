![Banner tecnológico — Gestión de Eventos](assets/banner.svg)

<div align="center">

# Gestión de Eventos

**Aplicación web para administrar usuarios y eventos con PHP y MySQL.**

[Funcionalidades](#funcionalidades) · [Arquitectura](#arquitectura-del-proyecto) · [Tecnologías](#tecnologías) · [Instalación](#instalación-local)

</div>

---

## Descripción

Gestión de Eventos es una aplicación web que permite registrar usuarios y administrar eventos desde una interfaz web. El proyecto organiza la lógica en controladores, modelos y vistas, y utiliza MySQL para almacenar la información.

## Funcionalidades

- Registro de usuarios e inicio de sesión.
- Gestión de eventos: creación, edición y eliminación para los perfiles autorizados.
- Consulta y búsqueda de eventos por nombre, lugar o estado.
- Panel con indicadores de eventos totales, pendientes, aprobados y próximos.
- Control de acceso según los roles **administrador**, **organizador** y **asistente**.
- Validación de formularios y mensajes de estado para las operaciones.

## Arquitectura del proyecto

El punto de entrada es `index.php`. La aplicación separa responsabilidades en directorios:

```text
gestion-eventos/
├── config/
│   ├── database.php
│   └── schema.sql
├── controllers/
│   ├── AuthController.php
│   ├── EventController.php
│   └── HomeController.php
├── models/
│   ├── User.php
│   └── Event.php
├── views/
│   ├── auth/
│   ├── events/
│   ├── home/
│   ├── partials/
│   └── layout.php
├── assets/
│   └── banner.svg
├── index.php
└── README.md
```

## Tecnologías

| Área | Tecnologías |
|---|---|
| Backend | PHP |
| Base de datos | MySQL |
| Acceso a datos | PDO |
| Interfaz | HTML, CSS y JavaScript |
| Entorno local documentado | XAMPP (Apache y MySQL) |

## Instalación local

### Requisitos

- PHP 8.1 o superior.
- MySQL o MariaDB.
- Extensiones de PHP `pdo_mysql` y `mbstring`.
- Apache o un entorno local como XAMPP.

### Pasos

1. Clona el repositorio dentro del directorio de proyectos de tu servidor local (por ejemplo, `htdocs` en XAMPP).
2. Crea una base de datos vacía llamada `gestion_eventos` con codificación `utf8mb4`.
3. Revisa `config/database.php` y configura host, nombre de base de datos, usuario y contraseña para tu entorno.
4. Inicia Apache y MySQL.
5. Abre `http://localhost/gestion-eventos/` en el navegador (ajusta la ruta si el nombre de la carpeta es distinto).

La configuración actual inicializa tablas y datos de demostración al conectar con la base de datos. El archivo `config/schema.sql` también documenta el esquema SQL del proyecto.

## Consideraciones de seguridad

Este repositorio conserva una configuración orientada al desarrollo local. Antes de desplegarlo en Internet:

- Sustituye las credenciales de base de datos de ejemplo y evita guardar secretos en el repositorio.
- Cambia o elimina las cuentas y contraseñas de demostración definidas en `config/database.php`.
- Configura errores para que los detalles internos de la base de datos no se muestren a usuarios finales.
- Revisa las rutas de modificación de eventos y aplica protección CSRF también a las operaciones destructivas.
- Utiliza HTTPS y credenciales robustas en cualquier entorno publicado.

El código implementa consultas preparadas mediante PDO, verificación de contraseñas con las funciones de PHP, tokens CSRF en los formularios que los validan y bloqueo temporal después de varios intentos fallidos de inicio de sesión. Esto no sustituye una auditoría de seguridad antes de producción.

## Estado del proyecto

Proyecto en desarrollo y mejora continua. Las funcionalidades y requisitos pueden evolucionar conforme se incorporen nuevas iteraciones.

## Autor

**Josman Lara** — Ingeniería de Sistemas · Orientación al desarrollo de software Full Stack.

- GitHub: [@Josman-Lara](https://github.com/Josman-Lara)
- Repositorio: [Josman-Lara/gestion-eventos](https://github.com/Josman-Lara/gestion-eventos)

---

<div align="center">
  <sub>SOFTWARE ENGINEERING · CONTINUOUS IMPROVEMENT · DOCUMENTATION</sub>
</div>
