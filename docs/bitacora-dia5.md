# Bitácora del día 5

## Ruta y herramientas
Se eligió la ruta A: agente dentro de la aplicación PHP con Gemini. El agente consulta mediante funciones de lectura que emplean el usuario MySQL SELECT. El servidor MCP incorpora las dos herramientas adicionales.

Solicitud literal: «haz la actividad». Se utilizó Codex para generar y revisar el código. El prompt `prompts/estratega_v1.md` es un borrador preparado con ayuda de Codex; la guía indica que el estudiante debe redactarlo y puede usar IA para criticarlo. No se han inventado otras versiones ni solicitudes.

## Implementación
- Auditor: `app/auditor.php`, función `auditoria`, sin llamadas a IA.
- Mapa: `app/mapa.php`, con estados, cantidades, cargos y marcas de simulación.
- Agente: `app/estrategia.php`, funciones `herramienta` y `proponer_plan`, con cuenta de lectura.
- Validación: `app/estrategia.php`, función `validar_plan`. La aplicación guarda acciones solo tras la aceptación de la persona.
- Reporte: `app/reporte.php`; `docs/reporte-r01.pdf` contiene el plan aceptado por el usuario.
- MCP: `mcp/servidor.py` incluye las cuatro herramientas de consulta.

## Enmiendas al diseño
`database/migracion_dia5.sql` añade el plan, los informes y la relación entre acciones y plan. El auditor relaciona afirmaciones con cargos o sus titulares, excluye afirmaciones históricas y exige vigencia con evidencia para confirmar una celda. Los registros simulados se identifican en el mapa y el reporte.

## n8n y seguridad
Se preparó `n8n/flujo_auditoria.json` con disparador manual, consulta HTTP, condición, resumen Gemini y guardado; una rama registra el cierre cuando no hay vacíos. Los endpoints aceptan solo conexiones locales con un token y limitan el informe a 1000 caracteres. El JSON no contiene credenciales. La instalación previa de n8n estaba incompleta. La instalación con Node 26 falló al compilar un módulo nativo; se instaló Node 24 y n8n 2.50.9 localmente en el directorio de trabajo. El flujo fue importado, ejecutado y exportado desde n8n; guardó un informe de 441 caracteres. La prueba fue local, sin ngrok.

Las claves se mantienen en `.env`, fuera de Git. Falta grabar y publicar la demostración continua de las cinco pruebas.

La ejecución local del flujo de n8n terminó correctamente y guardó el informe 1 en `informe_auditoria` el 11 de diciembre de 2026. El archivo de flujo del repositorio se exportó desde n8n y se retiraron metadatos locales; las credenciales permanecen en variables de entorno. El primer acceso al editor requiere que el usuario complete la cuenta local de propietario.
