<?php
use client\GmailClient;

include '../../def.php';
try {
    Aut::filtraLogado();
    $client = new GmailClient();
    $ret = $client->enviosShort(Sistema::$app, '', '', $_GET['search'], 1000);
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);