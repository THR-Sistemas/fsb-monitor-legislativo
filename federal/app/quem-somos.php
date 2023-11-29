<?php
use modelo\Usuario;
use templates\GaidoDev;

include '../def.php';
try {
    include "quem-somos.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}