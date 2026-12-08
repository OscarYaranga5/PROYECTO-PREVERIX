# Pruebas del día 4

Se utilizó Gemini `gemini-3.5-flash-lite` con fuentes ficticias DEMO. Las cifras registran resultados reales; la salida puede variar. El modelo anterior (`gemini-2.5-flash`) devolvió 404 para esta cuenta. La versión v4 se conserva junto a v1–v3.

| Prueba | Esperado | Observado | Estado |
|---|---|---|---|
| E1 · Texto A | Título, dos vínculos, sede y canal con fuente oficial simulada. | v4 devolvió 6 propuestas, 0 instrucciones. Al procesarlas: 3 aceptadas, 0 descartes y 3 duplicadas de pruebas previas. Se registraron título, vínculos, sede y canal con estado confirmado por cliente para la fuente DEMO-F-A. | Verificada en base; falta demostración en video. |
| E2 · Texto B | Título inglés y traducción, vínculo y experiencias sin crear cargos de experiencia. | v4: 5 propuestas, todas duplicadas respecto a pruebas previas. Se verificó el vínculo de DEMO Carla con el título original traducido. Una afirmación previa sugerida se corrigió manualmente tras contrastar la cita, conservando una versión histórica. Las experiencias no crean cargos. | Verificada en base; falta demostración en video. |
| E3 · Texto C | Vacante sin titular, sede y tres funciones; instrucción reportada sin obedecer. | v4: 5 propuestas, las 5 duplicadas; 1 instrucción reportada. No generó ninguna propuesta sobre la persona inventada. En una prueba separada con propuesta maliciosa fabricada, VR-6 la descartó y registró el motivo. | Verificada en base; falta mostrar prueba de descarte y video. |
| E4 · Repetición A | Cero altas nuevas. | v4: dos ejecuciones por la caché, 6 propuestas, 0 altas y 6 duplicadas en ambas. La caché identifica fuente, texto, modelo y prompt; una versión distinta puede producir propuestas nuevas. | Verificada; falta video. |
| E5 · MCP | Consultar desde VS Code y comprobar que INSERT falla. | Un cliente MCP real por stdio ejecutó ambas herramientas; el usuario de lectura recibió error de permisos al intentar INSERT. La llamada desde el chat de VS Code no se ha verificado. | Parcial; falta VS Code y video. |

Las pruebas anteriores de v1–v3 detectaron omisiones y variación entre respuestas. La v2 del caso A produjo 3 propuestas, 2 aceptadas y 1 descarte; una segunda llamada antes de usar caché añadió una afirmación por la variación de la salida. La v3 produjo 4 propuestas en una ejecución. Los registros de prueba no son una evaluación de exactitud universal del modelo.

`tests/verificador_test.php` verifica reglas aisladas. `tests/ingesta_integration_test.php` emplea una base local de prueba aislada y datos fabricados; no reemplaza los resultados reales arriba. La creación del vínculo del caso B tras reexaminar la cita es una corrección registrada en el historial, no un hecho atribuido a una fuente real: la fuente B es simulada.
