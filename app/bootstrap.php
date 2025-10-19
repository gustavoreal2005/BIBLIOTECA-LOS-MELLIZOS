<?php
require_once __DIR__ . '/config/config.php';
if(session_status() === PHP_SESSION_NONE) session_start();


// Autoload simple
spl_autoload_register(function($class){
    $paths = [__DIR__ . '/models/', __DIR__ . '/controllers/'];
    foreach($paths as $p){
        $f = $p . $class . '.php';
        if (file_exists($f)) include_once $f;
    }
});

// Database connection helper
function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $cfg = include __DIR__ . '/config/database.php';
    $dsn = "mysql:host={$cfg['host']};dbname={$cfg['dbname']};charset={$cfg['charset']}";
    $pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    return $pdo;
}
