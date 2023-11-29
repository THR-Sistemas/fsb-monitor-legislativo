<?php
include '../../def.php';
try {
    $ret = ['erro' => false];
    $usuario = Aut::token($_POST['token'], true);
    modelo\Usuario::alteraSenha($usuario->getEmail(), $_POST['senha']);
    Aut::setUsuario($usuario);
    Aut::valida($usuario->getCodigo());
    Aut::salva();
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);