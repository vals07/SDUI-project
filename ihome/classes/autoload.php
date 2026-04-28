<?php

spl_autoload_register(static function ($class) {
    $paths = [
        __DIR__ . '/modules/'. str_replace("\\", '/', $class) . '.php',
    ];
    foreach($paths as $path){
        if (file_exists($path)) {
            require_once $path;
        }
    }
});
