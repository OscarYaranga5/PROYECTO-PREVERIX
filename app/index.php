<?php
declare(strict_types=1);
session_start();
$configPath = __DIR__ . '/config.php';
if (!is_file($configPath)) { http_response_code(503); exit('Copie app/config.example.php a app/config.php y configure la conexión.'); }
$config = require $configPath;
try { $db = new PDO("mysql:host={$config['host']};port={$config['port']};dbname={$config['database']};charset=utf8mb4", $config['user'], $config['password'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]); }
catch (PDOException $e) { http_response_code(503); exit('No se pudo conectar a la base. Verifique XAMPP y la configuración local.'); }
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function query(PDO $db,string $sql,array $params=[]): array { $s=$db->prepare($sql); $s->execute($params); return $s->fetchAll(); }
function label(string $v): string { return str_replace('_',' ',ucfirst($v)); }
function badge(string $v): string { $cls=$v==='sugerido_por_preverix'?'suggested':($v==='confirmado_por_cliente'?'confirmed':''); return '<span class="badge '.h($cls).'">'.h(label($v)).'</span>'; }
$states=['confirmado_por_cliente','declarado_por_profesional','corroborado_fuentes_independientes','reportado_por_tercero','sugerido_por_preverix','pendiente_o_conflicto','validado_por_usuario'];
$validity=['vigente_con_evidencia','vigencia_pendiente','historico'];
$_SESSION['csrf']=$_SESSION['csrf']??bin2hex(random_bytes(32));
$page=$_GET['page']??'expediente'; $error=''; $notice=$_SESSION['notice']??''; unset($_SESSION['notice']);
if ($_SERVER['REQUEST_METHOD']==='POST') {
 try {
  if (!hash_equals($_SESSION['csrf'],(string)($_POST['csrf']??''))) throw new RuntimeException('La sesión del formulario venció.');
  if (($_POST['action']??'')==='expediente') {
   $country=trim($_POST['pais']??''); $offer=trim($_POST['oferta']??''); $goal=trim($_POST['objetivo']??''); $org=(int)($_POST['organizacion_id']??0);
   if (!$country || !$offer || !$goal || !$org) throw new RuntimeException('Cliente, país, oferta y objetivo son obligatorios.');
   $params=[$org,$country,$offer,trim($_POST['ruta']??''),$goal,trim($_POST['profundidad']??''),trim($_POST['modo']??''),trim($_POST['formato_reporte']??'')];
   if(in_array('', $params, true)) throw new RuntimeException('Complete todos los campos del expediente.');
   $id=(int)($_POST['id']??0);
   if($id) { $params[]=$id; $s=$db->prepare('UPDATE expediente SET organizacion_id=?,pais=?,oferta=?,ruta=?,objetivo=?,profundidad=?,modo=?,formato_reporte=? WHERE id=?'); }
   else { $s=$db->prepare('INSERT INTO expediente (organizacion_id,pais,oferta,ruta,objetivo,profundidad,modo,formato_reporte) VALUES (?,?,?,?,?,?,?,?)'); }
   $s->execute($params); $_SESSION['notice']='Expediente guardado.'; header('Location: ?page=expediente'); exit;
  }
  if (($_POST['action']??'')==='afirmacion') {
   $source=(int)($_POST['fuente_id']??0); $attr=trim($_POST['atributo']??''); $value=trim($_POST['valor']??''); $state=$_POST['estado']??''; $vig=$_POST['vigencia']??''; $old=(int)($_POST['original_id']??0);
   if (!$source || !$attr || !$value || !in_array($state,$states,true) || !in_array($vig,$validity,true)) throw new RuntimeException('Fuente, atributo, valor, estado y vigencia válidos son obligatorios.');
   $db->beginTransaction();
   if ($old) {
    $rows=query($db,'SELECT * FROM afirmacion WHERE id=? AND historico=0 FOR UPDATE',[$old]); if(!$rows) throw new RuntimeException('La versión ya no está vigente.');
    $a=$rows[0]; $db->prepare('UPDATE afirmacion SET historico=1 WHERE id=?')->execute([$old]);
    $db->prepare('INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,organizacion_id,cargo_id,persona_id,atributo,valor,estado_evidencia,vigencia) VALUES (?,?,0,?,?,?,?,?,?,?,?)')->execute([$a['cadena_id'],$a['version']+1,$source,$a['organizacion_id'],$a['cargo_id'],$a['persona_id'],$attr,$value,$state,$vig]);
    $type=$a['cargo_id']?'cargo':($a['persona_id']?'persona':'organizacion'); $subject=(int)($a[$type.'_id']);
   } else {
    $type=$_POST['tipo']??''; $subject=(int)($_POST['sujeto_id']??0); if(!in_array($type,['cargo','persona','organizacion'],true)||!$subject) throw new RuntimeException('Seleccione un sujeto válido.');
    $ids=['organizacion'=>null,'cargo'=>null,'persona'=>null]; $ids[$type]=$subject;
    $chain=bin2hex(random_bytes(16));
    $db->prepare('INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,organizacion_id,cargo_id,persona_id,atributo,valor,estado_evidencia,vigencia) VALUES (?,1,0,?,?,?,?,?,?,?,?)')->execute([$chain,$source,$ids['organizacion'],$ids['cargo'],$ids['persona'],$attr,$value,$state,$vig]);
   }
   $db->commit(); $_SESSION['notice']='Afirmación guardada; el historial se conserva.'; header('Location: ?page=detalle&tipo='.urlencode($type).'&id='.$subject); exit;
  }
 } catch (Throwable $e) { if($db->inTransaction()) $db->rollBack(); $error=$e instanceof PDOException ? 'No se pudo guardar: revise la fuente, el sujeto y las reglas de datos simulados.' : $e->getMessage(); }
}
?><!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>PREVERIX · Evidencias</title><link rel="stylesheet" href="style.css"></head><body>
<header><div class="wrap top"><a class="brand" href="?page=expediente">PREVERIX <small>BASE DE EVIDENCIAS</small></a><nav><a href="?page=expediente">Expediente</a><a href="?page=directorio">Directorio</a><a href="?page=afirmacion">Nueva afirmación</a></nav></div></header><main class="wrap">
<?php if($notice): ?><div class="notice"><?=h($notice)?></div><?php endif; if($error): ?><div class="error"><?=h($error)?></div><?php endif; ?>
<?php if($page==='expediente'):
 $rows=query($db,'SELECT * FROM expediente ORDER BY id LIMIT 1'); $e=$rows[0]??['id'=>'','organizacion_id'=>'','pais'=>'','oferta'=>'','ruta'=>'R00 y R01','objetivo'=>'','profundidad'=>'estándar','modo'=>'desde cero','formato_reporte'=>'PDF']; $orgs=query($db,'SELECT * FROM organizacion ORDER BY nombre_comercial'); ?>
