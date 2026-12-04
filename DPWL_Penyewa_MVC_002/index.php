<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/model/Penyewa_M002.php';
require_once __DIR__ . '/controller/Penyewa_C002.php';

$url = $_GET['url'] ?? 'penyewa/index';
$parts = explode('/', trim($url, '/'));
$controller = $parts[0] ?? 'penyewa';
$method = $parts[1] ?? 'index';
$id = isset($parts[2]) ? (int)$parts[2] : null;

if ($controller !== 'penyewa') {
    http_response_code(404);
    exit('Halaman tidak ditemukan');
}
$app = new Penyewa_C002();
if (!method_exists($app, $method) || str_starts_with($method, '_')) {
    http_response_code(404);
    exit('Halaman tidak ditemukan');
}
$id === null ? $app->$method() : $app->$method($id);
