<?php
//die('Em manutenção. Retorno previsto: hoje às 15:40');
error_reporting(E_ALL);
define('RAIZ', str_replace('\\', '/', __DIR__) . '/');
include RAIZ . 'core/funcoes.php';
spl_autoload_register('autoload');
register_shutdown_function('fim');
define('SERVIDOR', str_replace('www.', '', $_SERVER['HTTP_HOST']));
define('SITE', $_SERVER['REQUEST_SCHEME'] . '://' . str_replace('//', '/',
        $_SERVER['HTTP_HOST'] . '/' . str_replace([$_SERVER['DOCUMENT_ROOT'], '/'], '', RAIZ) . '/'));
Sistema::ini();
session_name(APP);
session_start();
bd\Redis::ini();
Aut::ini();
include RAIZ . 'core/MongoDB/functions.php';