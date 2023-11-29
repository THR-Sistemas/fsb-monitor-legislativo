<?php
use modelo\Tipo;
use modelo\Usuario;
use templates\GaidoDev;

include '../../../def.php';
$tipos = [];
try {
    Aut::filtraLogadoTrata();
    $tipos = Tipo::lista(Aut::$codConta);
    include "index.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}