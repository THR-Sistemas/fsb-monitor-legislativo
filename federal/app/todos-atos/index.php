<?php
use modelo\Ato;
use modelo\Usuario;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraLogadoTrata();
    $ufs = Ato::ufs(0);
    include "index.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}