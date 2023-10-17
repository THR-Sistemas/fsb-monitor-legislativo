<?php
use modelo\Proposicao;
use modelo\Tema;
use templates\GaidoDev;

include '../../def.php';
try {
    ini_set('memory_limit', -1);
    Aut::filtraLogado();
    $temas = [];
    if ($_GET['temas']) {
        $temas = explode(',', $_GET['temas']);
    }
    $temas = Tema::TemasPorCods($temas);
    $ret = Proposicao::find(
        Aut::$codigo,
        $_GET['search'],
        $_GET['status'],
        $temas,
        $_GET['uf'],
        $_GET['municipio'],
        false,
        24 * 7,
    );
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem', $e->getMessage()];
}
printJson($ret);