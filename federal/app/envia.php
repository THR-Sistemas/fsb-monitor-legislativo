<?php
include '../def.php';
try {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $mensagem = $_POST['mensagem'];
    ob_start();
    include "email-site.html.php";
    $corpo = ob_get_clean();
    gmail(
        'internauta',
        'flavia@monitorlegislativo.com.br,' . $email,
        'Contato do site',
        $corpo,
        false
    );
//    gmail('luisfernandogaido@gmail.com,'.$email, 'Contato do site', $corpo);
    $ret = [];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);