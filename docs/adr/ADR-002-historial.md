# ADR-002 — Versionado de afirmaciones

## Contexto
INV-6 requiere correcciones sin perder la versión anterior, su fuente y sus estados.
## Decisión
Cada corrección crea una fila con nueva versión y vínculo a la anterior; se marca la anterior histórica mediante una transacción. Una cadena estable y una restricción de versión vigente evitan dos versiones actuales.
## Alternativas descartadas
Actualizar la fila destruye historia. Guardar solo un archivo de auditoría dificulta consultar la afirmación y su fuente en un punto del tiempo.
## Consecuencias
Consultas más complejas y almacenamiento adicional; se gana rastreo. Si falla la transacción, ninguna de las dos operaciones se confirma.
