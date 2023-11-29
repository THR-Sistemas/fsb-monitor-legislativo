<?php
use modelo\Proposicao;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraLogadoTrata();
    $stati = Proposicao::allStati(0);
    $ufs = Proposicao::ufs(0);
    include "index.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}