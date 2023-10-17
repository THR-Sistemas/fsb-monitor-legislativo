<?php
use modelo\Segmento;

include '../../../def.php';
try {
    Aut::filtraLogado();
    $codigo = intval($_POST['codigo']);
    $segmento = new Segmento($codigo);
    if ($codigo) {
        Aut::filtraConta($segmento->getCodConta());
    } else {
        $segmento->setCodConta(Aut::$codConta);
    }
    $segmento->setNome($_POST['nome']);
    $segmento->salva();
    $ret = ['id' => $segmento->getCodigo()];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);