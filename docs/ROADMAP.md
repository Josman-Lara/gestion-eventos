# Roadmap técnico

Este plan distingue el estado comprobado de las tareas propuestas. Una tarea solo se marca como terminada después de implementar y verificar el cambio.

## Implementado en el repositorio

- [x] Separar la conexión PDO de la creación de tablas y los datos de demostración.
- [x] Configuración local ignorada por Git.
- [x] Esquema SQL inicial con roles y correo único.
- [x] Cookie de sesión con HttpOnly, SameSite y Secure cuando se usa HTTPS.
- [x] Regeneración del ID de sesión después del login.
- [x] POST y CSRF para logout y eliminación de eventos.
- [x] Validación estricta del formato de fecha de evento.
- [x] Documentación de arquitectura, seguridad y contribución.
- [x] Workflow de sintaxis PHP en GitHub Actions.

## Próximas prioridades

### Seguridad
- [ ] Añadir pruebas específicas de autorización por rol.
- [ ] Revisar expiración, rotación y almacenamiento de sesión.
- [ ] Sustituir el límite de intentos por sesión por una estrategia centralizada.
- [ ] Revisar todos los puntos de entrada, formularios y acciones de escritura.
- [ ] Añadir cabeceras HTTP y configuración HTTPS para producción.

### Calidad
- [ ] Añadir pruebas automatizadas para autenticación, usuarios y operaciones CRUD.
- [ ] Incorporar formato y análisis estático (PHP_CodeSniffer / PHPStan).
- [ ] Añadir fixtures o seeds explícitos para desarrollo y pruebas.
- [ ] Definir migraciones de base de datos versionadas.

### Producto
- [ ] Añadir paginación y filtros combinados al listado.
- [ ] Mejorar accesibilidad y pruebas responsive.
- [ ] Añadir capturas reales de la aplicación.
- [ ] Evaluar una API si el producto requiere clientes independientes.

## Criterio de calidad

El workflow de sintaxis solo comprueba que PHP pueda analizar los archivos. No confirma que la lógica funcione, que la base de datos esté configurada ni que los permisos sean correctos.
