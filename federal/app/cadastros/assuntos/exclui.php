<?php
use modelo\Assunto;

include '../../../def.php';
$tipos = [];
try {
    Aut::filtraLogado();
    $codigo = intval($_GET['codigo']);
    if(!$codigo){
        printJson([]);
        exit;
    }
    $assunto = new Assunto($codigo);
    Aut::filtraConta($assunto->getCodConta());
    $assunto->exclui();
    $ret = [];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);