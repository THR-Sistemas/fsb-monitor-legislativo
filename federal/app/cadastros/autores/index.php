<?php
use modelo\Autor;
use templates\GaidoDev;

include '../../../def.php';
try {
    Aut::filtraLogadoTrata();
    $count = Autor::count(Aut::$codConta);
    $registros = "$count autores cadastrados";
    include "index.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}