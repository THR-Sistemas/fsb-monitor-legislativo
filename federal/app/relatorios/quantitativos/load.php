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
    $ret = [
        'novos' => $quantitativos->novos(),
        'sancionados' => $quantitativos->sancionadosPromulgados(),
        'vetados' => $quantitativos->vetados(),
        'arquivados' => $quantitativos->arquivados(),
        'apresentados' => $quantitativos->apresentados(),
        'tramitados' => $quantitativos->tramitados(),
    ];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);