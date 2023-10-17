<?php
use modelo\Usuario;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraLogadoTrata();
    include "contato.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}