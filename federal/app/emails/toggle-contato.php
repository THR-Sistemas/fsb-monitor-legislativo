<?php
use modelo\Contato;

include '../../def.php';
try {
    Aut::filtraLogado();
    $contato = new Contato($_POST['codigo']);
    $contato->alteraAtivo($_POST['ativo'] == '1');
    $ret = [];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);