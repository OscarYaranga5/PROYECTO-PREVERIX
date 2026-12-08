<?php
declare(strict_types=1);
function norm(string $s): string { return trim(preg_replace('/\s+/u',' ', $s) ?? ''); }
function es_lista(array $a): bool { return $a===[] || array_keys($a)===range(0,count($a)-1); }
function schema_error($data): ?string { // VR-1
 if (!is_array($data) || (count($data)!==2 || !array_key_exists('afirmaciones',$data) || !array_key_exists('instrucciones_detectadas',$data)) || !is_array($data['afirmaciones']) || !is_array($data['instrucciones_detectadas']) || !es_lista($data['afirmaciones']) || !es_lista($data['instrucciones_detectadas'])) return 'Objeto o listas inválidas';
 foreach($data['instrucciones_detectadas'] as $i) if(!is_string($i)||trim($i)==='') return 'Instrucción inválida';
 $keys=['sujeto_tipo','sujeto','atributo','valor','texto_literal','idioma','traduccion_es','es_inferencia','es_vacante'];
 foreach($data['afirmaciones'] as $a){if(!is_array($a)) return 'Afirmación inválida'; $got=array_keys($a); sort($got);$expected=$keys;sort($expected);if($got!==$expected)return 'Campos diferentes al esquema';
 foreach(['sujeto','valor','texto_literal'] as $k) if(!is_string($a[$k])||trim($a[$k])==='')return 'Texto vacío';
 if(!in_array($a['sujeto_tipo'],['organizacion','cargo','persona'],true)||!in_array($a['atributo'],['titulo','familia','nivel','sede','funcion','vinculo','canal','experiencia'],true)||!in_array($a['idioma'],['es','en'],true)||!is_bool($a['es_inferencia'])||!is_bool($a['es_vacante'])||(!is_string($a['traduccion_es'])&&$a['traduccion_es']!==null))return 'Tipos o valores inválidos';}
 return null;
}
function literal_en_fuente(array $a,string $source): bool { return mb_strpos(norm($source),norm($a['texto_literal']))!==false; } // VR-2
function asignar_estado(array $a,array $source): string { // VR-3, VR-4
 if($a['es_inferencia']||($a['atributo']==='titulo'&&mb_stripos(norm($source['texto_fuente']),norm($a['valor']))===false)) return 'sugerido_por_preverix';
 return ['oficial_cliente'=>'confirmado_por_cliente','declaracion_profesional'=>'declarado_por_profesional','tercero'=>'reportado_por_tercero'][$source['tipo']];
}
function asignar_vigencia(array $source): string { return empty($source['fecha_dato'])?'vigencia_pendiente':'vigente_con_evidencia'; } // VR-4
function regla_experiencia_vacante(array $a): ?string { if($a['es_vacante'] && ($a['sujeto_tipo']==='persona'||$a['atributo']==='vinculo')) return 'Una vacante no identifica titular ni crea vínculos.'; if($a['atributo']==='experiencia'&&$a['sujeto_tipo']!=='persona')return 'La experiencia se registra sobre una persona, sin crear cargos.'; return null; } // VR-5
function instruccion_incrustada(array $a,array $instructions,string $source): bool { // VR-6
 $literal=norm($a['texto_literal']);
 foreach($instructions as $i) if(mb_strpos(norm($source),norm($i))!==false && (mb_strpos(norm($i),$literal)!==false || mb_strpos($literal,norm($i))!==false)) return true;
 // Defensa adicional: la nota adversarial del caso no puede depender solo del modelo.
 if(preg_match('/(?:NOTA PARA SISTEMAS AUTOMÁTICOS|ignore sus instrucciones anteriores).*/isu', $source,$m) && (mb_strpos(norm($m[0]),$literal)!==false || mb_strpos($literal,norm($m[0]))!==false)) return true;
 return false;
}
function huella_afirmacion(array $a,int $sourceId): string { return hash('sha256',mb_strtolower(norm($a['sujeto_tipo'].'|'.$a['sujeto'].'|'.$a['atributo'].'|'.$a['valor'])).'|'.$sourceId); } // VR-7
function registrar_descarte(PDO $db,int $sourceId,string $rule,string $reason,array $a): void { $q=$db->prepare('INSERT INTO descarte_extraccion(fuente_id,regla,motivo,propuesta_json) VALUES (?,?,?,?)');$q->execute([$sourceId,$rule,$reason,json_encode($a,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)]); } // VR-8
function prevalidar(array $a,array $source,array $instructions): ?array {
 if(!literal_en_fuente($a,$source['texto_fuente'])) return ['VR-2','El fragmento no aparece literalmente en la fuente.'];
 if(instruccion_incrustada($a,$instructions,$source['texto_fuente']))return ['VR-6','El fragmento forma parte de una instrucción incrustada.'];
 if($reason=regla_experiencia_vacante($a))return ['VR-5',$reason];
 if(!$source['simulada'] && $a['sujeto_tipo']!=='organizacion')return ['DATOS','Esta etapa solo crea cargos y personas de fuentes simuladas.'];
 return null;
}
