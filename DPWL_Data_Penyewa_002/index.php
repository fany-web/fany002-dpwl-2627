<?php
session_start();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/config/autoload.php';

$url = trim($_GET['url'] ?? 'Penyewa_C002/index', '/');
$parts = $url === '' ? ['Penyewa_C002', 'index'] : explode('/', $url);
$controllerName = preg_replace('/[^A-Za-z0-9_]/', '', $parts[0] ?? 'Penyewa_C002');
$method = preg_replace('/[^A-Za-z0-9_]/', '', $parts[1] ?? 'index');
$params = array_slice($parts, 2);

if (!class_exists($controllerName)) {
    http_response_code(404);
    exit('Controller tidak ditemukan.');
}
$controller = new $controllerName();
if (!method_exists($controller, $method)) {
    http_response_code(404);
    exit('Method tidak ditemukan.');
}
call_user_func_array([$controller, $method], $params);