<p class="eyebrow">P1 · CONTEXTO COMERCIAL</p><h1>Ficha del expediente</h1><p class="intro">El punto de partida para investigar con evidencia y dar seguimiento al caso.</p>
<form method="post" class="panel formgrid"><input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>"><input type="hidden" name="action" value="expediente"><input type="hidden" name="id" value="<?=h($e['id'])?>">
<label>Cliente *<select name="organizacion_id" required><option value="">Seleccione</option><?php foreach($orgs as $o): ?><option value="<?=h($o['id'])?>" <?=$o['id']==$e['organizacion_id']?'selected':''?>><?=h($o['razon_social'])?></option><?php endforeach; ?></select></label>
<label>País *<input name="pais" required value="<?=h($e['pais'])?>"></label><label class="wide">Oferta *<textarea name="oferta" required><?=h($e['oferta'])?></textarea></label><label class="wide">Objetivo *<textarea name="objetivo" required><?=h($e['objetivo'])?></textarea></label>
<?php foreach(['ruta'=>'Ruta','profundidad'=>'Profundidad','modo'=>'Modo','formato_reporte'=>'Formato de reporte'] as $key=>$title): ?><label><?=h($title)?> *<input required name="<?=h($key)?>" value="<?=h($e[$key])?>"></label><?php endforeach; ?><div class="wide"><button>Guardar expediente</button></div></form>
<?php elseif($page==='directorio'):
 $familia=trim($_GET['familia']??''); $nivel=trim($_GET['nivel']??''); $state=$_GET['estado']??''; $vig=$_GET['vigencia']??''; $without=isset($_GET['sin_vinculo']) && $_GET['sin_vinculo']==='1';
 $params=[$familia,$familia,$nivel,$nivel,$state,$state,$vig,$vig];
 $sql="SELECT 'cargo' tipo,c.id,c.codigo,c.titulo_original nombre,c.familia,c.nivel,c.simulada, a.estado_evidencia,a.vigencia,(SELECT COUNT(*) FROM vinculo v WHERE v.cargo_id=c.id) vinculados FROM cargo c LEFT JOIN afirmacion a ON a.id=(SELECT MAX(a2.id) FROM afirmacion a2 WHERE a2.cargo_id=c.id AND a2.historico=0 AND (?='' OR a2.estado_evidencia=?) AND (?='' OR a2.vigencia=?)) WHERE (?='' OR c.familia=?) AND (?='' OR c.nivel=?)";
 $rows=query($db,$sql,[$state,$state,$vig,$vig,$familia,$familia,$nivel,$nivel]);
 $people=query($db,"SELECT 'persona' tipo,p.id,p.codigo,p.nombre,'' familia,'' nivel,p.simulada,a.estado_evidencia,a.vigencia,(SELECT COUNT(*) FROM vinculo v WHERE v.persona_id=p.id AND v.cargo_id IS NOT NULL) vinculados FROM persona p LEFT JOIN afirmacion a ON a.id=(SELECT MAX(a2.id) FROM afirmacion a2 WHERE a2.persona_id=p.id AND a2.historico=0 AND (?='' OR a2.estado_evidencia=?) AND (?='' OR a2.vigencia=?))",[$state,$state,$vig,$vig]);
 if ($familia || $nivel) { $people=array_values(array_filter($people,function($person) use($db,$familia,$nivel) { return (bool) query($db, "SELECT v.id FROM vinculo v JOIN cargo c ON c.id=v.cargo_id WHERE v.persona_id=? AND (?='' OR c.familia=?) AND (?='' OR c.nivel=?) LIMIT 1", [$person['id'],$familia,$familia,$nivel,$nivel]); })); } $rows=array_merge($rows,$people); if($state||$vig) $rows=array_values(array_filter($rows,fn($r)=>$r['estado_evidencia']!==null)); if($without) $rows=array_values(array_filter($rows,fn($r)=>(int)$r['vinculados']===0)); ?>
