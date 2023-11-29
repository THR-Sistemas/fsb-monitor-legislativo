<?php
use modelo\Dou;
use modelo\Usuario;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraLogado();
    Dou::cruzamentoIncluiRes($_POST['idc'], $_POST['idr'], $_POST['incluido'] == 'true');
    $ret = [];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);