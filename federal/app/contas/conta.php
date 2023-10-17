<?php
use templates\GaidoDev;
use modelo\{Conta, Usuario};

include '../../def.php';
try {
    Aut::filtraPerfilTrata(Usuario::PERFIL_MASTER);
    $codigo = $_GET['codigo'] ?? null;
    $titulo = 'Nova conta';
    if ($codigo) {
        $titulo = 'Alterar conta';
    }
    $conta = new Conta($codigo);
    $nome = $conta->getNome();
    $ativa = $conta->getAtiva();
    include "conta.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}