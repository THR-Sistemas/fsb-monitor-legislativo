<?php
use modelo\Segmento;
use templates\GaidoDev;

include '../../../def.php';
$tipos = [];
try {
    Aut::filtraLogadoTrata();
    $segmentos = Segmento::lista(Aut::$codConta);
    include "index.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}