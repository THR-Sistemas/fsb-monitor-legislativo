<?php
use modelo\Dou;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraLogadoTrata();
    $data = $_GET['data'];
    $dataInversa = implode('-', array_reverse(explode('-', $data)));
    $secao = $_GET['secao'];
    $dia = Dou::dia($_GET['data']);
    $titulo = $dia . ' ' . $secao;
    $termos = <<< TERMOS
gestão de riscos
risco de crédito
risco de liquidez
risco operacional
open banking
proteção de dados
compartilhamento
armazenamento
tratamento
credenciador
credenciamento
maquininha
lc 175/2020
175/2020
administração de cartões
comercialização de maquininhas
aluguel de maquininhas
pagamentos instantâneos
spi
pix
TERMOS;


    include "dou.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}