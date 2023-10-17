<?php
use modelo\Tipo;

include '../../../def.php';
try {
    Aut::filtraLogado();
    $codigo = intval($_POST['codigo']);
    $tipo = new Tipo($codigo);
    if ($codigo) {
        Aut::filtraConta($tipo->getCodConta());
    } else {
        $tipo->setCodConta(Aut::$codConta);
    }
    $tipo->setNome($_POST['nome']);
    $tipo->setSigla($_POST['sigla']);
    $tipo->salva();
    $ret = ['id' => $tipo->getCodigo()];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);