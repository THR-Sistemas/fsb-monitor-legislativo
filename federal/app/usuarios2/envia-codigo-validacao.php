<?php

use modelo\Usuario;

include '../../def.php';
try {
    $sucesso = false;
    $repetir = false;
    if (in_array($_POST['codigo-validacao'], array_slice($_SESSION['tokens_validacao_email'], -3))) {
        $usuario = new Usuario(Aut::$codigo);
        $usuario->setNome($_SESSION['nome']);
        $usuario->setEmail($_SESSION['email']);
        $usuario->setUsuario($_SESSION['email']);
        $usuario->setSenha($_SESSION['senha']);
        $usuario->setCelular($_SESSION['celular'] ?: null);
        $usuario->setCpfCnpj($_SESSION['cpf_cnpj'] ?: null);
        $usuario->setStatus(Usuario::STATUS_ATIVO);
        $usuario->setSessionId(null);
        $usuario->salva();
        Aut::login($_SESSION['email']);
        $sucesso = true;
    } else {
        $_SESSION['tokens_validacao_email_tentativas']++;
        if ($_SESSION['tokens_validacao_email_tentativas'] < 3) {
            $repetir = true;
        } else {
            unset(
                $_SESSION['nome'],
                $_SESSION['email'],
                $_SESSION['senha'],
                $_SESSION['celular'],
                $_SESSION['cpf_cnpj'],
                $_SESSION['tokens_validacao_email'],
                $_SESSION['tokens_validacao_email_tentativas'],
            );
        }
    }
    $ret = ['sucesso' => $sucesso, 'repetir' => $repetir];
} catch (Throwable $e) {
    error_log($e);
    $message = $e->getMessage();
    if (str_contains($message, 'usuario.cpf_cnpj')) {
        $message = 'CPF/CNPJ já cadastrado';
    }
    $ret = ['erro' => $message];
}
printJson($ret);