<?php
require __DIR__.'/seguridad.php';require_once dirname(__DIR__).'/auditor.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}
$raw=file_get_contents('php://input',false,null,0,8193);if(strlen($raw)>8192){http_response_code(413);exit;}$body=json_decode($raw,true);$summary=$body['informe']??null;
if(!is_string($summary)||trim($summary)===''||mb_strlen($summary)>1000){http_response_code(400);echo json_encode(['error'=>'El informe debe tener entre 1 y 1000 caracteres.']);exit;}
try{$db=db_preverix();$db->prepare('INSERT INTO informe_auditoria(informe) VALUES (?)')->execute([$summary]);echo json_encode(['guardado'=>true,'id'=>(int)$db->lastInsertId()]);}catch(Throwable $e){http_response_code(500);echo json_encode(['error'=>'No se pudo guardar el informe.']);}
