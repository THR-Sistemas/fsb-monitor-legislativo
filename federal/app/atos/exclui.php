<?php
use modelo\Ato;
use modelo\Proposicao;
use modelo\Tramitacao;
use modelo\Usuario;

include '../../def.php';
try {
    Aut::filtraPerfil (Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $codigo = intval($_POST['codigo'] ?? null);
    $ato = new Ato($codigo);
    Aut::filtraConta($ato->codConta);
    $ato->exclui();
    $ret = [];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);