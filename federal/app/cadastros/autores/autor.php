<?php
use modelo\Autor;
use modelo\Poder;
use templates\GaidoDev;

include '../../../def.php';
try {
    Aut::filtraLogadoTrata();
    $codigo = intval($_GET['codigo'] ?? null);

    $ufs = Autor::ufs(Aut::$codConta);
    $partidos = Autor::partidos(Aut::$codConta);
    $poderes = Poder::ALL;

    $nome = null;
    $nomeParlamentar = null;
    $poder = null;
    $uf = null;
    $municipio = null;
    $partido = null;
    if ($codigo) {
        $autor = new Autor($codigo);
        $nome = $autor->getNome();
        $nomeParlamentar = $autor->getNomeParlamentar();
        $poder = $autor->getPoder();
        $uf = $autor->getUf();
        $municipio = $autor->getMunicipio();
        $partido = $autor->getPartido();
    }
    include "autor.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}