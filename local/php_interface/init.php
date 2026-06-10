<?php

// load custom functions
if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/functions.php'))
    require_once($_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/functions.php');

// load events
if (
    file_exists($_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/events') &&
    is_dir($_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/events')
) {
    $directory = new RecursiveDirectoryIterator($_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/events');
    $iterator = new RecursiveIteratorIterator($directory);
    foreach ($iterator as $entry) {
        if ($entry->isFile())
            require_once $entry->getPathname();
    }
}
