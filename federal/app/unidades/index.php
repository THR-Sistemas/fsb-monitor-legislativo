<?php
use templates\GaidoDev;
use modelo\Usuario;

include '../../def.php';
try {
    Aut::filtraPerfilTrata(Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN);
    $unidades = modelo\Unidade::seleciona(Aut::$codConta, true);
    include "index.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}