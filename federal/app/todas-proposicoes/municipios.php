<?php
use modelo\Proposicao;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraLogado();
    $ret = Proposicao::municipios(0, $_GET['uf']);
} catch (Throwable $e) {
    error_log($ret);
    $ret = ['erro' => true, 'mensagem', $e->getMessage()];
}
printJson($ret);