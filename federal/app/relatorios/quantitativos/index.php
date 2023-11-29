<?php
use modelo\Usuario;
use templates\GaidoDev;

include '../../../def.php';
try {
    Aut::filtraPerfilTrata(
        Usuario::PERFIL_ADMIN,
        Usuario::PERFIL_MASTER,
        Usuario::PERFIL_CLIENTE,
        Usuario::PERFIL_FUNCIONARIO
    );
    $admin = in_array(Aut::$perfil, [Usuario::PERFIL_ADMIN, Usuario::PERFIL_MASTER]);
    include "index.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}