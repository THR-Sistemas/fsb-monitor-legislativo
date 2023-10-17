<?php
use modelo\relatorios\Quantitativos;
use modelo\Usuario;

include '../../../def.php';
try {
    Aut::filtraPerfil(
        Usuario::PERFIL_ADMIN,
        Usuario::PERFIL_MASTER,
        Usuario::PERFIL_CLIENTE,
        Usuario::PERFIL_FUNCIONARIO
    );
    $quantitativos = new Quantitativos(Aut::$codigo, $_GET['intervalo']);
    switch ($_GET['relatorio']) {
        case 'novos':
            $ret = $quantitativos->novos();
            break;
        case 'sancionados':
            $ret = $quantitativos->sancionadosPromulgados();
            break;
        case 'vetados':
            $ret = $quantitativos->vetados();
            break;
        case 'arquivados':
            $ret = $quantitativos->arquivados();
            break;
        case 'apresentados':
            $ret = $quantitativos->apresentados();
            break;
        case 'tramitados':
            $ret = $quantitativos->tramitados();
            break;
    }
    excelFromArray($ret, $_GET['relatorio'] . '.xlsx');
} catch (Throwable $e) {
    error_log($e);
    d($e);
}