# Guion para el video del día 3

Máximo 3 minutos, grabación real de pantalla y voz. Mostrar el repositorio y último commit.

- 0:00–0:15: Presentarse y mostrar repositorio y commit.
- 0:15–0:45: Abrir ficha, editar o guardar cliente, país, oferta y objetivo.
- 0:45–1:20: Directorio: activar «Sin titular o cargo», mostrar cargo y persona sin vínculo; quitar filtro y comparar confirmado y sugerido con etiquetas de simulación.
- 1:20–1:55: Abrir Supply Chain Head (Demo); mostrar original, traducción, fuente y fechas.
- 1:55–2:30: En nueva afirmación, intentar guardar sin fuente; en phpMyAdmin ejecutar inserción sin fuente y mostrar error.
- 2:30–3:00: En un detalle, corregir una afirmación; mostrar versión nueva y anterior histórica.

Inserción de prueba V1 (debe fallar):
```sql
INSERT INTO afirmacion(cadena_id,version,historico,organizacion_id,atributo,valor,estado_evidencia,vigencia) VALUES ('PRUEBA-V1',1,0,1,'prueba','prueba','pendiente_o_conflicto','vigencia_pendiente');
```
