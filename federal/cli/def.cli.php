<?php
error_reporting(E_ALL);
define('RAIZ', str_replace('\\', '/', dirname(__DIR__)) . '/');
include RAIZ . 'core/funcoes.php';
spl_autoload_register('autoload');
spl_autoload_register('autoload_lib');
register_shutdown_function('fimCli');
define('SERVIDOR', gethostname());
cli();
Sistema::ini();
\bd\Redis::ini();
include RAIZ . 'core/MongoDB/functions.php';