<?php
use modelo\Contato;

include '../../def.php';
try {
    Aut::filtraLogado();
    $emails = explode("\n", $_POST['emails']);
    $erros = [];
    foreach ($emails as $email) {
        $email = trim($email);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erros[] = [
                'email' => $email,
                'mensagem' => 'E-mail inválido',
            ];
            continue;
        }
        $contato = new Contato(0);
        $contato->codUsuario = intval($_POST['cod-cliente']);
        $contato->email = $email;
        try {
            $contato->salva();
        } catch (Throwable $e) {
            $erros[] = [
                'email' => $email,
                'mensagem' => $e->getMessage(),
            ];
        }
    }
    $ret = ['erros' => $erros];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);