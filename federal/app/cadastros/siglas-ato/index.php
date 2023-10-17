<?php
use templates\GaidoDev;

include '../../../def.php';
try {
    Aut::filtraLogadoTrata();
    include "index.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}