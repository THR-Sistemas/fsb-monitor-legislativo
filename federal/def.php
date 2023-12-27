<?php
// die('Em manutenção. Retorno previsto: hoje às 15:40');

error_reporting(E_ALL);

define('RAIZ', str_replace('\\', '/', __DIR__) . '/');
include RAIZ . 'core/funcoes.php';

spl_autoload_register('autoload');
register_shutdown_function('fim');

// Define the server name (host without 'www.')
define('SERVIDOR', str_replace('www.', '', $_SERVER['HTTP_HOST']));

// Define the base URL of the site
define('SITE', $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . '/' . 
        trim(str_replace($_SERVER['DOCUMENT_ROOT'], '', RAIZ), '/') . '/');

Sistema::ini();

session_name(APP);
session_start();

bd\Redis::ini();
Aut::ini();

include RAIZ . 'core/MongoDB/functions.php';
