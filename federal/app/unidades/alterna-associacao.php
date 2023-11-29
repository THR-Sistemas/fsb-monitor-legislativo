<?php
use modelo\{Unidade, Usuario};

include "../../def.php";
try {
    Aut::filtraPerfil('MASTER', 'ADMIN');
    $unidade = new Unidade($_GET['cod-unidade']);
    $usuario = new Usuario($_GET['cod-usuario']);
    Aut::filtraConta($unidade->getCodConta());
    Aut::filtraConta($usuario->getCodConta());
    $associacao = (int)$_GET['associacao'];
    if ($associacao == 1) {
        $unidade->associaUsuario($_GET['cod-usuario']);
    } else {
        $unidade->dissociaUsuario($_GET['cod-usuario']);
    }
    $ret = ['erro' => false, 'associacao' => $associacao];
} catch (Exception $e) {
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
echo json_encode($ret);