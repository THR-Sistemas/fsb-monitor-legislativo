<?php
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraLogadoTrata();
    $usuario = Aut::usuario();
    include "conta-usuario.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}