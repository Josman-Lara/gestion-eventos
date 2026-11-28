# Contribuir

## Preparación

1. Clona el repositorio.
2. Sigue la instalación del README.
3. Crea una base de datos local y copia config/database.local.example.php como config/database.local.php.
4. Ajusta la conexión local. No subas el archivo privado.

## Flujo de trabajo

1. Crea una rama con un nombre descriptivo.
2. Realiza cambios pequeños y enfocados.
3. Ejecuta php -l en los archivos PHP modificados.
4. Actualiza la documentación si cambia la instalación, arquitectura o comportamiento.
5. Abre un pull request que explique el motivo, el cambio y cómo se verificó.

## Convención de ramas

- feature/nombre-cambio
- fix/nombre-problema
- docs/nombre-documentacion

## Convención de commits

- feat: funcionalidad
- fix: corrección
- docs: documentación
- refactor: reorganización interna
- test: pruebas
- chore: mantenimiento

## Calidad y seguridad

El workflow actual realiza verificación sintáctica de PHP. Todavía no existe una suite completa de pruebas funcionales. No incluyas contraseñas, tokens, datos personales ni archivos locales de configuración en commits.
