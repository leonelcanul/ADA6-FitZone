<?php
require_once __DIR__.'/conexion.php';
ini_set('session.use_strict_mode','1');
session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off','samesite'=>'Lax','path'=>'/']);
session_start();
header('Cache-Control: no-store');
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function ir($url): void { header('Location: '.$url); exit; }
function privado(): void { if (empty($_SESSION['usuario'])) ir('login.php'); }
function token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf(): void { if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals(token(), (string)($_POST['csrf'] ?? ''))) { http_response_code(403); exit('Solicitud no válida.'); } }
function campo_token(): void { echo '<input type="hidden" name="csrf" value="'.h(token()).'">'; }
