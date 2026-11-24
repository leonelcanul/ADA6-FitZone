<?php
require 'seguridad.php'; require 'vista.php'; privado();
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT); if(!$id || $id<1){http_response_code(400);exit('ID inválido');}
$q=db()->prepare('SELECT nombre FROM miembros WHERE id=?');$q->execute([$id]);$m=$q->fetch(PDO::FETCH_ASSOC);if(!$m){http_response_code(404);exit('Miembro no encontrado');}
if($_SERVER['REQUEST_METHOD']==='POST'){csrf();$q=db()->prepare('DELETE FROM miembros WHERE id=?');$q->execute([$id]);$_SESSION['mensaje']='Miembro eliminado.';ir('admin.php');}
inicio('Eliminar miembro'); ?>
<form class="contact-form narrow" method="post"><?php campo_token(); ?><p>¿Deseas eliminar a <strong><?=h($m['nombre'])?></strong>? Esta acción no se puede deshacer.</p><button class="button danger">Eliminar definitivamente</button> <a href="admin.php">Cancelar</a></form><?php fin(); ?>
