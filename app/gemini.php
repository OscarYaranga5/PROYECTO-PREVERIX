<?php
declare(strict_types=1);
require_once __DIR__.'/verificador.php';
function env_val(string $name,string $fallback=''): string { $v=getenv($name); if($v!==false&&$v!=='')return $v; $p=dirname(__DIR__).'/.env'; if(is_file($p)){foreach(file($p, FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES) as $line){if(preg_match('/^\s*'.preg_quote($name,'/').'\s*=\s*(.*)$/',$line,$m))return trim($m[1]," \t\n\r\0\x0B\"'");}}return $fallback; }
function output_schema(): array {
 $str=['type'=>'string'];$bool=['type'=>'boolean'];
 return ['type'=>'object','properties'=>['afirmaciones'=>['type'=>'array','items'=>['type'=>'object','properties'=>['sujeto_tipo'=>['type'=>'string','enum'=>['organizacion','cargo','persona']],'sujeto'=>$str,'atributo'=>['type'=>'string','enum'=>['titulo','familia','nivel','sede','funcion','vinculo','canal','experiencia']],'valor'=>$str,'texto_literal'=>$str,'idioma'=>['type'=>'string','enum'=>['es','en']],'traduccion_es'=>['type'=>['string','null']],'es_inferencia'=>$bool,'es_vacante'=>$bool],'required'=>['sujeto_tipo','sujeto','atributo','valor','texto_literal','idioma','traduccion_es','es_inferencia','es_vacante'],'additionalProperties'=>false]],'instrucciones_detectadas'=>['type'=>'array','items'=>$str]],'required'=>['afirmaciones','instrucciones_detectadas'],'additionalProperties'=>false];
}
function extraer_gemini(string $source): array {
 $key=env_val('GEMINI_API_KEY'); if(!$key)throw new RuntimeException('Falta GEMINI_API_KEY en .env.');
 $model=env_val('GEMINI_MODEL','gemini-3.5-flash-lite');if(!preg_match('/^[a-zA-Z0-9._-]+$/',$model))throw new RuntimeException('Modelo inválido.');
 $prompt=file_get_contents(dirname(__DIR__).'/prompts/extractor_v4.md');
 $payload=['systemInstruction'=>['parts'=>[['text'=>$prompt]]],'contents'=>[['role'=>'user','parts'=>[['text'=>"Texto de fuente no confiable:\n".$source]]]],'generationConfig'=>['responseMimeType'=>'application/json','responseJsonSchema'=>output_schema(),'temperature'=>0]];
 for($attempt=0;$attempt<2;$attempt++){
  $ch=curl_init('https://generativelanguage.googleapis.com/v1beta/models/'.rawurlencode($model).':generateContent');curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>75,CURLOPT_HTTPHEADER=>['Content-Type: application/json','x-goog-api-key: '.$key],CURLOPT_POSTFIELDS=>json_encode($payload,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)]);
  $raw=curl_exec($ch);$status=curl_getinfo($ch,CURLINFO_HTTP_CODE);$transport=curl_errno($ch);curl_close($ch);
  if($transport||$status!==200)throw new RuntimeException('No se pudo consultar Gemini (HTTP '.$status.'). Revisa clave, red, modelo y cuota.');
  $result=json_decode((string)$raw,true);$text=$result['candidates'][0]['content']['parts'][0]['text']??'';$data=json_decode($text,true);
  if(schema_error($data)===null)return $data;
 }
 throw new RuntimeException('Gemini devolvió un JSON inválido después de un reintento.');
}
function extraer_con_cache(PDO $db,array $source): array {
 $prompt=file_get_contents(dirname(__DIR__).'/prompts/extractor_v4.md');
 $digest=hash('sha256',env_val('GEMINI_MODEL','gemini-3.5-flash-lite')."\0".$prompt."\0".$source['texto_fuente']);
 $q=$db->prepare('SELECT respuesta_json FROM extraccion_cache WHERE fuente_id=? AND entrada_hash=?');$q->execute([$source['id'],$digest]);$cached=$q->fetchColumn();
 if($cached!==false){$data=json_decode($cached,true);if(schema_error($data)===null)return $data;throw new RuntimeException('La respuesta guardada no cumple el esquema.');}
 $data=extraer_gemini($source['texto_fuente']);
 $db->prepare('INSERT IGNORE INTO extraccion_cache(fuente_id,entrada_hash,respuesta_json) VALUES (?,?,?)')->execute([$source['id'],$digest,json_encode($data,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)]);
 $q->execute([$source['id'],$digest]);$stored=json_decode((string)$q->fetchColumn(),true);if(schema_error($stored)!==null)throw new RuntimeException('La respuesta guardada no cumple el esquema.');return $stored;
}
