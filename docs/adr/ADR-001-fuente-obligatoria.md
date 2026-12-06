# ADR-001 — Fuente obligatoria en dos capas

## Contexto
INV-1 exige que ninguna afirmación se guarde sin fuente, incluso si falla una validación de interfaz.
## Decisión
La aplicación valida y registra el rechazo; MySQL impone `fuente_id NOT NULL` y clave foránea en InnoDB.
## Alternativas descartadas
Solo interfaz: otros accesos podrían omitirla. Solo base: no ofrece explicación de negocio ni registro detallado de intento rechazado.
## Consecuencias
Dos niveles de control y mayor trazabilidad; se requiere configurar errores, transacciones y pruebas de ambas capas. No verifica que la fuente respalde semánticamente el contenido: eso se revisa.
