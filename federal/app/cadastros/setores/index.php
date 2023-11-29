<?php
use modelo\Setor;
use templates\GaidoDev;

include '../../../def.php';
try {
    Aut::filtraLogadoTrata();
    $setores = Setor::ALL;
    include "index.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}