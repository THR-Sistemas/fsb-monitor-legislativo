<?php
use modelo\SiglaAto;
use modelo\Uf;
use templates\GaidoDev;

include '../../../def.php';
try {
    Aut::filtraLogadoTrata();
    $ufs = Uf::siglas();

    $codigo = intval($_GET['codigo'] ?? null);

    $nome = null;
    $sigla = null;
    $uf = null;
    $municipio = null;

    if ($codigo) {
        $sa = new SiglaAto($codigo);
        $nome = $sa->nome;
        $sigla = $sa->sigla;
        $uf = $sa->uf;
        $municipio = $sa->municipio;
    }

    include "sigla-ato.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}