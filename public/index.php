<?php
// Front controller simple
session_start();
require_once __DIR__ . "/../app/bootstrap.php";

// Router mínimo: ?url=controller/action/params
$url = $_GET['url'] ?? '';
$url = trim($url, '/');
$parts = $url === '' ? [] : explode('/', $url);

$controller = $parts[0] ?? 'book';
$action = $parts[1] ?? 'index';
$params = array_slice($parts, 2);

$controllerClass = ucfirst($controller) . 'Controller';
$controllerFile = __DIR__ . "/../app/controllers/{$controllerClass}.php";

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $ctrl = new $controllerClass();
    if (method_exists($ctrl, $action)) {
        call_user_func_array([$ctrl, $action], $params);
    } else {
        echo 'Acción no encontrada: ' . htmlspecialchars($action);
    }
} else {
    echo 'Controlador no encontrado: ' . htmlspecialchars($controller);
}
