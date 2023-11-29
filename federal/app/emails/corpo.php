<?php
use client\GmailClient;

include '../../def.php';
try {
    Aut::filtraLogado();
    $client = new GmailClient();
    $ret = $client->envio($_GET['id']);
} catch (Throwable $e) {
    error_log($e);
    echo $e->getMessage();
}
echo $ret['corpo'];