<p class="eyebrow">P2 · MAPA COMERCIAL</p><h1>Directorio</h1><p class="intro">Cargos y personas se muestran por separado. Los datos DEMO son ficticios.</p>
<form class="panel filters"><input type="hidden" name="page" value="directorio"><label>Familia<select name="familia"><option value="">Todas</option><?php foreach(['Cadena de suministro','Compras de bienes','Materiales y almacenes'] as $v): ?><option <?=$familia===$v?'selected':''?>><?=h($v)?></option><?php endforeach; ?></select></label><label>Nivel<select name="nivel"><option value="">Todos</option><?php foreach(['Gerencia','Jefatura','Profesional'] as $v): ?><option <?=$nivel===$v?'selected':''?>><?=h($v)?></option><?php endforeach; ?></select></label>
<label>Evidencia<select name="estado"><option value="">Todos</option><?php foreach($states as $v): ?><option value="<?=h($v)?>" <?=$state===$v?'selected':''?>><?=h(label($v))?></option><?php endforeach; ?></select></label><label>Vigencia<select name="vigencia"><option value="">Todas</option><?php foreach($validity as $v): ?><option value="<?=h($v)?>" <?=$vig===$v?'selected':''?>><?=h(label($v))?></option><?php endforeach; ?></select></label><label class="check"><input type="checkbox" name="sin_vinculo" value="1" <?=$without?'checked':''?>> Sin titular o cargo</label><button>Filtrar</button></form>
<div class="panel tablewrap"><table><thead><tr><th>Tipo / nombre</th><th>Familia y nivel</th><th>Evidencia / vigencia</th><th>Vínculo</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><a href="?page=detalle&amp;tipo=<?=h($r['tipo'])?>&amp;id=<?=h($r['id'])?>"><strong><?=h($r['nombre'])?></strong></a><br><small><?=h($r['codigo'])?> · <?=h(ucfirst($r['tipo']))?></small> <?php if($r['simulada']): ?><span class="demo">Simulado</span><?php endif; ?></td><td><?=h($r['familia']?:'—')?> <br><small><?=h($r['nivel'])?></small></td><td><?= $r['estado_evidencia'] ? badge($r['estado_evidencia']) : '<span class="muted">Sin afirmaciones</span>'?><br><small><?=h($r['vigencia']?label($r['vigencia']):'—')?></small></td><td><?= (int)$r['vinculados'] ? 'Con vínculo' : ($r['tipo']==='cargo'?'Sin titular':'Sin cargo') ?></td></tr><?php endforeach; ?></tbody></table><?php if(!$rows): ?><p>Sin resultados para estos filtros; esto no demuestra inexistencia.</p><?php endif; ?></div>
<?php elseif($page==='detalle'):
 $type=$_GET['tipo']??''; $id=(int)($_GET['id']??0); if(!in_array($type,['cargo','persona','organizacion'],true)) { echo '<p>Tipo no válido.</p>'; } else {
 $subjects=query($db,"SELECT * FROM $type WHERE id=?",[$id]); if(!$subjects){echo '<p>Registro no encontrado.</p>';} else { $subject=$subjects[0]; $name=$subject['titulo_original']??$subject['nombre']??$subject['nombre_comercial']; $items=query($db,"SELECT a.*,f.titulo fuente,f.codigo fuente_codigo,f.enlace_documento,f.fecha_dato,f.fecha_consulta,f.simulada fuente_simulada FROM afirmacion a JOIN fuente f ON f.id=a.fuente_id WHERE a.{$type}_id=? ORDER BY a.cadena_id,a.version DESC",[$id]); ?>
<p class="eyebrow">P3 · DETALLE CON EVIDENCIA</p><h1><?=h($name)?></h1><p class="intro"><?=h($subject['codigo']??'Organización')?> <?php if(!empty($subject['simulada'])): ?><span class="demo">Simulado</span><?php endif; ?></p>
<?php if($type==='cargo'): ?><div class="panel metadata"><div><small>TÍTULO ORIGINAL · <?=h($subject['idioma'])?></small><p><?=h($subject['titulo_original'])?></p></div><div><small>TRADUCCIÓN</small><p><?=h($subject['traduccion']?:'No disponible')?></p></div></div><?php endif; ?>
<h2>Afirmaciones e historial</h2><?php foreach($items as $a): ?><article class="panel claim"><div class="row"><strong><?=h($a['atributo'])?></strong><span>Versión <?=h($a['version'])?> · <?=$a['historico']?'Histórica':'Actual'?></span></div><p><?=h($a['valor'])?></p><?=badge($a['estado_evidencia'])?> <span class="badge"><?=h(label($a['vigencia']))?></span><p class="source">Fuente: <?php if(!$a['fuente_simulada'] && preg_match('~^https?://~',$a['enlace_documento'])): ?><a href="<?=h($a['enlace_documento'])?>" target="_blank" rel="noopener noreferrer"><?=h($a['fuente'])?></a><?php else: ?><?=h($a['fuente'])?> <span class="demo">Simulada</span><?php endif; ?> · Dato: <?=h($a['fecha_dato']?:'No indicada')?> · Consulta: <?=h($a['fecha_consulta'])?></p><?php if(!$a['historico']): ?><a href="?page=afirmacion&amp;id=<?=h($a['id'])?>">Corregir afirmación →</a><?php endif; ?></article><?php endforeach; if(!$items): ?><p>Sin afirmaciones registradas.</p><?php endif; } }
 elseif($page==='afirmacion'):
 $id=(int)($_GET['id']??$_POST['original_id']??0); $existing=$id?query($db,'SELECT * FROM afirmacion WHERE id=? AND historico=0',[$id]):[]; $a=$existing[0]??null; $sources=query($db,'SELECT id,codigo,titulo,simulada FROM fuente ORDER BY id'); $subjects=[]; foreach(['organizacion','cargo','persona'] as $t){foreach(query($db,"SELECT * FROM $t ORDER BY id") as $x){$subjects[]=[$t,$x['id'],$x['titulo_original']??$x['nombre']??$x['nombre_comercial']];}} ?>
