# Diseño del PMV

## Arquitectura: contexto C4 nivel 1
```mermaid
flowchart LR
 U[Responsable comercial] -->|Registra y consulta| P[PREVERIX]
 P -->|Texto para extracción estructurada| G[API Gemini]
 U -->|Aporta fuentes oficiales públicas| P
```

## Arquitectura: contenedores C4 nivel 2
```mermaid
flowchart LR
 U[Responsable comercial] --> W[Aplicación web PHP / HTML / CSS / JS]
 W -->|Lectura y escritura validadas| DB[(MySQL)]
 W -->|Texto y esquema JSON| G[API Gemini]
 W -->|Inicia auditoría o plan| N[n8n]
 N -->|Consultas| M[Servidor MCP Python: solo lectura]
 M -->|SELECT con usuario restringido| DB
 N -->|Texto limitado y esquema JSON| G
 N -->|Propuestas para revisión| W
```
Los resultados de IA son propuestas: la aplicación verifica fuente, formato, fragmento y estados antes de guardar. El MCP no escribe; la API de Gemini y n8n no tienen credenciales de escritura en MySQL. Fuentes no confiables se encapsulan como datos y se validan los resultados; un filtro de texto por sí solo no garantiza protección frente a inyección.

## Modelo entidad-relación
```mermaid
erDiagram
 ORGANIZACION ||--o{ SEDE : tiene
 ORGANIZACION ||--o{ ALIAS_ORGANIZACION : identifica
 ORGANIZACION ||--o{ CARGO : documenta
 ORGANIZACION ||--o{ EXPEDIENTE : objetivo
 ORGANIZACION ||--o{ VINCULO : participa
 PERSONA ||--o{ VINCULO : participa
 CARGO o|--o{ VINCULO : corresponde
 FUENTE ||--o{ AFIRMACION : respalda
 AFIRMACION o|--o{ AFIRMACION : version_anterior
 EXPEDIENTE ||--o{ CELDA_MATRIZ : incluye
 EXPEDIENTE ||--o{ ACCION : contiene
 CELDA_MATRIZ o|--o{ AFIRMACION : clasifica
 FUENTE o|--o{ ACCION : respalda
 ORGANIZACION {
  int id PK
 string razon_social
 string nombre_comercial
 string dominio_oficial
 }
 ALIAS_ORGANIZACION {
  int id PK
 int organizacion_id FK
 string idioma
 string alias
 }
 SEDE {
  int id PK
 int organizacion_id FK
 string nombre
 }
 CARGO {
  int id PK
 int organizacion_id FK
 string titulo_original
 string idioma
 string traduccion
 string familia
 string nivel
 }
 PERSONA {
  int id PK
 string identificador
 string nombre
 boolean simulada
 }
 VINCULO {
  int id PK
 int persona_id FK
 int organizacion_id FK
 int cargo_id FK
 date fecha_inicio
 date fecha_fin
 }
 FUENTE {
  int id PK
 string enlace_documento
 string autor
 string seccion
 date fecha_consulta
 date fecha_dato
 boolean oficial_revisada
 }
 AFIRMACION {
  int id PK
 int fuente_id FK
 int celda_id FK
 string sujeto_tipo
 int sujeto_id
 string atributo
 string valor
 string fragmento_literal
 string estado_evidencia
 string vigencia
 int version
 int anterior_id FK
 boolean historico
 }
 EXPEDIENTE {
  int id PK
 int organizacion_id FK
 string oferta
 string ruta
 string objetivo
 string profundidad
 string modo
 string formato_reporte
 string resultado_estado
 string causa_parcial
 }
 CELDA_MATRIZ {
  int id PK
 int expediente_id FK
 string familia
 string nivel
 boolean aplica
 string prioridad
 string estado_investigacion
 }
 ACCION {
  int id PK
 int expediente_id FK
 int fuente_id FK
 string descripcion
 string responsable
 date fecha
 string canal
 string estado
 }
```

