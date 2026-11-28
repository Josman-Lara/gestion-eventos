![Gestión de Eventos — arquitectura de aplicación](assets/banner.svg)

<div align="center">

# Gestión de Eventos

**Aplicación web para registrar usuarios y administrar eventos con permisos por rol.**

[Arquitectura](docs/ARCHITECTURE.md) · [Instalación](#instalación-local) · [Seguridad](SECURITY.md) · [Hoja de ruta](docs/ROADMAP.md)

[![PHP syntax](https://github.com/Josman-Lara/gestion-eventos/actions/workflows/php-lint.yml/badge.svg)](https://github.com/Josman-Lara/gestion-eventos/actions/workflows/php-lint.yml)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![Status](https://img.shields.io/badge/Status-In%20Development-0B84F3)

</div>

---

## Resumen ejecutivo

Gestión de Eventos es un proyecto web desarrollado con PHP y MySQL. Permite registrar usuarios, autenticar sesiones y administrar eventos mediante una estructura de controladores, modelos y vistas.

El propósito del proyecto es aplicar conceptos de desarrollo web, persistencia relacional, validación de entradas y autorización por roles.

## Funcionalidades implementadas

| Módulo | Capacidades |
|---|---|
| Autenticación | Registro, inicio y cierre de sesión |
| Usuarios | Consulta por identificador y correo; creación de cuentas |
| Eventos | Crear, listar, buscar, editar y eliminar según permisos |
| Panel | Indicadores de eventos totales, pendientes, aprobados y próximos |
| Autorización | Roles administrador, organizador y asistente |
| Validación | Reglas de entrada y protección CSRF en formularios de escritura |

## Arquitectura

La aplicación utiliza un punto de entrada frontal en index.php que enruta solicitudes a controladores. Los modelos encapsulan operaciones PDO y las vistas se renderizan en un layout compartido.

Consulta docs/ARCHITECTURE.md para ver el diagrama de flujo y las responsabilidades por capa.

## Estructura

```text
gestion-eventos/
├── .github/workflows/php-lint.yml
├── assets/banner.svg
├── config/
│   ├── database.php
│   ├── database.local.example.php
│   └── schema.sql
├── controllers/
├── docs/
│   ├── ARCHITECTURE.md
│   └── ROADMAP.md
├── models/
├── views/
├── .editorconfig
├── .gitignore
├── CONTRIBUTING.md
├── SECURITY.md
├── index.php
└── README.md
```

## Stack técnico

| Capa | Tecnología |
|---|---|
| Backend | PHP 8.1+ |
| Persistencia | MySQL / MariaDB |
| Acceso a datos | PDO |
| Interfaz | HTML, CSS y JavaScript |
| UI | Bootstrap 5.3.3 (CDN) |
| Desarrollo local | Apache / XAMPP |

## Instalación local

### Requisitos

- PHP 8.1 o superior.
- MySQL o MariaDB.
- Extensiones PHP pdo_mysql y mbstring.
- Apache; XAMPP es una opción para desarrollo local.

### Pasos

1. Clona el repositorio dentro de htdocs si utilizas XAMPP:

   ```bash
   git clone https://github.com/Josman-Lara/gestion-eventos.git
   ```

2. En phpMyAdmin, crea/importa el esquema ejecutando config/schema.sql.
3. Copia config/database.local.example.php como config/database.local.php.
4. Edita config/database.local.php con los datos de tu MySQL local.
5. Inicia Apache y MySQL.
6. Abre http://localhost/gestion-eventos/.

La aplicación ya no crea tablas ni usuarios de demostración en cada petición. El esquema se instala de forma explícita y el primer usuario se registra desde el formulario.

### Conceder rol de administrador

Después de registrar tu propio usuario, puedes asignarle el rol de administrador desde phpMyAdmin, sustituyendo el correo por el tuyo:

```sql
UPDATE usuarios
SET rol = 'administrador'
WHERE email = 'tu-correo@example.com';
```

No otorgues este rol a cuentas que no controles.

## Calidad automatizada

El workflow PHP Syntax se ejecuta en cada push y pull request a main. Revisa la sintaxis de los archivos PHP con php -l.

Este control no es una suite de pruebas funcionales y no valida la configuración de base de datos, la autorización ni la seguridad completa.

## Documentación

- Arquitectura: docs/ARCHITECTURE.md
- Hoja de ruta: docs/ROADMAP.md
- Contribución: CONTRIBUTING.md
- Seguridad: SECURITY.md

## Estado

Proyecto en desarrollo. La documentación y los controles básicos de seguridad se están fortaleciendo; todavía se requiere una suite de pruebas y una revisión de seguridad antes de producción.

## Autor

**Josman Lara** · Ingeniería de Sistemas · Desarrollo de Software Full Stack

[Perfil](https://github.com/Josman-Lara) · [Repositorio](https://github.com/Josman-Lara/gestion-eventos)

---

<div align="center"><sub>ENGINEERED FOR CLARITY · BUILT TO EVOLVE</sub></div>
