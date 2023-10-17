<?php
use modelo\{Usuario};

include '../../def.php';
try {
    exit;
    $usuario = Usuario::porEmail($_POST['email']);
    if ($usuario->getCodigo() && $usuario->getStatus() != Usuario::STATUS_PENDENTE) {
        throw new Exception('e-mail já cadastrado.');
    }
    $usuario->setCodConta(1);
    $usuario->setNome($_POST['nome']);
    $usuario->setEmail($_POST['email']);
    $usuario->setUsuario($_POST['email']);
    $usuario->setSenha($_POST['senha']);
    $usuario->setPerfil(Usuario::PERFIL_CLIENTE);
    $usuario->setStatus(Usuario::STATUS_PENDENTE);
    $usuario->setApelido($_POST['nome']);
    $usuario->salva();
    $token = Aut::new($_POST['email'], null);
    ob_start();
    include "email-verificacao.html.php";
    $corpo = ob_get_clean();
    gmail(
        'internauta',
        $_POST['email'],
        Sistema::$app . ': verificação de e-mail',
        $corpo,
        false
    );
    $ret = ['erro' => false];
} catch (Exception $e) {
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);