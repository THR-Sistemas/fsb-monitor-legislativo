<?php

use modelo\Usuario;

include '../../def.php';
try {
    Aut::filtraPerfil('MASTER', 'ADMIN');
    if ($_POST['codigo'] == 1) {
        if (Aut::$codigo != 1) {
            throw new Exception('Sem permissão para salvar este cadastro.');
        }
        if ($_POST['perfil'] != 1) {
            throw new Exception('Este usuário não pode ter sua permissão reduzida.');
        }
    }
    if ($_POST['perfil'] == Usuario::PERFIL_MASTER && Aut::$perfil != Usuario::PERFIL_MASTER) {
        throw new Exception('Apenas MASTER cadastra MASTER.');
    }
    $usuario = new Usuario($_POST['codigo']);
    if ($usuario->getPerfil() == Usuario::PERFIL_MASTER && Aut::$perfil != Usuario::PERFIL_MASTER) {
        throw new Exception('Sem permissão para salvar cadastro de usuário MASTER.');
    }
    $usuario->setNome($_POST['nome']);
    $usuario->setEmail($_POST['email']);
    $usuario->setCelular($_POST['celular']);
    $usuario->setPerfil($_POST['perfil']);
    if (Aut::$perfil == Usuario::PERFIL_MASTER) {
        $usuario->setCodConta($_POST['cod-conta']);
    } else {
        $usuario->setCodConta(Aut::$codConta);
    }
    $usuario->setStatus($_POST['status']);
    $usuario->setUsuario($_POST['usuario']);
    $usuario->setSenha($_POST['senha'] ?? null);
    $usuario->setApelido($_POST['apelido']);
    $usuario->salva();
    $ret = ['erro' => false, 'id' => $usuario->getCodigo()];
} catch (Exception $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
echo json_encode($ret);
