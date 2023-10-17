<?php
use modelo\Usuario;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraPerfilTrata(Usuario::PERFIL_CLIENTE);
    include "index.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}