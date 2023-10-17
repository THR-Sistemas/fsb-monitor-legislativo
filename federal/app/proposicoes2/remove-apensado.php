<?php
use modelo\Proposicao;
use modelo\Usuario;

include '../../def.php';
try {
    Aut::filtraPerfil (Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $codA = intval($_POST['cod_a'] ?? 0);
    $codB = intval($_POST['cod_b'] ?? 0);
    $proposicaoA = new Proposicao($codA);
    $proposicaoB = new Proposicao($codB);
    Aut::filtraConta($proposicaoA->getCodConta());
    Aut::filtraConta($proposicaoB->getCodConta());
    $proposicaoA->removeApensado($codB);
    $ret = [];
} catch (Throwable $e) {
    error_log($e);
    $mensagem = $e->getMessage();
    $ret = ['erro' => true, 'mensagem' => $mensagem];
}
printJson($ret);