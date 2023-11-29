<?php
use modelo\Usuario;
use templates\GaidoDev;

include '../def.php';
try {
    $erro = Aut::tokenUse($_GET['token'] ?? null);
    if ($erro) {
        throw new Exception('link de acesso inválido');
    }
    Aut::filtraLogadoTrata();
    include "index.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}