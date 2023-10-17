<?php
use modelo\Ato;

include '../../def.php';
try {
    if (!Aut::logado()) {
        throw new Exception('não logado');
    }
    $ret = Ato::find(Aut::$codigo, $_GET['search'], $_GET['uf'], $_GET['municipio'], 48);
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);