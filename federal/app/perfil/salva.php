<?php

use modelo\Usuario;

include '../../def.php';
try {
    Aut::filtraLogado();
    if (Aut::$codigo == 1) {
        if ($_POST['perfil'] != 1) {
            throw new \Exception('Este usuário não pode ter sua permissão reduzida.');
        }
    }
    if ($_POST['perfil'] == Usuario::PERFIL_MASTER && Aut::$perfil != Usuario::PERFIL_MASTER) {
        throw new \Exception('Apenas MASTER cadastra MASTER.');
    }
    $usuario = new Usuario(Aut::$codigo);
    $usuario->setNome($_POST['nome']);
    if (Aut::$perfil == Usuario::PERFIL_MASTER) {
        $usuario->setEmail($_POST['email']);
        $usuario->setPerfil($_POST['perfil']);
        $usuario->setCodConta($_POST['cod-conta']);
    }
    $usuario->setUsuario($_POST['usuario']);
    $usuario->setApelido($_POST['apelido']);
    if ($_POST['senha']) {
        $usuario->setSenha($_POST['senha']);
    }
    $usuario->salva();
    Aut::setUsuario($usuario);
    Aut::salva();
    $ret = ['erro' => false];
} catch (\Exception $e) {
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
echo json_encode($ret);