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

@mcp.tool()
def ver_vacios() -> dict:
    """Audita las celdas de la matriz consultando evidencia con el usuario de lectura."""
    with conexion() as db:
        with db.cursor() as cur:
            cur.execute("SELECT * FROM celda_matriz WHERE expediente_id=1 ORDER BY id")
            cells=cur.fetchall(); output=[]; gaps=[]
            for c in cells:
                cur.execute("""SELECT DISTINCT a.id,a.estado_evidencia,a.vigencia FROM cargo c
                  JOIN afirmacion a ON (a.cargo_id=c.id OR a.persona_id IN (SELECT v.persona_id FROM vinculo v WHERE v.cargo_id=c.id))
                  WHERE c.familia=%s AND c.nivel=%s AND a.historico=0 AND a.vigencia<>'historico'""",(c['familia'],c['nivel']))
                claims=cur.fetchall();states={a['estado_evidencia'] for a in claims}
                confirmed=any(a['estado_evidencia'] in ('confirmado_por_cliente','corroborado_fuentes_independientes') and a['vigencia']=='vigente_con_evidencia' for a in claims)
                state=('no_aplica' if not c['aplica'] else 'sin_evidencia' if not claims else 'evidencia_cliente' if confirmed else 'solo_sugerida' if states <= {'sugerido_por_preverix','pendiente_o_conflicto'} else 'evidencia_parcial')
                reason={'sin_evidencia':'No hay afirmaciones vigentes para esta celda.','solo_sugerida':'Solo hay información sugerida o pendiente.','evidencia_parcial':'Existe evidencia parcial, sin confirmación vigente del cliente.'}.get(state)
                eng={'Compras de bienes':'goods procurement','Materiales y almacenes':'materials warehouse','Cadena de suministro':'supply chain'}.get(c['familia'],c['familia']);levels={'Gerencia':'manager','Jefatura':'head superintendent','Profesional':'specialist analyst'}
                fixed={('Compras de bienes','Jefatura'):('"Las Bambas" jefe compras bienes','"Las Bambas" head procurement goods'),('Compras de bienes','Profesional'):('"Las Bambas" comprador bienes','"Las Bambas" goods buyer'),('Materiales y almacenes','Jefatura'):('"Las Bambas" jefe materiales almacenes','"Las Bambas" materials warehouse manager')}
                queries=fixed.get((c['familia'],c['nivel']),('"Las Bambas" '+c['familia']+' '+c['nivel'],'"Las Bambas" '+eng+' '+levels.get(c['nivel'],c['nivel'])))
                task=('Revisar fuentes oficiales para '+c['familia']+' / '+c['nivel']+'. Consultas previstas: '+queries[0]+'; '+queries[1]) if reason else None
                row={'id':c['id'],'familia':c['familia'],'nivel':c['nivel'],'estado':state,'motivo':reason,'tarea':task}
                output.append(row)
                if reason:gaps.append(row)
    return {'celdas':output,'vacios':gaps,'mensaje':'Se identificaron vacíos en las fuentes registradas.' if gaps else 'Sin vacíos detectados en las fuentes registradas; esto no prueba que no existan otros cargos.'}

@mcp.tool()
def ver_expediente() -> dict:
    """Obtiene la ficha del caso y las acciones registradas, sin escribir en la base."""
    with conexion() as db:
        with db.cursor() as cur:
            cur.execute("SELECT e.*,o.razon_social FROM expediente e JOIN organizacion o ON o.id=e.organizacion_id WHERE e.id=1")
            ficha=cur.fetchone()
            cur.execute("SELECT descripcion,estado FROM accion WHERE expediente_id=1 ORDER BY id")
            return {'ficha':ficha,'acciones':cur.fetchall()}

if __name__ == '__main__':
    mcp.run(transport='stdio')
