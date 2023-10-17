<?php
use modelo\Assunto;
use modelo\Ato;
use modelo\Autor;
use modelo\Segmento;
use modelo\Setor;
use modelo\TipoAto;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraLogadoTrata();

    $codigo = intval($_GET['codigo'] ?? null);

    $ufs = Autor::ufs(Aut::$codConta);
    $tipos = TipoAto::lista(Aut::$codConta);
    $setores = Setor::ALL;
    $segmentos = Segmento::lista(Aut::$codConta);
    $assuntos = Assunto::lista(Aut::$codConta);

    $uf = null;
    $municipio = null;
    $sigla = null;
    $tipo = null;
    $numero = null;
    $ano = null;
    $ementa = null;
    $data = null;
    $dataDiario = null;
    $integra = null;
    $explicacao = null;
    $link = null;
    $titulo = 'Novo ato';
    $setoresSelecionados = [];
    if ($codigo) {
        $ato = new Ato($codigo);
        $uf = $ato->uf;
        $municipio = $ato->municipio;
        $sigla = $ato->sigla;
        $tipo = $ato->tipo;
        $numero = $ato->numero;
        $ano = $ato->ano;
        $ementa = $ato->ementa;
        $data = $ato->data;
        $dataDiario = $ato->dataDiario;
        $integra = $ato->integra;
        $explicacao = $ato->explicacao;
        $link = $ato->link;
        $titulo = strval($ato);
        $setoresSelecionados = $ato->setores();
        $segmentos = $ato->segmentos();
        $assuntos = $ato->assuntos();
    }
    include "ato.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}