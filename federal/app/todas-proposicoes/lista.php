<?php
use modelo\Proposicao;

include '../../def.php';
try {
    Aut::filtraLogado();
    if (
        $_GET['search'] === '' &&
        $_GET['status'] === '' &&
        $_GET['uf'] === '' &&
        $_GET['municipio'] === '') {
        $ret = [];
    } else {
        $ret = Proposicao::lista(Aut::$codConta, $_GET['search'], $_GET['uf'], $_GET['municipio'], $_GET['status']);
    }
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);