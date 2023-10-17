<?php
use modelo\SiglaAto;

include '../../../def.php';
try {
    Aut::filtraLogado();
    $ret = SiglaAto::lista(Aut::$codConta, $_GET['search']);
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);