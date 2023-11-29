<?php
use templates\GaidoDev;

include '../def.php';
try {
    include "fale-conosco.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}