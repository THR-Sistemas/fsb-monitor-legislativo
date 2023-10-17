<?php
use modelo\Ato;

include '../../def.php';
try {
    if (!Aut::logado()) {
        throw new Exception('não logado');
    }
    $search = $_GET['search'];
    $uf = $_GET['uf'];
    $municipio = $_GET['municipio'];
    if (!$search && !$uf && !$municipio) {
        $ret = [];
    } else {
        $ret = Ato::lista(Aut::$codConta, $search, $uf, $municipio, false);
    }
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);