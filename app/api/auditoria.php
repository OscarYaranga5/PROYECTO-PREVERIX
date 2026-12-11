<?php
require __DIR__.'/seguridad.php';require_once dirname(__DIR__).'/auditor.php';
if($_SERVER['REQUEST_METHOD']!=='GET'){http_response_code(405);exit;}
try{echo json_encode(auditoria(db_preverix()),JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);}catch(Throwable $e){http_response_code(500);echo json_encode(['error'=>'No se pudo ejecutar la auditoría.']);}
