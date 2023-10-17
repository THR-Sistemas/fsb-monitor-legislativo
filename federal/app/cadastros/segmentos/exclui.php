<?php
use modelo\Segmento;

include '../../../def.php';
$tipos = [];
try {
    Aut::filtraLogado();
    $codigo = intval($_GET['codigo']);
    if(!$codigo){
        printJson([]);
        exit;
    }
    $segmento = new Segmento($codigo);
    Aut::filtraConta($segmento->getCodConta());
    $segmento->exclui();
    $ret = [];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);