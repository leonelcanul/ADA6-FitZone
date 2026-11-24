<?php
require 'seguridad.php'; require 'vista.php';
if (!empty($_SESSION['usuario'])) ir('admin.php');
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 csrf();
 if (($_SESSION['espera'] ?? 0)>time()) $error='Espera unos segundos antes de intentar nuevamente.';
 else {
 $q=db()->prepare('SELECT id,nombre,password_hash FROM usuarios WHERE correo=?'); $q->execute([trim($_POST['correo']??'')]); $u=$q->fetch(PDO::FETCH_ASSOC);
 if ($u && password_verify($_POST['password']??'', $u['password_hash'])) { session_regenerate_id(true); $_SESSION=['usuario'=>$u['id'],'nombre'=>$u['nombre']]; ir('admin.php'); }
 $_SESSION['espera']=time()+3; $error='Correo o contraseña incorrectos.';
 }
}
inicio('Iniciar sesión'); ?>
<form class="contact-form narrow" method="post"><?php campo_token(); ?><p>Acceso exclusivo para administración.</p><?php if($error): ?><p class="error" role="alert"><?=h($error)?></p><?php endif; ?><div class="form-row"><label for="correo">Correo</label><input id="correo" name="correo" type="email" required autocomplete="username"></div><div class="form-row"><label for="password">Contraseña</label><input id="password" name="password" type="password" required autocomplete="current-password"></div><button class="button">Entrar</button></form>
<?php fin(); ?>
