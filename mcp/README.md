# Servidor MCP de PREVERIX

El servidor expone `buscar_cargos`, `ver_afirmaciones`, `ver_vacios` y `ver_expediente` por stdio con una cuenta MySQL que solo tiene SELECT. No usar root. Desde la carpeta raíz:

```powershell
python -m venv .venv
.\.venv\Scripts\python.exe -m pip install -r mcp\requirements.txt
```

Configurar las variables MCP en `.env`. Un administrador de MySQL debe crear el usuario y limitar sus privilegios a SELECT en `preverix.*`; no registrar su contraseña en Git. Verificar con `SHOW GRANTS` y ensayar un `INSERT` con ese usuario, que debe fallar.

En VS Code, el archivo `.vscode/mcp.json` inicia el servidor mediante la ruta del entorno virtual del proyecto. Inicia el servidor desde la vista MCP y pregunta al asistente por cargos de contratos sin titular. Las herramientas no escriben datos.
