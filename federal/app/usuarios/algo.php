<?php
include '../../def.php';
try {
    sleep(1);
    throw new Exception('deu ruim!');
    $ret = ['erro' => false];
} catch (Throwable $e) {
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);