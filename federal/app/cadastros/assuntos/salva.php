<?php
use modelo\Assunto;

include '../../../def.php';
try {
    Aut::filtraLogado();
    $codigo = intval($_POST['codigo']);
    $assunto = new Assunto($codigo);
    if ($codigo) {
        Aut::filtraConta($assunto->getCodConta());
    } else {
        $assunto->setCodConta(Aut::$codConta);
    }
    $assunto->setNome($_POST['nome']);
    $assunto->salva();
    $ret = ['id' => $assunto->getCodigo()];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);