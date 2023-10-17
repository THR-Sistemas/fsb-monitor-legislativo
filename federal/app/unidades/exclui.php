<?php
include '../../def.php';
try {
    Aut::filtraPerfil('MASTER', 'ADMIN');
    $unidade = new modelo\Unidade($_GET['codigo']);
    Aut::filtraConta($unidade->getCodConta());
    $unidade->exclui();
    $ret = ['erro' => false];
} catch (Exception $e) {
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);
