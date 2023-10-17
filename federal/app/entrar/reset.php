<?php
include '../../def.php';
try {
    $token = Aut::new($_POST['email'], null);
    $ret = ['erro' => false];
    $site = SITE;
    $corpo = <<< HTML
        <p>
            Clique no link abaixo para criar uma nova senha.        
        </p>
        <br>
        <p>
        <a href="${site}app/entrar/redefinir.php?token=$token">Redefinir senha</a>
        </p>    
    HTML;
    ob_start();
    include "reset.html.php";
    $mensagem = ob_get_clean();
    gmail(
        'internauta',
        $_POST['email'],
        Sistema::$nome . ': Redefinir senha',
        $mensagem,
        false
    );
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);