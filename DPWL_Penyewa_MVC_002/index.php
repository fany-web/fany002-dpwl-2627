<?php
require_once 'config/autoload.php';
require_once 'config/routes.php';
require_once 'config/config.php';
require_once 'helper/url_helper.php';

$url = $_GET['url'] ?? $route['default_controller'] . '/' . $route['default_method'];
$url = trim($url, '/');
$segment = explode('/', $url);

$controllerName = ucfirst($segment[0]);
$method         = $segment[1] ?? 'index';
$parameter      = $segment[2] ?? null;

$objController = new $controllerName();
if (method_exists($objController, $method)) {
    if ($parameter !== null) {
        $objController->$method($parameter);
    } else {
        $objController->$method();
    }
} else {
    echo "Method tidak ditemukan.";
}