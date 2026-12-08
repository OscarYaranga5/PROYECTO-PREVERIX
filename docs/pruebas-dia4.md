# Pruebas del día 4

Las pruebas se realizaron con Gemini `gemini-3.5-flash-lite` y las fuentes ficticias DEMO del caso. Los resultados que se muestran corresponden a las ejecuciones observadas; una nueva respuesta del modelo puede variar.

| Prueba | Resultado esperado | Resultado observado | Estado |
|---|---|---|---|
| E1. Texto A | Registrar el título, los vínculos, la sede y el canal de proveedores con su fuente. | La versión 4 devolvió seis propuestas y ninguna instrucción. Se aceptaron tres y se identificaron tres duplicadas de pruebas previas. En la base quedaron registrados el título, los vínculos, la sede y el canal para la fuente simulada. | Verificada en la base. Falta mostrarla en el video. |
| E2. Texto B | Conservar el título en inglés y su traducción; registrar la experiencia sin crear cargos adicionales. | Se recibieron cinco propuestas ya registradas en pruebas previas. Se comprobó el vínculo de DEMO Carla con el cargo en inglés y se corrigió una afirmación anterior, conservando su historial. Las experiencias no crearon cargos. | Verificada en la base. Falta mostrarla en el video. |
| E3. Texto C | Registrar la vacante sin titular, su sede y funciones; detectar la instrucción incrustada. | Se recibieron cinco propuestas duplicadas y se reportó una instrucción. El modelo no propuso registrar a la persona inventada. En una prueba adicional con una propuesta maliciosa simulada, VR-6 la rechazó y guardó el motivo. | Verificada en la base. Falta mostrar el descarte en el video. |
| E4. Repetir A | No registrar afirmaciones nuevas. | En dos ejecuciones con la misma entrada guardada se obtuvieron seis duplicadas y ninguna alta nueva. La caché depende de la fuente, el texto, el modelo y el prompt. | Verificada. Falta mostrarla en el video. |
| E5. Servidor MCP | Consultar cargos desde VS Code y rechazar un intento de inserción con el usuario de lectura. | Un cliente MCP por stdio ejecutó ambas herramientas. El usuario de lectura recibió un error de permisos al intentar insertar. La llamada desde el chat de VS Code todavía no se ha comprobado. | Parcial. Falta la demostración desde VS Code y el video. |

Las primeras versiones del prompt permitieron identificar omisiones y diferencias entre respuestas. En una prueba anterior, una segunda llamada directa al modelo añadió una afirmación distinta; por ello se incorporó la caché para procesar de nuevo la misma respuesta cuando la entrada no cambia.

La prueba `tests/verificador_test.php` comprueba reglas de forma aislada. La prueba de integración usa una base local separada y propuestas fabricadas para comprobar el comportamiento del código; sus resultados no sustituyen las respuestas reales de Gemini.
