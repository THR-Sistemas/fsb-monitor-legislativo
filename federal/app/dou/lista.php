<?php
use modelo\Dou;

include '../../def.php';
try {
    Aut::filtraLogado();
    $ret = Dou::lista();
} catch (Throwable $e) {
    error_log($r);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);