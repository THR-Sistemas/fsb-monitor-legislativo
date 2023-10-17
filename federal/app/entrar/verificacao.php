<?php
use modelo\Usuario;

include '../../def.php';
try {
    $erro = Aut::tokenUse($_GET['token'] ?? null);
    if ($erro) {
        throw new Exception('Erro ao verificar conta de e-mail');
    }
    $usuario = Aut::usuario();
    $usuario->setStatus(Usuario::STATUS_ATIVO);
    $usuario->salva();
    Aut::setUsuario($usuario);
    Aut::salva();
    header('Location: ../index.php');
} catch (Exception $e) {
    header('Location: index.php?erro=' . urldecode($e->getMessage()));
    exit;
}