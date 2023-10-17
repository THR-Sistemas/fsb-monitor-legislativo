<?php
use modelo\Tramitacao;

include '../../def.php';
try {
    $ret = Tramitacao::descricoesFrequentes($_GET['uf'], $_GET['municipio']);
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $mensagem];
}
printJson($ret);