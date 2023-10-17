<?php
use modelo\Proposicao;
use modelo\Usuario;

include '../../def.php';
try {
    Aut::filtraPerfil (Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $codigo = intval($_GET['codigo'] ?? null);
    $proposicao = new Proposicao($codigo);
    Aut::filtraContaTrata($proposicao->getCodConta());
    $ret = $proposicao->pesquisarApensar(Aut::$codConta, $_GET['texto']);
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);