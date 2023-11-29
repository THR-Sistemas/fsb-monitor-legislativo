<?php
use modelo\Autor;
use modelo\Comissao;
use templates\GaidoDev;

include '../../../def.php';
try {
    Aut::filtraLogadoTrata();
    $ufs = Autor::ufs(Aut::$codConta);
    $codigo = intval($_GET['codigo'] ?? null);
    $nome = null;
    $sigla = null;
    $uf = null;
    $municipio = null;
    if ($codigo) {
        $comissao = new Comissao($codigo);
        $nome = $comissao->getNome();
        $sigla = $comissao->getSigla();
        $uf = $comissao->getUf();
        $municipio = $comissao->getMunicipio();
    }
    include "comissao.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}