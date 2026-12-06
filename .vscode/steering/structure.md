# Estructura y convenciones
- `.vscode/steering/`: producto, tecnología, estructura y reglas.
- `.vscode/specs/preverix-pmv/`: `requirements.md`, `design.md`, `tasks.md`.
- `docs/D0.pdf`, `docs/validacion.md`, `docs/adr/ADR-001-*.md` y `ADR-002-*.md`.
- Futuro desarrollo: `public/` interfaz PHP, `src/` lógica y acceso a datos, `migrations/` SQL, `mcp/` lectura Python, `n8n/` flujos exportados sin credenciales y `tests/` pruebas.
- Archivos, tablas y campos: minúsculas `snake_case`; identificadores `id`, referencias `<entidad>_id`; fechas `fecha_*` ISO 8601. Claves externas explícitas. Requisitos `R-01` etc.; invariantes `INV-1` etc.
