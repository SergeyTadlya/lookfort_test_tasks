<?php

// load custom functions
if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/functions.php'))
    require_once($_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/functions.php');

// load events
loadCatalog($_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/events');

// load classes
loadCatalog($_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/classes');
