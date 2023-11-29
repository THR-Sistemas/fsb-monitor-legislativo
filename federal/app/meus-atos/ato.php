<?php
use bd\Formatos;
use modelo\Ato;
use modelo\Usuario;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraLogadoTrata();
    $codigo = intval($_GET['codigo']);
    $ato = new Ato($codigo);
    $clienteAssociado = $ato->cliente(Aut::$codigo);
    $associado = $clienteAssociado['associado'] == 1;
    $classeAssociado = $associado ? '' : 'nao-associado';
    $ementa = $ato->ementa;
    $link = $ato->link;
    $data = Formatos::dataApp($ato->data);
    $dataDiario = Formatos::dataApp($ato->dataDiario);
    $integra = strip_tags($ato->integra, ['<br>', '<a>', '<div>']);
    $explicacao = strip_tags($ato->explicacao, ['<br>', '<a>', '<div>']);

    $segmentos = array_values(array_filter($ato->segmentos(), function ($s) {
        return $s['sel'];
    }));
    $rotuloSegmentos = 'Segmento';
    if (count($segmentos) > 1) {
        $rotuloSegmentos = 'Segmentos';
    }

    $assuntos = array_values(array_filter($ato->assuntos(), function ($a) {
        return $a['sel'];
    }));
    $rotuloAssuntos = 'Assunto';
    if (count($assuntos) > 1) {
        $rotuloAssuntos = 'Assuntos';
    }


    include "ato.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}