<?php
/**
 * Simple autoloader (pre-PSR era, 2011).
 * Maps a class name onto lib/<name>.php.
 */
spl_autoload_register(function ($class) {
    $file = WEBPANEL_ROOT . '/lib/' . $class . '.php';
    if (is_file($file)) {
        require $file;
    }
});
