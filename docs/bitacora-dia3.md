# Bitácora — Día 3

## A. Prompts y herramienta
Herramienta: Codex con GPT; proyecto organizado para continuar en VS Code. Prompts literales del usuario: «QUE ACCIONES REALIZARAS» y «DALE ENTONCES». No se afirma que se hayan usado prompts por pantalla. El trabajo partió de la instrucción general y el Documento 3.

## B. Tres explicaciones técnicas
1. `afirmacion.fuente_id INT NOT NULL` y `FOREIGN KEY` impiden referencias ausentes o inexistentes: INV-1.
2. `cargo`, `persona` y `vinculo` son tablas distintas; `cargo_id` admite nulo: INV-3.
3. La corrección bloquea la fila vigente, marca `historico=1` e inserta la siguiente versión dentro de una transacción. Un trigger impide cambiar el valor directamente: INV-6.

## C. Estado de tareas
- Implementados: esquema, datos semilla, ficha, directorio, detalle y registro de afirmaciones.
- Pendientes para días posteriores: Gemini, MCP, n8n, auditor, estratega y exportación.
- Fuera del alcance: búsqueda masiva, redes sociales, mensajes, múltiples clientes y pagos.
- Consultar el estado real de las pruebas en los resultados que acompañan la entrega.

## D. Enmiendas al diseño
- El sujeto polimórfico del diseño se sustituyó por tres claves foráneas opcionales y CHECK de exactamente un sujeto, para verificar integridad en la base.
- Se añadieron códigos y marcas de simulación a cargos y fuentes, y `pais` al expediente, conforme a la guía del día 3.
- Se añadió una clave generada para impedir dos versiones actuales y un trigger que impide sobrescribir el contenido anterior; solo permite archivar.
- La tabla adicional de múltiples fuentes y componentes de IA quedan para etapas posteriores.

## E. Fuentes oficiales consultadas el 2026-12-06
| Fuente | Dato utilizado |
|---|---|
| https://www.lasbambas.com/seccion-acerca-de-las-bambas-nuestra-operacion | La operación extrae mineral del tajo Ferrobamba. |
| https://www.lasbambas.com/proveedores | Existe una sección de registro para proveedores. |
| https://www.lasbambas.com/userfiles/cms/pagina/documento/las-bambas-transporte-de-bienes-en-orden-de-servicio.pdf | El documento identifica a Minera Las Bambas S.A. |

## F. Comprobaciones realizadas

En XAMPP con MariaDB 10.4 y PHP 8 se importaron esquema y semillas: 10 cargos, 8 personas, 6 fuentes, 27 afirmaciones, 9 celdas y 6 acciones. Se comprobó mediante solicitudes a la aplicación el acceso a las cuatro pantallas, el rechazo de afirmación sin fuente, la traducción del cargo en inglés, registros sin vínculo, etiquetas de evidencia y simulación, y la creación de una nueva versión con histórico. Una inserción SQL sin fuente fue rechazada por la base. Las pruebas aún deben mostrarse en una grabación de pantalla con voz.
