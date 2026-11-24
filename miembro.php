<?php
require 'seguridad.php'; require 'vista.php'; privado();
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT); if(isset($_GET['id']) && (!$id || $id<1)){http_response_code(400);exit('ID inválido');}
$planes=['Esencial','Más completo','Flexible']; $estados=['Activo','Inactivo'];
$m=['nombre'=>'','correo'=>'','telefono'=>'','plan'=>'Esencial','estado'=>'Activo']; $error='';
if($id){$q=db()->prepare('SELECT * FROM miembros WHERE id=?');$q->execute([$id]);$m=$q->fetch(PDO::FETCH_ASSOC);if(!$m){http_response_code(404);exit('Miembro no encontrado');}}
if($_SERVER['REQUEST_METHOD']==='POST'){
 csrf(); foreach(['nombre','correo','telefono','plan','estado'] as $k) $m[$k]=trim($_POST[$k]??'');
 if($m['nombre']==='' || strlen($m['nombre'])>100 || !filter_var($m['correo'],FILTER_VALIDATE_EMAIL) || strlen($m['correo'])>150 || strlen($m['telefono'])>25 || !in_array($m['plan'],$planes,true) || !in_array($m['estado'],$estados,true)) $error='Revisa los datos ingresados.';
 else { $v=[$m['nombre'],$m['correo'],$m['telefono'],$m['plan'],$m['estado']]; try { if($id){$v[]=$id;$q=db()->prepare('UPDATE miembros SET nombre=?,correo=?,telefono=?,plan=?,estado=? WHERE id=?');}else{$q=db()->prepare('INSERT INTO miembros(nombre,correo,telefono,plan,estado) VALUES(?,?,?,?,?)');} $q->execute($v); $_SESSION['mensaje']=$id?'Miembro actualizado.':'Miembro registrado.'; ir('admin.php'); } catch(PDOException $e){$error='No se pudo guardar. Verifica que el correo no esté registrado.';} }
}
inicio($id?'Editar miembro':'Registrar miembro'); ?>
<form class="contact-form narrow" method="post"><?php campo_token(); ?><?php if($error): ?><p class="error" role="alert"><?=h($error)?></p><?php endif; ?><?php foreach(['nombre'=>'Nombre completo','correo'=>'Correo electrónico','telefono'=>'Teléfono'] as $k=>$label): ?><div class="form-row"><label for="<?=$k?>"><?=$label?></label><input id="<?=$k?>" name="<?=$k?>" type="<?=$k==='correo'?'email':($k==='telefono'?'tel':'text')?>" maxlength="<?=$k==='correo'?150:($k==='telefono'?25:100)?>" value="<?=h($m[$k])?>" <?=$k!=='telefono'?'required':''?>></div><?php endforeach; ?><?php foreach(['plan'=>$planes,'estado'=>$estados] as $k=>$opciones): ?><div class="form-row"><label for="<?=$k?>"><?=ucfirst($k)?></label><select id="<?=$k?>" name="<?=$k?>"><?php foreach($opciones as $o): ?><option <?=$m[$k]===$o?'selected':''?>><?=h($o)?></option><?php endforeach; ?></select></div><?php endforeach; ?><button class="button">Guardar</button> <a href="admin.php">Cancelar</a></form>
<?php fin(); ?>
