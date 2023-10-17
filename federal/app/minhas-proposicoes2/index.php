<?php
use modelo\Proposicao;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraLogadoTrata();
    $stati = Proposicao::STATI;
    $temas = Proposicao::allTemas(Aut::$codigo);
    $ufs = Proposicao::ufs(Aut::$codigo);
    $muns = Proposicao::muns(Aut::$codigo);
    include "index.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}