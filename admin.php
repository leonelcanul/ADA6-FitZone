<?php
require 'seguridad.php'; require 'vista.php'; privado();
$todos=db()->query('SELECT * FROM miembros ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
$planes=['Esencial','Más completo','Flexible'];
$estados=['Activo','Inactivo'];
$buscar=is_string($_GET['buscar']??null)?trim($_GET['buscar']):'';
$plan=in_array($_GET['plan']??'', $planes,true)?$_GET['plan']:'';
$estado=in_array($_GET['estado']??'', $estados,true)?$_GET['estado']:'';
$condiciones=[]; $parametros=[];
if($buscar!==''){
    $condiciones[]='(LOCATE(?, nombre)>0 OR LOCATE(?, correo)>0)';
    $parametros[]=$buscar; $parametros[]=$buscar;
}
if($plan!==''){ $condiciones[]='plan=?'; $parametros[]=$plan; }
if($estado!==''){ $condiciones[]='estado=?'; $parametros[]=$estado; }
$miembros=$todos;
if($condiciones){
    $consulta=db()->prepare('SELECT * FROM miembros WHERE '.implode(' AND ',$condiciones).' ORDER BY id DESC');
    $consulta->execute($parametros);
    $miembros=$consulta->fetchAll(PDO::FETCH_ASSOC);
}
$activos=count(array_filter($todos,fn($m)=>$m['estado']==='Activo'));
$mensaje=$_SESSION['mensaje']??''; unset($_SESSION['mensaje']);
inicio('Gestión de miembros'); ?>
<p>Bienvenido, <?=h($_SESSION['nombre'])?>.</p>
<div class="cards stats"><article class="card"><h3>Total</h3><strong><?=count($todos)?></strong></article><article class="card"><h3>Activos</h3><strong><?=$activos?></strong></article><article class="card"><h3>Inactivos</h3><strong><?=count($todos)-$activos?></strong></article></div>
<?php if($mensaje): ?><p class="notice" role="status"><?=h($mensaje)?></p><?php endif; ?>
<p><a class="button" href="miembro.php">+ Registrar miembro</a> <a class="text-link" href="password.php">Cambiar contraseña</a></p>
<form class="contact-form filtros" method="get" action="admin.php">
<div class="form-row"><label for="buscar">Buscar miembro</label><input id="buscar" name="buscar" type="search" maxlength="150" placeholder="Nombre o correo" value="<?=h($buscar)?>"></div>
<div class="form-row"><label for="plan">Plan</label><select id="plan" name="plan"><option value="">Todos</option><?php foreach($planes as $opcion): ?><option value="<?=h($opcion)?>" <?=$plan===$opcion?'selected':''?>><?=h($opcion)?></option><?php endforeach; ?></select></div>
<div class="form-row"><label for="estado">Estado</label><select id="estado" name="estado"><option value="">Todos</option><?php foreach($estados as $opcion): ?><option value="<?=h($opcion)?>" <?=$estado===$opcion?'selected':''?>><?=h($opcion)?></option><?php endforeach; ?></select></div>
<div class="filtro-acciones"><button class="button" type="submit">Buscar</button> <a class="text-link" href="admin.php">Limpiar filtros</a></div>
</form>
<p role="status">Mostrando <?=count($miembros)?> de <?=count($todos)?> miembros.</p>
<div class="table-wrap"><table><thead><tr><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Plan</th><th>Estado</th><th>Acciones</th></tr></thead><tbody><?php foreach($miembros as $m): ?><tr><td><?=h($m['nombre'])?></td><td><?=h($m['correo'])?></td><td><?=h($m['telefono'])?></td><td><?=h($m['plan'])?></td><td><?=h($m['estado'])?></td><td><a class="text-link" href="miembro.php?id=<?=$m['id']?>">Editar</a> <a class="danger-link" href="eliminar.php?id=<?=$m['id']?>">Eliminar</a></td></tr><?php endforeach; ?><?php if(!$miembros): ?><tr><td colspan="6">No se encontraron miembros con los criterios seleccionados.</td></tr><?php endif; ?></tbody></table></div>
<?php fin(); ?>
