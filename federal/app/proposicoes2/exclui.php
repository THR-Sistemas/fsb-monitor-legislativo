<?php
use modelo\Proposicao;
use modelo\Usuario;

include '../../def.php';
try {
    Aut::filtraPerfil (Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN);
    $codigo = intval($_POST['codigo'] ?? 0);
    $proposicao = new Proposicao($codigo);
    Aut::filtraConta($proposicao->getCodConta());
    $proposicao->exclui();
    $ret = [];
} catch (Throwable $e) {
    $mensagem = $e->getMessage();
    if (str_contains($mensagem, 'proposicao_cliente')) {
        $mensagem = 'Há cliente(s) associado(s)';
    }
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $mensagem];
}
printJson($ret);