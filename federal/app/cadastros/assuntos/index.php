<?php
use modelo\Assunto;
use templates\GaidoDev;

include '../../../def.php';
$tipos = [];
try {
    Aut::filtraLogadoTrata();
    $assuntos = Assunto::lista(Aut::$codConta);
    include "index.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}