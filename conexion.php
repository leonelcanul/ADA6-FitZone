<?php
function db(): PDO {
    static $pdo;
    if (!$pdo) {
        $c = require __DIR__.'/config.php';
        try { $pdo = new PDO('mysql:host='.$c['host'].';dbname='.$c['database'].';charset=utf8mb4', $c['user'], $c['password'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES=>false]); }
        catch (PDOException $e) { http_response_code(503); exit('No se pudo conectar a la base de datos. Revisa config.php y la importación del SQL.'); }
    }
    return $pdo;
}
