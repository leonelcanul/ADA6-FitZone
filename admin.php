<?php
require 'seguridad.php'; require 'vista.php'; privado();
$miembros=db()->query('SELECT * FROM miembros ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
$activos=count(array_filter($miembros,fn($m)=>$m['estado']==='Activo'));
$mensaje=$_SESSION['mensaje']??''; unset($_SESSION['mensaje']);
inicio('Gestión de miembros'); ?>
<p>Bienvenido, <?=h($_SESSION['nombre'])?>.</p>
<div class="cards stats"><article class="card"><h3>Total</h3><strong><?=count($miembros)?></strong></article><article class="card"><h3>Activos</h3><strong><?=$activos?></strong></article><article class="card"><h3>Inactivos</h3><strong><?=count($miembros)-$activos?></strong></article></div>
<?php if($mensaje): ?><p class="notice" role="status"><?=h($mensaje)?></p><?php endif; ?>
<p><a class="button" href="miembro.php">+ Registrar miembro</a> <a class="text-link" href="password.php">Cambiar contraseña</a></p>
<div class="table-wrap"><table><thead><tr><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Plan</th><th>Estado</th><th>Acciones</th></tr></thead><tbody><?php foreach($miembros as $m): ?><tr><td><?=h($m['nombre'])?></td><td><?=h($m['correo'])?></td><td><?=h($m['telefono'])?></td><td><?=h($m['plan'])?></td><td><?=h($m['estado'])?></td><td><a class="text-link" href="miembro.php?id=<?=$m['id']?>">Editar</a> <a class="danger-link" href="eliminar.php?id=<?=$m['id']?>">Eliminar</a></td></tr><?php endforeach; ?><?php if(!$miembros): ?><tr><td colspan="6">No hay miembros registrados.</td></tr><?php endif; ?></tbody></table></div>
<?php fin(); ?>
