<?php
include '../def.php';
try {
    Aut::filtraPerfil(\modelo\Usuario::PERFIL_MASTER);
    $ret = ['erro' => false];
} catch (Throwable $e) {
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);