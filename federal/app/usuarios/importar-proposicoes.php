<?php
use templates\GaidoDev;
use modelo\{Proposicao, Usuario, Conta};

include '../../def.php';
try {
    Aut::filtraPerfilTrata('MASTER', 'ADMIN');
    $codigo = intval($_GET['cod-cliente']);
    $usuario = new Usuario($codigo);
    $nome = $usuario->getNome();
    $count = Proposicao::countCliente($codigo);
    if ($count > 0) {
        throw new Exception('cliente já possui proposições associadas');
    }
    $clientes = Proposicao::countClientes(Aut::$codConta);
    include "importar-proposicoes.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}