<?php
spl_autoload_register(function ($namaclass) {
    $paths = [
        'controller/',
        'controller/c_master/',
        'model/',
        'model/m_master/',
        'config/',
        'core/'
    ];

    foreach ($paths as $path) {
        $file = $path . $namaclass . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});