### Restricciones y controles
- **INV-1:** `afirmacion.fuente_id NOT NULL` con FK a `fuente`, validación de PHP y registro de rechazo. El sujeto polimórfico se valida contra la tabla correspondiente en la aplicación; no se pretende una FK polimórfica nativa. Toda afirmación se asocia a un sujeto válido.
- **INV-2:** `cargo.titulo_original` no se traduce ni modifica durante la captura; `idioma` y `traduccion` separados. Cada cargo factual debe estar respaldado por afirmaciones y fuentes.
- **INV-3:** tablas `cargo`, `persona`, `vinculo`; `vinculo.cargo_id` nullable, fechas opcionales. Un cargo o persona puede existir sin vínculo.
- **INV-4:** `fuente.fecha_consulta NOT NULL`, `fecha_dato NULL`; metadatos de fuente oficial se revisan por una persona.
- **INV-5:** `estado_evidencia`: confirmado_por_cliente, declarado_por_profesional, corroborado_fuentes_independientes, reportado_por_tercero, sugerido_por_preverix, pendiente_o_conflicto, validado_por_usuario. `vigencia`: vigente_con_evidencia, vigencia_pendiente, historico. Restringir ambos a catálogo; el directorio diferencia visualmente sugerencias. Corroboración exige dos orígenes independientes evaluados por usuario; validación del usuario se conserva aparte de evidencia pública. Para múltiples fuentes usar tabla de apoyo `afirmacion_fuente` adicional, con `fuente_id` obligatorio principal.
- **INV-6:** `version`, `anterior_id` e `historico`; corrección transaccional crea nueva fila, marca anterior histórica y nunca reemplaza valor. Índice único sobre la versión vigente por cadena lógica; mantener `cadena_id` estable en implementación.
- **INV-7:** módulo `ExtractorSeguro` y estrategia reciben texto delimitado como dato; validación de esquema, fragmentos literales y rechazo de cambios de política. Auditoría registra resultados y rechazos sin ejecutar contenido.
- **INV-8:** restricción de prefijo `DEMO-` si `simulada=true`; sin atributos de correo o teléfono personal. Persona real requiere fuente oficial de la organización y revisión humana; un nombre ficticio se comprueba mediante revisión humana.
- Alias español e inglés se guardan como filas con idioma `es` y `en`. `vinculo` puede representar organización y persona sin cargo. Restricciones y claves se aplican con InnoDB y controles de aplicación.
- El expediente está limitado al caso único. `accion.estado`: pendiente, en_gestion, completado, bloqueado, no_requerido. Una RFQ se registra manualmente como hito de acción con fecha, canal oficial y fuente; nunca se infiere. Se conservan estados y evidencia de los pasos.
- La celda única por `(expediente_id, familia, nivel)` tiene aplicabilidad, prioridad y estado. No tener evidencia es un vacío; nunca prueba inexistencia ni cobertura total.

## Contratos de IA
Los JSON siguientes son ejemplos de datos ficticios y no afirman datos reales del cliente.

### Extractor (R-12, R-13)
Entrada:
```json
{"fuente_id": 10, "texto_fuente": "La unidad ficticia Demo gestiona suministros.", "idioma": "es"}
```
Salida:
```json
{"propuestas":[{"fuente_id":10,"sujeto":"Unidad ficticia Demo","atributo":"función","valor":"gestiona suministros","texto_literal":"La unidad ficticia Demo gestiona suministros.","estado_sugerido":"pendiente_o_conflicto"}]}
```
El fragmento debe existir literalmente; sujeto, atributo y valor requieren revisión humana frente al contexto; el fragmento por sí solo no prueba la interpretación. Fuente inexistente se rechaza, así como instrucciones incrustadas.

### Auditor (R-03, R-14)
Entrada:
```json
{"celdas":[{"id":1,"familia":"compras","nivel":"jefatura","aplica":true,"prioridad":"alta"}],"afirmaciones":[]}
```
Salida:
```json
{"resultado":"parcial","vacios":[{"celda_id":1,"motivo":"Sin afirmaciones asociadas","tarea":"Revisar fuente oficial pública"}],"exhaustividad_declarada":false}
```
El auditor no declara cobertura total ni convierte vacío en inexistencia. La causa de parcialidad se solicita al usuario cuando falta acceso o presupuesto.

