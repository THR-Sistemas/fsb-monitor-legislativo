<?php
use modelo\Dou;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraLogadoTrata();
    $cruz = Dou::cruzamento($_GET['id']);
    $titulo = Dou::dia($cruz['data']) . ' ' . $cruz['secao'] . ' / Cruzamento';
    $idc = $_GET['id'];
    include "cruzamento.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}