<?php
require_once dirname(__DIR__).'/gemini.php';
header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store');
$token=env_val('PREVERIX_N8N_TOKEN');$auth=$_SERVER['HTTP_AUTHORIZATION']??'';
if(!in_array($_SERVER['REMOTE_ADDR']??'',['127.0.0.1','::1'],true)||!$token||!hash_equals('Bearer '.$token,$auth)){http_response_code(403);echo json_encode(['error'=>'Acceso no autorizado']);exit;}
