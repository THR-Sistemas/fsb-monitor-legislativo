<?php
use modelo\Usuario;

include '../../def.php';
try {
    Aut::filtraPerfil(Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN);
    $usuario = new Usuario($_GET['codigo']);
    $nome = $usuario->getNome();
    $email = $usuario->getEmail();
    $celular = $usuario->getCelular();
    if ($_GET['tipo'] == 'email') {
        $token = Aut::new($email, $celular);
        ob_start();
        include "share.html.php";
        $corpo = ob_get_clean();
        gmail(
            Aut::usuario()->getNome() ?? 'anônimo',
            $email,
            'Acesse ' . Sistema::$nome,
            $corpo,
            false,
        );
    } elseif ($_GET['tipo'] == 'whats') {
        $token = Aut::new($email, $celular);
    }
    $ret = ['erro' => false, 'token' => $token];
} catch (Exception $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);