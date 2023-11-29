<?php
use modelo\Segmento;
use modelo\TipoMovimento;
use templates\GaidoDev;

include '../../../def.php';
$tipos = [];
try {
    Aut::filtraLogadoTrata();
    $tipos = TipoMovimento::lista(Aut::$codConta);
    include "index.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}