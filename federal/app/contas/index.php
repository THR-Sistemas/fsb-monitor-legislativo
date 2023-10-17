<?php
use templates\GaidoDev;
use modelo\{Conta, Usuario};

include '../../def.php';
try {
    Aut::filtraPerfilTrata(Usuario::PERFIL_MASTER);
    $contas = Conta::seleciona();
    $contas = array_map(function ($c) {
        $c['classe_ativa'] = $c['ativa'] ? 'check checked' : 'check';
        return $c;
    }, $contas);
    include "index.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}