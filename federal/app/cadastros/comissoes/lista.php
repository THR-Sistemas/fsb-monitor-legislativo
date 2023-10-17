<?php
use modelo\Autor;
use modelo\Comissao;

include '../../../def.php';
try {
    Aut::filtraLogado();
    $ret = Comissao::lista(Aut::$codConta, $_GET['search']);
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);