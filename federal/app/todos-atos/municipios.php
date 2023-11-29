<?php
use modelo\Ato;

include '../../def.php';
try {
    Aut::filtraLogado();
    $ret = Ato::municipios(0, $_GET['uf']);
} catch (Throwable $e) {
    error_log($ret);
    $ret = ['erro' => true, 'mensagem', $e->getMessage()];
}
printJson($ret);