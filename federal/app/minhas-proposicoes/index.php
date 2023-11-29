<?php
use modelo\Proposicao;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraLogadoTrata();
    $temas = Proposicao::allTemas(Aut::$codigo);
    $stati = Proposicao::allStati(Aut::$codigo);
    $ufs = Proposicao::ufs(Aut::$codigo);
    include "index.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}