<?php
use modelo\Contato;
use modelo\Usuario;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraLogadoTrata();
    $clientes = Contato::usuarios(Aut::$codConta);
//    $clientes = Usuario::seleciona(null, Aut::$codConta, Usuario::PERFIL_CLIENTE, Usuario::STATUS_ATIVO);
    include "contatos.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}