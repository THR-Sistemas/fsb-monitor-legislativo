<?php
use modelo\Municipio;

include '../../def.php';
try {
    $ret = Municipio::find($_GET['search']);
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);