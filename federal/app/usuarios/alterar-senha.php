<?php
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraLogadoTrata();
    include "alterar-senha.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}