<?php
use modelo\TipoMovimento;

include '../../../def.php';
$tipos = [];
try {
    Aut::filtraLogado();
    $codigo = intval($_GET['codigo']);
    if (!$codigo) {
        printJson([]);
        exit;
    }
    $tipoMovimento = new TipoMovimento($codigo);
    Aut::filtraConta($tipoMovimento->getCodConta());
    $tipoMovimento->exclui();
    $ret = [];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);