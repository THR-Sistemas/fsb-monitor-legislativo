<?php
use modelo\Proposicao;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraLogado();
    $ret = Proposicao::municipios(Aut::$codigo, $_GET['uf']);
} catch (Throwable $e) {
    error_log($ret);
    $ret = ['erro' => true, 'mensagem', $e->getMessage()];
}
printJson($ret);