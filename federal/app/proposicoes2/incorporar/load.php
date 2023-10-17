<?php
use modelo\Proposicao;
use modelo\Usuario;

include '../../../def.php';
try {
    set_time_limit(0);
    Aut::filtraPerfilTrata (Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $ret = Proposicao::search(Aut::$codConta, $_GET['search'], $_GET['data'], $_GET['descartados'] == 'true');
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);