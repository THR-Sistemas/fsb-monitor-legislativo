<?php
use modelo\Proposicao;
use modelo\Tramitacao;
use modelo\Usuario;

include '../../def.php';
try {
    Aut::filtraPerfil (Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $proposicao = new Proposicao($_GET['codigo']);
    $tem = false;
    foreach ($proposicao->clientes() as $c) {
        if ($c['associado'] == 1) {
            $tem = true;
            break;
        }
    }
    $ret = ['tem' => $tem];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);