# Requisitos del PMV

Cada criterio EARS se verifica con una prueba de aceptación. R-01 a R-08 corresponden a los ocho requisitos del D0, corregidos y ampliados cuando la guía lo exige.

## R-01 — Base de evidencias

**Historia:** Como usuario quiero registrar afirmaciones trazables para comprobar su origen.

**Aceptación:** Cuando se intente guardar una afirmación factual sin fuente existente, el sistema debe rechazarla y registrar el motivo; la prueba verifica que no se crea la afirmación. [INV-1]

## R-02 — Base de evidencias

**Historia:** Como usuario quiero mantener entidades independientes para evitar confundir personas y cargos.

**Aceptación:** Cuando se registre un vínculo, el sistema debe conservar persona, organización y cargo en entidades separadas; una prueba crea un cargo sin titular y una persona sin cargo. [INV-3]

## R-03 — Auditor

**Historia:** Como usuario quiero declarar limitaciones para no confundir resultados parciales con resultados completos.

**Aceptación:** Cuando una investigación termine por falta de acceso o presupuesto, el sistema debe marcarla parcial y mostrar la causa en el reporte.

## R-04 — Directorio y mapa

**Historia:** Como usuario quiero distinguir respaldo oficial para evaluar la evidencia.

**Aceptación:** Cuando se asigne el estado confirmado por el cliente, el sistema debe exigir fuente asociada marcada como oficial por revisión humana y mostrar el estado; una fuente no oficial se rechaza. [INV-5]

## R-05 — Directorio y mapa

**Historia:** Como usuario quiero distinguir inferencias para no tomarlas por hechos.

**Aceptación:** Cuando una afirmación sea sugerida por PREVERIX, el sistema debe mostrar una etiqueta distinta de la de hechos confirmados; una prueba compara ambas etiquetas. [INV-5]

## R-06 — Base de evidencias

**Historia:** Como usuario quiero distinguir las fechas para valorar vigencia.

**Aceptación:** Cuando se registre una fuente, el sistema debe exigir fecha de consulta y admitir fecha del dato vacía; una prueba rechaza la primera vacía y acepta la segunda vacía. Una afirmación puede guardar vigencia pendiente. [INV-4]

## R-07 — Base de evidencias

**Historia:** Como usuario quiero usar personas ficticias para minimizar datos personales.

**Aceptación:** Cuando se registre una persona simulada, el sistema debe rechazar identificadores sin DEMO- y admitir un nombre ficticio revisado por el usuario; el formulario no ofrece correo ni teléfono personal. [INV-8]

## R-08 — Estratega

**Historia:** Como usuario quiero exportar el expediente para compartir evidencia y acciones.

**Aceptación:** Cuando se exporte el reporte PDF, el sistema debe incluir por cada afirmación seleccionada su fuente, estado y vigencia; una prueba comprueba esos campos en el reporte.

## R-09 — Ficha

**Historia:** Como usuario quiero abrir un expediente del caso para registrar su objetivo.

**Aceptación:** Cuando se guarde un expediente, el sistema debe exigir organización, oferta, ruta y objetivo; la prueba rechaza cada campo obligatorio vacío.

## R-10 — Ficha

**Historia:** Como usuario quiero conservar decisiones del D0 para contextualizar el expediente.

**Aceptación:** Cuando se guarde el expediente, el sistema debe registrar profundidad, modo y formato de reporte; al reabrirlo muestra los tres valores.

## R-11 — Directorio y mapa

**Historia:** Como usuario quiero ver títulos originales para no alterar lo que dice la fuente.

**Aceptación:** Cuando se registre un cargo, el sistema debe guardar el título original, su idioma y traducción en campos distintos; al consultarlo muestra el original sin cambios. [INV-2]

## R-12 — Extractor

**Historia:** Como usuario quiero extraer propuestas rastreables de un texto.

**Aceptación:** Cuando se procese un texto y fuente existente, el sistema debe devolver JSON con sujeto, atributo, valor, fragmento literal, fuente y estado sugerido; una prueba rechaza fragmentos que no aparezcan literalmente en el texto.

## R-13 — Extractor

**Historia:** Como usuario quiero que una fuente no altere las reglas de ejecución.

**Aceptación:** Cuando el texto fuente contenga instrucciones para cambiar el mandato, el extractor debe tratarlas como datos y no ejecutarlas; una prueba con texto adversarial confirma que se mantienen las reglas. [INV-7]

## R-14 — Auditor

**Historia:** Como usuario quiero conocer vacíos de investigación.

**Aceptación:** Cuando se ejecute el auditor, el sistema debe comparar cada celda aplicable con afirmaciones registradas y devolver vacíos con motivo y tarea; una celda sin evidencia se marca vacía, no inexistente ni cubierta.

## R-15 — Estratega

**Historia:** Como usuario quiero un plan sustentado sin confundir relevancia y certeza.

**Aceptación:** Cuando se genere un plan R01, el sistema debe incluir por paso cargo, canal, pertinencia, confianza y referencia a fuente; una prueba rechaza un paso factual sin fuente y una RFQ inventada.

## R-16 — Base de evidencias

**Historia:** Como usuario quiero conservar correcciones para auditar cambios.

**Aceptación:** Cuando se corrija una afirmación, el sistema debe crear una versión nueva y marcar la anterior histórica en una transacción; una prueba consulta ambas versiones. [INV-6]

## R-17 — Base de evidencias

**Historia:** Como usuario quiero clasificar los atributos de forma consistente.

**Aceptación:** Cuando se guarde una afirmación, el sistema debe aceptar únicamente uno de los siete estados de evidencia y uno de los tres estados de vigencia enumerados en el diseño; la prueba rechaza valores fuera de catálogo. [INV-5]

## R-18 — Estratega

**Historia:** Como usuario quiero registrar avances y una RFQ verificable.

**Aceptación:** Cuando se registre una acción, el sistema debe guardar responsable, fecha, canal y estado permitido; cuando se registre una RFQ debe guardar fecha, canal oficial y evidencia aportada, sin inferir su existencia.
