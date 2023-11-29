<?php
use modelo\Ato;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraLogadoTrata();
    $ufs = Ato::ufs(Aut::$codigo);
    include "index.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}