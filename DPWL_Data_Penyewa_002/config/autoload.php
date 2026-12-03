<?php
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/../controller/',
        __DIR__ . '/../model/',
        __DIR__ . '/../core/'
    ];
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});
