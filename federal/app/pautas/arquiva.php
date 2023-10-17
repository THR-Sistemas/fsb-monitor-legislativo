<?php
use app\client\AgenteFederalClient;

include '../../def.php';
try {
    Aut::filtraLogado();
    $client = new AgenteFederalClient();
    $client->pautaArquiva($_GET['id']);
    $ret = [];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);