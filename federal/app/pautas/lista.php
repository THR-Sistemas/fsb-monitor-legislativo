<?php
use app\client\AgenteFederalClient;

include '../../def.php';
try {
    Aut::filtraLogado();
    $client = new AgenteFederalClient();
    $ret = $client->pautas($_GET['todas'] == '1');
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);