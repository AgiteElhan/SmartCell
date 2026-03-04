<?php
spl_autoload_register(function ($class) {

    // PSR SimpleCache
    if (strpos($class, 'Psr\\SimpleCache') === 0) {
        $path = APPPATH . 'third_party/' . str_replace('\\', '/', $class) . '.php';
        if (file_exists($path)) {
            require_once $path;
        }
        return;
    }

    // PhpSpreadsheet
    if (strpos($class, 'PhpOffice\\PhpSpreadsheet') === 0) {
        $path = str_replace(
            'PhpOffice\\PhpSpreadsheet',
            APPPATH . 'third_party/PhpSpreadsheet/src/PhpSpreadsheet',
            $class
        );
        $path = str_replace('\\', '/', $path) . '.php';
        if (file_exists($path)) {
            require_once $path;
        }
    }
});
