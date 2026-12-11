<?php
require __DIR__.'/../app/auditor.php';
$db=new PDO('mysql:host=127.0.0.1;dbname=preverix_test_motor5;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
function checkx($ok,$msg){if(!$ok)throw new RuntimeException($msg);echo "OK: $msg\n";}
$db->beginTransaction();try{
 $initial=auditoria($db);checkx(count($initial['celdas'])===9,'nueve celdas');
 $cells=$initial['celdas'];$antes=[];foreach($cells as $celda)$antes[$celda['id']]=$celda['estado'];$q=$db->prepare("INSERT INTO cargo(codigo,titulo_original,idioma,familia,nivel,simulada) VALUES (?,?,'es',?,?,1)");$claim=$db->prepare("INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,cargo_id,atributo,valor,estado_evidencia,vigencia) VALUES (?,1,0,4,?,'funcion','Evidencia simulada','confirmado_por_cliente','vigente_con_evidencia')");
 foreach($cells as $cell){$id=$cell['id'];$q->execute(['DEMO-TEST-'.$id,'Cargo temporal '.$id,$cell['familia'],$cell['nivel']]);$cargo=(int)$db->lastInsertId();$claim->execute(['DEMO-TEST-'.$id,$cargo]);}
 $after=auditoria($db);$cambio=false;foreach($after['celdas'] as $celda)if(($antes[$celda['id']]??'')!=='evidencia_cliente'&&$celda['estado']==='evidencia_cliente')$cambio=true;checkx($cambio,'una celda cambió al agregar evidencia confirmada');checkx(count($after['vacios'])===0,'todas las celdas con evidencia');checkx($after['mensaje']==='Sin vacíos detectados en las fuentes registradas; esto no prueba que no existan otros cargos.','frase obligatoria');
}finally{$db->rollBack();}
