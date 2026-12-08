# PREVERIX — Especificación del PMV

**Integrante:** Oscar Andres Yaranga Huamanchaqui. **Equipo:** pendiente de indicar.
PREVERIX ayuda a un proveedor de productos FRP a conocer Minera Las Bambas.
Organiza fuentes, afirmaciones y cargos con su evidencia y vigencia.
Un extractor propone datos, un auditor identifica vacíos y un estratega plantea acciones.
R00 busca un cargo o canal pertinente; R01 busca la primera RFQ por vía oficial.
El sistema apoya el seguimiento, sin garantizar ventas ni contactar automáticamente.

## Documentos
- [Producto](.vscode/steering/product.md) · [Tecnología](.vscode/steering/tech.md) · [Estructura](.vscode/steering/structure.md) · [Reglas](.vscode/steering/reglas-preverix.md)
- [Requisitos](.vscode/specs/preverix-pmv/requirements.md) · [Diseño](.vscode/specs/preverix-pmv/design.md) · [Tareas](.vscode/specs/preverix-pmv/tasks.md)
- [D0](docs/D0.pdf) · [Guía adaptada a VS Code y GPT](docs/guia-trabajo-vscode.md) · [Validación](docs/validacion.md) · [ADR 001](docs/adr/ADR-001-fuente-obligatoria.md) · [ADR 002](docs/adr/ADR-002-historial.md)

El entorno de trabajo elegido es Visual Studio Code con GPT, por comodidad del estudiante. Se utiliza `.vscode` para organizar las instrucciones y especificaciones. La guía original exige rutas `.kiro`; esta adaptación de carpetas es una decisión del proyecto y podría requerir verificación con la docente.

## Día 3 · Instalación local

1. Iniciar Apache y MySQL en XAMPP.
2. En phpMyAdmin importar `database/schema.sql` y después `database/seed.sql`. **Advertencia:** el esquema elimina las tablas PREVERIX existentes; usar una base de práctica.
3. Copiar `app/config.example.php` a `app/config.php` y configurar las credenciales locales. No subir `app/config.php`.
4. Copiar el proyecto a `C:/xampp/htdocs/preverix` y abrir `http://localhost/preverix/app/`; alternativamente ejecutar `php -S localhost:8000 -t app` desde la raíz y abrir `http://localhost:8000/`.
5. Revisar [bitácora del día 3](docs/bitacora-dia3.md).

Los registros `DEMO-` son ficticios. No se ha integrado IA en la aplicación.

## Día 4 · Motor de IA

1. Con MySQL iniciado, importar una sola vez `database/migracion_dia4.sql` sobre la base del día 3; conserva los datos existentes. No reimportar `schema.sql` sobre una base que quieras conservar, pues elimina tablas.
2. Copiar `.env.example` a `.env` únicamente si `.env` no existe. Configurar `GEMINI_API_KEY` solo en `.env`; no subir claves.
3. Preparar el usuario de solo lectura y las dependencias según [mcp/README.md](mcp/README.md).
4. Iniciar la aplicación y abrir `extraer.php`; la migración registra las fuentes DEMO A, B y C.
5. Revisar [pruebas](docs/pruebas-dia4.md) y [bitácora](docs/bitacora-dia4.md); existen pruebas parciales pendientes.
