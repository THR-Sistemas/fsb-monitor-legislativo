<?php
use bd\Formatos;

include '../../def.php';
if (!Aut::provisorio()) {
    header('Location: ../index.php');
}
$nome = Aut::usuario()->getNomeReal();
$email = Aut::usuario()->getEmailReal();
$usuario = Aut::usuario()->getUsuario();
$celular = Formatos::telefoneApp(Aut::usuario()->getCelular());
$cpfCnpj = Aut::usuario()->getCpfCnpj();
$from = $_GET['from'] ?? null;
include "registrar.html.php";
