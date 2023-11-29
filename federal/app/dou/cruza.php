<?php
use modelo\Dou;
use modelo\Usuario;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraLogado();
    $termos = array_map(function ($t) {
        return trim($t);
    }, array_values(array_filter(explode("\n", $_POST['termos']), function ($t) {
        return trim($t) != "";
    })));
    $id = Dou::cruza($_POST['data'], $_POST['secao'], $termos);
    $ret = ['id' => $id];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);