### Estratega (R-15, R-18)
Entrada obtenida mediante consultas MCP de lectura:
```json
{"expediente":{"id":1,"ruta":"R01","oferta":"FRP"},"directorio":[{"cargo":"Cargo demo","fuente_id":10,"canal":"Canal pendiente de verificación","confianza":"pendiente"}]}
```
Salida:
```json
{"pasos":[{"paso":"Revisar el canal antes de registrar una acción","cargo":"Cargo demo","canal":"Canal pendiente de verificación","pertinencia":"potencial","confianza":"pendiente","fuente_id":10}],"rfq_recibida":false}
```
La pertinencia es juicio comercial y la confianza describe respaldo. Una fuente respalda solo lo que realmente afirma; no se atribuye a ella un canal o autoridad no documentados. El modelo no inventa RFQ ni contactos.

## Pantallas
| Pantalla | Propósito | Requisitos |
|---|---|---|
| Ficha | Registrar caso y decisiones | R-09, R-10 |
| Fuentes y afirmaciones | Registrar fuentes, datos, estados y versiones | R-01, R-06, R-16, R-17 |
| Personas y vínculos | Separar entidades y validar simulación | R-02, R-07 |
| Directorio y mapa | Visualizar cargos, evidencia y vigencia | R-04, R-05, R-11 |
| Extractor | Cargar texto y revisar propuestas | R-12, R-13 |
| Auditor de matriz | Mostrar vacíos y causas de parcialidad | R-03, R-14 |
| Plan y reporte | Revisar acciones y exportar PDF | R-08, R-15, R-18 |

## Enmienda del día 3 — implementación de la aplicación núcleo

El sujeto de afirmación pasa de `sujeto_tipo` y `sujeto_id` a las claves foráneas `organizacion_id`, `cargo_id` y `persona_id`, con exactamente una no nula. `cargo`, `persona` y `fuente` añaden identificador y marca de simulación; `expediente` añade `pais`. `afirmacion.actual_id` es una columna generada con índice único para impedir dos versiones actuales, y un trigger impide sobrescribir el valor. El esquema efectivo de la etapa se encuentra en `database/schema.sql`. Estos cambios y sus motivos se describen en `docs/bitacora-dia3.md`.

## Enmienda del día 4

`FUENTE` incorpora `tipo` y `texto_fuente`. `descarte_extraccion` registra fuente, regla, motivo y JSON de la propuesta. `extraccion_huella` conserva la clave única del sujeto, atributo, valor y fuente. `extraccion_cache` conserva una respuesta por fuente y hash del texto, prompt y modelo, evitando variaciones de la IA en una repetición. Las afirmaciones simuladas llevan `DEMO-` en `cadena_id`. Estas adiciones se aplican mediante `database/migracion_dia4.sql` sin borrar los datos existentes. El servidor MCP usa un usuario MySQL de solo lectura.

La afirmación agrega `sujeto_fuente` para conservar el nombre literal de una unidad o área mencionada en la fuente sin convertirla en nombre de la organización. El expediente sigue asociado a la organización del caso.

La clasificación de sede/función de una vacante puede corregirse de organización a cargo solo si el título sigue literalmente a «Vacante:» en la fuente. Una relación explícita duplicada puede reconciliar su vínculo sin insertar otra afirmación. En el caso B se revisó el texto y se corrigió la clasificación de una afirmación mediante una nueva versión, conservando su historial.

## Enmienda del día 5

`plan_r01` conserva el plan aceptado, `accion.plan_id` y `accion.paso` relacionan acciones con plan, e `informe_auditoria` almacena resúmenes de hasta 1000 caracteres. El auditor compara nueve celdas con afirmaciones no históricas de cargos o titulares y no utiliza IA. El servidor MCP conserva acceso SELECT; el agente de la ruta A consulta por funciones PHP con la misma cuenta. La aplicación valida citas y estados y solo registra acciones después de la aceptación de la persona. Los endpoints de n8n requieren token y aceptan solo conexiones locales.
