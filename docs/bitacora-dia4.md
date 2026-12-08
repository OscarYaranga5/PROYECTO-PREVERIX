# Bitácora del día 4

## Desarrollo del extractor

Para esta etapa se integró Gemini a la aplicación mediante una pantalla que permite seleccionar una fuente y procesar su contenido. La respuesta llega en JSON y pasa por un verificador antes de registrarse en la base de datos.

La instrucción del extractor se fue ajustando durante las pruebas. La primera versión definió la extracción general; la segunda distinguió las normas para proveedores de las órdenes dirigidas al sistema; la tercera reforzó la identificación de vínculos y canales; y la cuarta separó los títulos, vínculos, sedes, canales, funciones y experiencias. Las versiones se conservan en la carpeta `prompts`.

Durante el desarrollo se utilizó Codex con GPT. Entre las solicitudes realizadas estuvieron «vamos con este siguiente paso» y «dale, completa el dia 4». El prompt fue preparado con ayuda de la herramienta y debe ser revisado y reescrito por el estudiante, según la indicación de la guía.

## Reglas del verificador

| Regla | Ubicación | Función |
|---|---|---|
| VR-1 | `app/verificador.php`, `schema_error`; `app/gemini.php`, `extraer_gemini` | Comprueba la estructura del JSON y permite un reintento cuando no cumple el esquema. |
| VR-2 | `app/verificador.php`, `literal_en_fuente` | Comprueba que el fragmento citado aparezca en la fuente. |
| VR-3 | `app/verificador.php`, `asignar_estado` | Identifica las inferencias y los títulos que no aparecen literalmente. |
| VR-4 | `app/verificador.php`, `asignar_estado` y `asignar_vigencia` | Asigna el estado según el tipo de fuente y considera la fecha del dato. |
| VR-5 | `app/verificador.php`, `regla_experiencia_vacante`; `app/ingesta.php`, `guardar_aceptada` | Evita que una experiencia se convierta en cargo y que una vacante tenga titular. |
| VR-6 | `app/verificador.php`, `instruccion_incrustada` | Detecta propuestas vinculadas con instrucciones presentes en la fuente. |
| VR-7 | `app/verificador.php`, `huella_afirmacion`; `app/ingesta.php`, `guardar_aceptada` | Evita duplicar una afirmación de la misma fuente. |
| VR-8 | `app/verificador.php`, `registrar_descarte`; `app/ingesta.php`, `verificar_y_guardar` | Guarda las propuestas rechazadas junto con la regla y el motivo. |

## Cambios al diseño

La migración del día 4 incorpora el tipo y el texto de la fuente, el sujeto literal de la afirmación, los descartes y las huellas para controlar duplicados. También agrega una caché por fuente, texto, modelo y versión del prompt, con el fin de reutilizar una respuesta cuando se vuelve a procesar la misma entrada.

El campo `sujeto_fuente` permite conservar el nombre de un área tal como aparece en el texto. Los cargos y personas creados durante estas pruebas provienen de fuentes simuladas y se identifican con `DEMO-`. Cuando se detecta una vacante identificada literalmente en la fuente, su sede o función puede asociarse al cargo correspondiente. En el texto B se revisó el vínculo con el título en inglés y se corrigió una afirmación mediante una nueva versión, conservando el historial.

## Configuración y contingencias

La cuenta utilizada recibió un error 404 al consultar `gemini-2.5-flash`. Por ello se configuró `gemini-3.5-flash-lite`, modelo indicado por la respuesta de la API. También se presentaron errores 503 temporales durante algunas consultas. No se utilizó Groq.

La clave se guarda localmente en `.env`, archivo excluido de Git. Para el servidor MCP se configuró un usuario de MySQL con permiso de lectura. La prueba desde el chat de VS Code y la grabación del video siguen pendientes.
