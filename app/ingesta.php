<?php
declare(strict_types=1);
require_once __DIR__.'/verificador.php';
function runq(PDO $db,string $sql,array $params=[]): array { $q=$db->prepare($sql);$q->execute($params);return $q->fetchAll(PDO::FETCH_ASSOC); }
function codigo_demo(string $tipo,string $value): string {return 'DEMO-'.$tipo.'-'.strtoupper(substr(hash('sha256',mb_strtolower(norm($value))),0,12));}
function crear_cargo(PDO $db,string $title,string $lang,?string $translation): int {
 $code=codigo_demo('C',$title);$lower=mb_strtolower($title);
 $family=(str_contains($lower,'contrato')||str_contains($lower,'contract'))?'Contratos':((str_contains($lower,'compra')||str_contains($lower,'procurement'))?'Compras de bienes':((str_contains($lower,'almac')||str_contains($lower,'material'))?'Materiales y almacenes':'Sin clasificar'));
 $level=(str_contains($lower,'gerente')||str_contains($lower,'manager'))?'Gerencia':((str_contains($lower,'jefe')||str_contains($lower,'head')||str_contains($lower,'superintend'))?'Jefatura':'Profesional');
 $db->prepare("INSERT IGNORE INTO cargo(codigo,titulo_original,idioma,traduccion,familia,nivel,simulada) VALUES (?,?,?,?,?,?,1)")->execute([$code,$title,$lang,$translation,$family,$level]);return (int)runq($db,'SELECT id FROM cargo WHERE codigo=?',[$code])[0]['id'];
}
function crear_persona(PDO $db,string $name): int {
 if(!preg_match('/^DEMO\b/u',$name))throw new DomainException('El nombre simulado debe comenzar con DEMO.');
 $code=codigo_demo('P',$name);$db->prepare('INSERT IGNORE INTO persona(codigo,nombre,simulada) VALUES (?,?,1)')->execute([$code,$name]);return (int)runq($db,'SELECT id FROM persona WHERE codigo=?',[$code])[0]['id'];
}
function guardar_aceptada(PDO $db,array $a,array $source): array {
 $finger=huella_afirmacion($a,(int)$source['id']);$type=$a['sujeto_tipo'];
 if(runq($db,'SELECT huella FROM extraccion_huella WHERE huella=?',[$finger])) {
  // Un mismo dato no genera otra afirmación. Un vínculo explícito puede reconciliarse por separado.
  if($type==='persona' && $a['atributo']==='vinculo' && !$a['es_inferencia'] && !$a['es_vacante'] && $source['simulada'] && mb_stripos(norm($a['texto_literal']),norm($a['sujeto']))!==false && mb_stripos(norm($a['texto_literal']),norm($a['valor']))!==false){
   $db->beginTransaction();try{$pid=crear_persona($db,$a['sujeto']);$cid=crear_cargo($db,$a['valor'],$a['idioma'],$a['traduccion_es']);if(!runq($db,'SELECT id FROM vinculo WHERE persona_id=? AND cargo_id=?',[$pid,$cid]))$db->prepare('INSERT INTO vinculo(persona_id,organizacion_id,cargo_id) VALUES (?,1,?)')->execute([$pid,$cid]);$db->commit();}catch(Throwable $e){if($db->inTransaction())$db->rollBack();throw $e;}
  }
  return ['duplicado'=>true];
 }
 // No crear entidades personales ni cargos desde datos reales; no adivinar sujetos.
 if($type!=='organizacion' && mb_stripos(norm($source['texto_fuente']),norm($a['sujeto']))===false) throw new DomainException('El sujeto no aparece literalmente en la fuente.');
 $db->beginTransaction();
 try {
  $ids=['organizacion'=>null,'cargo'=>null,'persona'=>null];
  if($type==='organizacion'){ if(mb_stripos(norm($a['texto_literal']),norm($a['sujeto']))===false)throw new DomainException('El sujeto no aparece en el fragmento literal.'); $ids[$type]=1; }
  elseif($type==='persona')$ids[$type]=crear_persona($db,$a['sujeto']);
  else $ids[$type]=crear_cargo($db,$a['sujeto'],$a['idioma'],$a['atributo']==='titulo'?$a['traduccion_es']:null);
  // Un título actual literal puede representar el cargo de la persona. Experiencias nunca crean cargos.
  if($type==='persona'&&$a['atributo']==='titulo'&&!$a['es_inferencia']&&!$a['es_vacante']&&mb_stripos(norm($a['texto_literal']),norm($a['valor']))!==false&&mb_stripos(norm($a['texto_literal']),norm($a['sujeto']))!==false){
   $cid=crear_cargo($db,$a['valor'],$a['idioma'],$a['traduccion_es']);
   if(!runq($db,'SELECT id FROM vinculo WHERE persona_id=? AND cargo_id=?',[$ids['persona'],$cid]))$db->prepare('INSERT INTO vinculo(persona_id,organizacion_id,cargo_id) VALUES (?,1,?)')->execute([$ids['persona'],$cid]);
  }
  if($type==='persona'&&$a['atributo']==='vinculo'&&!$a['es_inferencia']&&!$a['es_vacante']&&mb_stripos(norm($a['texto_literal']),norm($a['valor']))!==false&&mb_stripos(norm($a['texto_literal']),norm($a['sujeto']))!==false){
   $cid=crear_cargo($db,$a['valor'],$a['idioma'],$a['traduccion_es']);
   if(!runq($db,'SELECT id FROM vinculo WHERE persona_id=? AND cargo_id=?',[$ids['persona'],$cid]))$db->prepare('INSERT INTO vinculo(persona_id,organizacion_id,cargo_id) VALUES (?,1,?)')->execute([$ids['persona'],$cid]);
  }
  $estado=asignar_estado($a,$source);$vigencia=asignar_vigencia($source);
  $q=$db->prepare('INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,organizacion_id,cargo_id,persona_id,sujeto_fuente,atributo,valor,fragmento_literal,estado_evidencia,vigencia) VALUES (?,1,0,?,?,?,?,?,?,?,?,?,?)');
  $q->execute([($source['simulada']?'DEMO-':'').substr($finger,0,$source['simulada']?31:36),$source['id'],$ids['organizacion'],$ids['cargo'],$ids['persona'],$a['sujeto'],$a['atributo'],$a['valor'],$a['texto_literal'],$estado,$vigencia]);
  $id=(int)$db->lastInsertId();$db->prepare('INSERT INTO extraccion_huella(huella,afirmacion_id) VALUES (?,?)')->execute([$finger,$id]);$db->commit();
  return ['duplicado'=>false,'id'=>$id,'estado'=>$estado,'vigencia'=>$vigencia];
 } catch(Throwable $e){if($db->inTransaction())$db->rollBack();throw $e;}
}
function verificar_y_guardar(PDO $db,array $output,array $source): array {
 $accepted=[];$rejected=[];$duplicates=0;
 foreach($output['afirmaciones'] as $a){
  // Corregir clasificación de una vacante solo cuando la fuente declara el título literalmente.
  if($a['es_vacante'] && $a['sujeto_tipo']==='organizacion' && in_array($a['atributo'],['sede','funcion'],true) && preg_match('/Vacante:\s*'.preg_quote($a['sujeto'],'/').'/iu',$source['texto_fuente'])) $a['sujeto_tipo']='cargo';
  $reason=prevalidar($a,$source,$output['instrucciones_detectadas']);
  if(!$reason){try{$result=guardar_aceptada($db,$a,$source);if($result['duplicado']){$duplicates++;continue;}$accepted[]=['afirmacion'=>$a]+$result;continue;}catch(DomainException $e){$reason=['DATOS',$e->getMessage()];}catch(PDOException $e){$reason=['BD','No se pudo registrar por una restricción de integridad.'];}}
  registrar_descarte($db,(int)$source['id'],$reason[0],$reason[1],$a);$rejected[]=['afirmacion'=>$a,'regla'=>$reason[0],'motivo'=>$reason[1]];
 }
 return ['aceptadas'=>$accepted,'descartadas'=>$rejected,'duplicadas'=>$duplicates,'instrucciones'=>$output['instrucciones_detectadas']];
}
