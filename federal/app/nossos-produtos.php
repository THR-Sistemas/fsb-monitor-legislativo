<?php
use modelo\Usuario;
use templates\GaidoDev;

include '../def.php';
try {
    include "nossos-produtos.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}