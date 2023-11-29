<?php
use modelo\Proposicao;
use modelo\Usuario;

include '../../def.php';
try {
    Aut::filtraPerfil(Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $ret = Proposicao::lista(Aut::$codConta, $_GET['texto'], null, null, null);
    foreach ($ret as &$l) {
        $l['ementa'] = strip_tags($l['ementa']);
    }
    unset($l);
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);