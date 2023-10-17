<?php
use modelo\Proposicao;

include '../../def.php';
try {
    Aut::filtraLogado();
    $impacto = $_GET['impacto'] !== '' ? intval($_GET['impacto']): null;
    $search = $_GET['search'] ?: null;
    $status = $_GET['status'] ?: null;
    $temas = array_values(array_filter(explode(',', $_GET['temas']), function ($t) {
        if($t === '0'){
            return true;
        }
        return $t;
    }));
    $uf = $_GET['uf'] ?: null;
    $municipio = $_GET['municipio'] ?: null;
    if ($municipio) {
        [$municipio, $uf] = explode(' - ', $municipio);
    }
    $ret = Proposicao::load(Aut::$codigo, false, $impacto, $search, $status, $temas, $uf, $municipio);
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => $e->getMessage()];
}
printJson($ret);