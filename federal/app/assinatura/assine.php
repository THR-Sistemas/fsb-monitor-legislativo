<?php
use bd\Formatos;
use modelo\Assinatura;
use modelo\Usuario;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraPerfilTrata(Usuario::PERFIL_PRESTADOR);
    if (Aut::usuario()->getStatus() == Usuario::STATUS_PROVISORIO) {
        header('Location: ../usuarios2/registrar.php?from=assine');
        exit;
    }
    $pendente = Assinatura::pendente(Aut::$codigo, Aut::$codConta);
    if ($pendente) {
        header('Location: cobranca.php');
        exit;
    }
    $valores = json_encode(Assinatura::VALORES);
    $ultimoDia = Assinatura::ultimoDia(Aut::$codigo, Aut::$codConta);
    $ultimoDiaH = Formatos::dataApp($ultimoDia);
    $titulo = 'Assine';
    if($ultimoDia){
        $titulo = "Estenda a partir de $ultimoDiaH";
    }
    $from = $_GET['from'] ?? null;
    include "assine.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}