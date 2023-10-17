<?php
use modelo\Usuario;
use templates\GaidoDev;

include '../def.php';
try {
    include "noticias.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}