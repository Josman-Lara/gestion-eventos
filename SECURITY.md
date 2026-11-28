# Política de seguridad

## Estado del proyecto

Gestión de Eventos está en desarrollo y no se considera listo para producción. La documentación describe controles presentes y riesgos que aún requieren trabajo.

## Controles incorporados en el código

- Consultas PDO preparadas en los modelos revisados.
- Hash y verificación de contraseñas con las funciones de PHP.
- Tokens CSRF en formularios existentes que realizan cambios.
- Verificación de roles en operaciones de gestión.
- Regeneración del ID de sesión al autenticar.
- Cookies de sesión HttpOnly y SameSite=Lax; Secure cuando la solicitud usa HTTPS.
- Cierre de sesión y eliminación de eventos mediante POST con CSRF.

## Riesgos y trabajo pendiente

- Los intentos fallidos siguen limitados por sesión, no mediante un contador centralizado resistente a múltiples sesiones.
- La política de contraseñas, recuperación y autenticación multifactor necesita fortalecerse para producción.
- Deben revisarse todos los puntos de entrada, reglas de negocio y despliegue antes de exponer datos reales.
- No hay todavía pruebas automatizadas de seguridad o integración.
- Deben configurarse HTTPS, logs protegidos, copias de seguridad y privilegios mínimos de base de datos en el servidor.

## Configuración local y credenciales

No guardes secretos en el repositorio. Copia config/database.local.example.php como config/database.local.php; este último está excluido por .gitignore.

Las antiguas cuentas de demostración podían haber sido creadas por versiones previas del proyecto. Esta versión deja de insertarlas automáticamente, pero no elimina registros existentes. Revisa tu base local y cambia o elimina esas cuentas antes de usar datos reales.

## Reportar una vulnerabilidad

No publiques credenciales ni detalles explotables en issues públicos. Contacta al propietario del repositorio de forma privada para coordinar la revisión.
