<?php
use modelo\Contato;
use modelo\Usuario;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraLogadoTrata();

    $codCliente = intval($_GET['cod-cliente']);
    $cliente = new Usuario($codCliente);
    $nome = $cliente->getNome();
    $contatos = Contato::lista($codCliente);
    include "contatos-cliente.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}