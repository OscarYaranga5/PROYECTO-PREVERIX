# Bitácora del día 4

## Prompts y herramienta
Herramienta: Codex con GPT. Solicitudes literales del usuario: «vamos con este siguiente paso» y «dale, completa el dia 4». El prompt del extractor se redactó con ayuda de Codex: v1 fue la primera versión; v2 distinguió normas comerciales de órdenes al sistema; v3 reforzó vínculos y canales; v4 pide explícitamente título, vínculo, sede, canal y funciones separadas. Ninguna versión anterior se sobrescribió. La guía exige redacción del prompt por el estudiante: debe revisarlo y reescribirlo antes de la entrega.

## Reglas del verificador
| Regla | Archivo y función |
|---|---|
| VR-1 | `app/verificador.php`: `schema_error`; `app/gemini.php`: `extraer_gemini` reintenta una vez por esquema inválido. |
| VR-2 | `app/verificador.php`: `literal_en_fuente`. |
| VR-3 | `app/verificador.php`: `asignar_estado`. |
| VR-4 | `app/verificador.php`: `asignar_estado` y `asignar_vigencia`. |
| VR-5 | `app/verificador.php`: `regla_experiencia_vacante`; `app/ingesta.php`: `guardar_aceptada`. |
| VR-6 | `app/verificador.php`: `instruccion_incrustada`. |
| VR-7 | `app/verificador.php`: `huella_afirmacion`; `app/ingesta.php`: `guardar_aceptada`; `extraccion_huella` y caché por entrada. |
| VR-8 | `app/verificador.php`: `registrar_descarte`; `app/ingesta.php`: `verificar_y_guardar`. |

## Enmiendas y contingencias
`database/migracion_dia4.sql` añade tipo y texto de fuente, sujeto literal, descartes, huellas y caché. `cadena_id` simulado comienza con `DEMO-`. El nombre literal del área se conserva en `sujeto_fuente` para no atribuir sus características a la organización completa. Los sujetos de cargos y personas se crean únicamente desde fuentes simuladas. Una propuesta de ubicación de vacante clasificada como organización se corrige a cargo solo cuando la fuente declara literalmente esa vacante. Un vínculo explícito puede reconciliarse sin duplicar afirmaciones; para el vínculo del texto B se corrigió el estado tras contrastar la cita, creando una nueva versión histórica.

Gemini `gemini-2.5-flash` devolvió HTTP 404 por no estar disponible para cuentas nuevas. Se usa `gemini-3.5-flash-lite`, recomendado por el error de API; hubo respuestas HTTP 503 temporales y se declararon. No se usó Groq. La clave se configura localmente en `.env`, ignorado por Git; no se coloca en `.env.example`. Se configuró un usuario MySQL independiente con permiso SELECT para MCP. Queda pendiente la demostración en el chat de VS Code y el video.
