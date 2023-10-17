<?php
use modelo\Comissao;

include '../../../def.php';
try {
    Aut::filtraLogadoTrata();
    $codigo = intval($_GET['codigo'] ?? null);
    $comissao = new Comissao($codigo);
    $comissao->exclui();
    $ret = [];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);