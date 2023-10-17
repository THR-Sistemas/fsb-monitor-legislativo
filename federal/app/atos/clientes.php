<?php
use modelo\Ato;
use modelo\Usuario;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraPerfilTrata (Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $codigo = intval($_GET['codigo'] ?? null);
    $ato = new Ato($codigo);
    Aut::filtraContaTrata($ato->codConta);
    $clientes = $ato->clientes();
    include "clientes.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}