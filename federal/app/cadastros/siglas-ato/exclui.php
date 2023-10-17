<?php
use modelo\SiglaAto;

include '../../../def.php';
try {
    $codigo = intval($_POST['codigo']);
    $sa = new SiglaAto($codigo);
    Aut::filtraConta($sa->codConta);
    $sa->exclui();
    $ret = [];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);