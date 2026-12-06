# Validación de la especificación

## A. Del D0 a la especificación
| Requisito original del D0 | Identificador | Ajuste |
|---|---|---|
| Afirmación sin fuente se rechaza | R-01 | Añade registro del rechazo. |
| Persona, cargo y vínculo separados | R-02 | Prueba ambas entidades sin vínculo. |
| Resultado parcial y causa | R-03 | Causa visible en reporte. |
| Fuente oficial y estado confirmado | R-04 | Revisión humana de oficialidad. |
| Inferencia diferenciada | R-05 | Etiqueta observable. |
| Fechas separadas y vigencia | R-06 | Fecha del dato opcional según día 2. |
| Identificador DEMO y nombre ficticio | R-07 | Reconoce validación humana del nombre. |
| Exportación con fuentes y estados | R-08 | Define los campos por afirmación. |

## B. Trazabilidad de invariantes
| Invariante | Requisito | Elemento concreto en diseño |
|---|---|---|
| INV-1 | R-01 | `AFIRMACION.fuente_id`, FK y validación PHP. |
| INV-2 | R-11 | `CARGO.titulo_original`, `idioma`, `traduccion`. |
| INV-3 | R-02 | Entidades `CARGO`, `PERSONA`, `VINCULO`; cargo opcional. |
| INV-4 | R-06 | `FUENTE.fecha_consulta` obligatoria y `fecha_dato` opcional. |
| INV-5 | R-04, R-05, R-17 | `AFIRMACION.estado_evidencia`, `vigencia` y catálogos. |
| INV-6 | R-16 | `AFIRMACION.version`, `anterior_id`, `historico` y transacción. |
| INV-7 | R-13 | `ExtractorSeguro`, delimitación y validación de salida. |
| INV-8 | R-07 | `PERSONA.identificador`, `simulada`, sin campos de contacto personal. |

## C. Revisión crítica: cinco ajustes efectivamente aplicados
No se utilizó Kiro. Los siguientes ajustes se hicieron durante la elaboración y revisión de esta especificación con Codex; no se presentan como resultados generados por otra herramienta.
| Hallazgo | Por qué era insuficiente | Resultado |
|---|---|---|
| R-06 del D0 podía interpretarse como fecha del dato siempre exigida. | La guía del día 2 la admite vacía. | R-06 y diseño la dejan opcional. |
| R-07 requería nombre ficticio sin indicar quién lo verifica. | Un prefijo automático no demuestra que el nombre sea ficticio. | Prefijo validado y revisión humana explícita. |
| R-04 dependía de fuente oficial sin procedimiento de calificación. | El sistema no puede garantizar por sí solo la oficialidad. | Clasificación revisada por usuario. |
| El auditor podía confundir celda vacía con inexistencia. | Viola la regla de resultados vacíos. | R-14 indica vacío sin inferir inexistencia. |
| Un fragmento literal podría parecer suficiente para probar una interpretación. | La coincidencia textual no valida el sentido ni la autoridad. | Contrato extractor requiere revisión contextual humana. |

## D. Registro de uso de IA
Herramienta real: Codex (GPT) en el entorno de escritorio. El usuario prevé trabajar en VS Code con GPT; no se afirma haber utilizado Kiro ni una extensión de VS Code en esta sesión.

Prompts literales principales del usuario:
- «NO USARE KIRO USARE VSCODE CON GPT»
- «VAMOS ENTONCES, DESARROLLA LA ACTIVIDAD»
- «MODIFICA TODO LO QUE TENGA QUE VER CON KIRO, USAREMOS VSCODE»

El estudiante eligió Visual Studio Code con GPT por comodidad personal. El trabajo de esta sesión se realizó en Codex con GPT y se entrega organizado para continuar en VS Code. Las carpetas se adaptaron a `.vscode`; la guía original exige `.kiro`, por lo que la aceptación de esta diferencia debe verificarse con la docente. El estudiante debe revisar los archivos y registrar cualquier uso adicional real.
