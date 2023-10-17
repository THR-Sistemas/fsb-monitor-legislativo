<?php
use modelo\Usuario;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraLogadoTrata();
    if (Aut::provisorio()) {
        header('Location: registrar.php');
        exit;
    }
    $usuario = Aut::usuario();
    $nome = Aut::usuario()->getNome();
    $email = Aut::usuario()->getEmail();
    $celular = Aut::usuario()->getCelular();
    $cpfCnpj = Aut::usuario()->getCpfCnpj();
    include "conta-usuario.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}