<p class="eyebrow">P4 · BASE DE EVIDENCIAS</p><h1><?=$a?'Corregir afirmación':'Registrar afirmación'?></h1><p class="intro"><?=$a?'La versión anterior se conservará en el historial.':'Una afirmación factual requiere una fuente registrada.'?></p>
<form method="post" class="panel formgrid"><input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>"><input type="hidden" name="action" value="afirmacion"><input type="hidden" name="original_id" value="<?=h($id)?>">
<?php if(!$a): ?><label>Tipo de sujeto<select name="tipo" required><option value="">Seleccione</option><option value="organizacion">Organización</option><option value="cargo">Cargo</option><option value="persona">Persona</option></select></label><label>ID del sujeto<input type="number" min="1" name="sujeto_id" required><small>Consulte los códigos en el directorio; use el ID indicado en su enlace.</small></label><?php endif; ?>
<label class="wide">Fuente *<select name="fuente_id" required><option value="">Seleccione una fuente</option><?php foreach($sources as $f): ?><option value="<?=h($f['id'])?>" <?=($a['fuente_id']??'')==$f['id']?'selected':''?>><?=h($f['codigo'].' · '.$f['titulo'].($f['simulada']?' · Simulada':''))?></option><?php endforeach; ?></select></label><label>Atributo *<input name="atributo" required value="<?=h($a['atributo']??'')?>"></label><label>Valor *<input name="valor" required value="<?=h($a['valor']??'')?>"></label>
<label>Estado de evidencia *<select name="estado" required><?php foreach($states as $v): ?><option value="<?=h($v)?>" <?=($a['estado_evidencia']??'pendiente_o_conflicto')===$v?'selected':''?>><?=h(label($v))?></option><?php endforeach; ?></select></label><label>Vigencia *<select name="vigencia" required><?php foreach($validity as $v): ?><option value="<?=h($v)?>" <?=($a['vigencia']??'vigencia_pendiente')===$v?'selected':''?>><?=h(label($v))?></option><?php endforeach; ?></select></label><div class="wide"><button>Guardar afirmación</button></div></form>
<?php else: ?><p>Página no encontrada.</p><?php endif; ?></main><footer class="wrap">PREVERIX · Prototipo académico · Las personas y cargos de demostración son ficticios.</footer></body></html>
