<?php
use modelo\TipoAto;
use templates\GaidoDev;

include '../../../def.php';
$tipos = [];
try {
    Aut::filtraLogadoTrata();
    $tipos = TipoAto::lista(Aut::$codConta);
    include "index.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}