<?php
use modelo\SiglaAto;

include '../../../def.php';
try {
    $codigo = intval($_POST['codigo']);
    $sa = new SiglaAto($codigo);
    if ($codigo) {
        Aut::filtraConta($sa->codConta);
    } else {
        $sa->codConta = Aut::$codConta;
    }
    $sa->nome = $_POST['nome'];
    $sa->sigla = $_POST['sigla'];
    $sa->uf = $_POST['uf'];
    $sa->municipio = $_POST['municipio'];
    $sa->salva();
    $ret = ['id' => $sa->codigo];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);