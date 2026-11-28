# Arquitectura del sistema

## Vista general

La aplicación utiliza un punto de entrada frontal en index.php. Este archivo inicia la sesión, carga dependencias y enruta solicitudes hacia controladores. Los modelos consultan MySQL mediante PDO y las vistas se renderizan dentro de un layout compartido.

~~~mermaid
flowchart TD
    Browser[Usuario / Navegador] --> Front[index.php]
    Front --> Session[Sesión y token CSRF]
    Front --> Router[Enrutamiento controller / action]
    Router --> Controller[Controladores]
    Controller --> Model[Modelos]
    Model --> PDO[PDO]
    PDO --> DB[(MySQL)]
    Controller --> Render[renderView]
    Render --> Layout[views/layout.php]
    Layout --> View[Plantillas de vistas]
    View --> Browser
~~~

## Capas y responsabilidades

| Componente | Responsabilidad |
|---|---|
| index.php | Sesión, funciones comunes, token CSRF y enrutamiento |
| config/database.php | Conexión PDO; no crea tablas ni inserta usuarios |
| config/schema.sql | Esquema inicial de usuarios y eventos |
| controllers/ | Validación de solicitudes, permisos y coordinación de casos de uso |
| models/ | Consultas y operaciones de persistencia mediante PDO |
| views/ | Presentación de formularios, listados y paneles |
| views/layout.php | Estructura HTML, estilos compartidos y navegación |

## Flujo de autenticación

1. El navegador solicita el formulario de acceso.
2. AuthController valida el token CSRF y los campos recibidos.
3. User::findByEmail() consulta el usuario mediante una sentencia preparada.
4. PHP verifica el hash con password_verify().
5. Al autenticar, se regenera el identificador de sesión y se guardan el identificador, nombre y rol.
6. El usuario es redirigido al módulo de eventos.

Los intentos fallidos se limitan actualmente mediante datos de sesión. Esto no sustituye una limitación global por IP o cuenta.

## Flujo de gestión de eventos

1. Se exige una sesión autenticada.
2. El controlador identifica el rol de la sesión.
3. Las acciones de escritura requieren POST y un token CSRF válido.
4. Las operaciones de creación, actualización y eliminación comprueban permisos en el servidor.
5. El modelo ejecuta consultas PDO.
6. La vista muestra el resultado.

### Matriz de permisos implementada

| Rol | Consulta | Crear | Editar / eliminar |
|---|---|---|---|
| Administrador | Todos los eventos | Sí | Todos los eventos |
| Organizador | Sus eventos | Sí | Sus eventos |
| Asistente | Eventos disponibles | No | No |

## Modelo de datos

- usuarios: nombre, correo, hash de contraseña, rol y fecha de creación.
- eventos: datos del evento y referencia al usuario creador.

La relación eventos.user_id → usuarios.id utiliza una clave foránea con eliminación en cascada.

~~~mermaid
erDiagram
    USUARIOS ||--o{ EVENTOS : crea
    USUARIOS {
        int id PK
        varchar nombre
        varchar email UK
        varchar password
        varchar rol
        timestamp created_at
    }
    EVENTOS {
        int id PK
        int user_id FK
        varchar nombre
        text descripcion
        date fecha_evento
        varchar lugar
        int capacidad
        varchar estado
        timestamp created_at
    }
~~~

## Decisiones y límites

- La aplicación utiliza una estructura MVC ligera propia, no un framework MVC completo.
- El esquema se instala explícitamente mediante config/schema.sql.
- La configuración local se mantiene fuera del repositorio en config/database.local.php.
- La aplicación no dispone todavía de una suite de pruebas funcionales.
- Para producción siguen pendientes controles adicionales; véase SECURITY.md.
