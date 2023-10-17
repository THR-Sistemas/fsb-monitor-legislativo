<?php
use templates\GaidoDev;

include '../../def.php';
try {
    include "index.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}