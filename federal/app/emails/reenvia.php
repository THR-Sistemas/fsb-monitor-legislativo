<?php
use client\GmailClient;

include '../../def.php';
try {
    Aut::filtraLogado();
  // var_dump($_GET['id']);
    $client = new GmailClient();
    $res = $client->reenvia(Sistema::$app, Aut::usuario()->getNome() ?? 'anônimo', $_GET['id']);
    if ($res != "reenviado\n") {
        throw new Exception($res);
    }
    $ret = [];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);
