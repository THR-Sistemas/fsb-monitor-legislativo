<?php
use modelo\TipoAto;

include '../../../def.php';
$tipos = [];
try {
    Aut::filtraLogado();
    $codigo = intval($_GET['codigo']);
    if (!$codigo) {
        printJson([]);
        exit;
    }
    $tipo = new TipoAto($codigo);
    Aut::filtraConta($tipo->getCodConta());
    $tipo->exclui();
    $ret = [];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);