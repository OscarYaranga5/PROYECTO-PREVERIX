"""Servidor PREVERIX MCP: solo lectura mediante una cuenta SELECT separada."""
from pathlib import Path
import os
import pymysql
from dotenv import load_dotenv
from mcp.server.fastmcp import FastMCP

load_dotenv(Path(__file__).resolve().parent.parent / '.env', override=False)
mcp = FastMCP('PREVERIX evidencias')

def conexion():
    required = ['MCP_DB_USER', 'MCP_DB_PASSWORD']
    if any(not os.getenv(k) for k in required):
        raise ValueError('Configura MCP_DB_USER y MCP_DB_PASSWORD en .env')
    if os.getenv('MCP_DB_USER', '').lower() == 'root':
        raise ValueError('El servidor MCP no admite el usuario root')
    return pymysql.connect(host=os.getenv('MCP_DB_HOST', '127.0.0.1'), port=int(os.getenv('MCP_DB_PORT', '3306')), user=os.environ['MCP_DB_USER'], password=os.environ['MCP_DB_PASSWORD'], database=os.getenv('MCP_DB_NAME', 'preverix'), charset='utf8mb4', cursorclass=pymysql.cursors.DictCursor, autocommit=True)

@mcp.tool()
def buscar_cargos(familia: str = '', nivel: str = '', solo_sin_titular: bool = False) -> list[dict]:
    """Busca cargos por familia y nivel; indica estado, traducción y simulación."""
    sql = '''SELECT c.codigo,c.titulo_original,c.idioma,c.traduccion,c.familia,c.nivel,c.simulada,
      (SELECT a.estado_evidencia FROM afirmacion a WHERE a.cargo_id=c.id AND a.historico=0 ORDER BY a.id DESC LIMIT 1) estado,
      NOT EXISTS (SELECT 1 FROM vinculo v WHERE v.cargo_id=c.id) sin_titular
      FROM cargo c WHERE (%s='' OR c.familia LIKE %s) AND (%s='' OR c.nivel LIKE %s)
      AND (%s=0 OR NOT EXISTS (SELECT 1 FROM vinculo v WHERE v.cargo_id=c.id)) ORDER BY c.titulo_original LIMIT 100'''
    with conexion() as db:
        with db.cursor() as cur:
            cur.execute(sql, (familia, '%'+familia+'%', nivel, '%'+nivel+'%', int(solo_sin_titular)))
            return cur.fetchall()

@mcp.tool()
def ver_afirmaciones(codigo: str) -> list[dict]:
    """Consulta las afirmaciones de un cargo o persona por su código exacto."""
    sql = '''SELECT a.atributo,a.valor,a.estado_evidencia,a.vigencia,a.version,a.historico,
      f.codigo fuente_codigo,f.titulo fuente,f.enlace_documento,f.fecha_dato,f.fecha_consulta,f.simulada
      FROM afirmacion a JOIN fuente f ON f.id=a.fuente_id
      LEFT JOIN cargo c ON c.id=a.cargo_id LEFT JOIN persona p ON p.id=a.persona_id
      WHERE c.codigo=%s OR p.codigo=%s ORDER BY a.cadena_id,a.version DESC LIMIT 200'''
    with conexion() as db:
        with db.cursor() as cur:
            cur.execute(sql, (codigo, codigo))
            return [{k:(v.isoformat() if hasattr(v,'isoformat') else v) for k,v in row.items()} for row in cur.fetchall()]

if __name__ == '__main__':
    mcp.run(transport='stdio')
