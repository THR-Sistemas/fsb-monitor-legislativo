<?php
use modelo\Proposicao;
use modelo\Usuario;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraPerfilTrata (Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN);
    $codigo = intval($_GET['codigo'] ?? null);
    $proposicao = new Proposicao($codigo);
    Aut::filtraContaTrata($proposicao->getCodConta());
    $clientes = $proposicao->clientes();
    include "clientes.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}