<?php
use modelo\Dou;
use templates\GaidoDev;

include '../../def.php';
try {
    $cruz = Dou::cruzamentoHash($_GET['h']);
    $dia = Dou::dia($cruz['data']);
    include "share.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}