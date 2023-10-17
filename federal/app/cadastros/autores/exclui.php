<?php

use modelo\Autor;

include '../../../def.php';
try {
    Aut::filtraLogado();
    $codigo = intval($_GET['codigo']);
    $autor = new Autor($codigo);
    Aut::filtraConta($autor->getCodConta());
    $autor->exclui();
    $ret = [];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);