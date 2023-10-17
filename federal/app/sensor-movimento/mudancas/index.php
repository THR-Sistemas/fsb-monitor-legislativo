<?php
use modelo\Usuario;
use templates\GaidoDev;

include '../../../def.php';
try {
    Aut::filtraPerfilTrata(Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    include "index.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}