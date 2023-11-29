<?php
use modelo\Usuario;
use templates\GaidoDev;

include '../../../def.php';
try {
    Aut::filtraPerfilTrata (Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $data = now()->sub(new DateInterval('P1D'))->format('Y-m-d');
    include "index.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}