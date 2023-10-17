<?php
use app\client\AgenteFederalClient;
use modelo\Usuario;

include '../../def.php';
try {
    set_time_limit(60);
    Aut::filtraPerfil(Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $client = new AgenteFederalClient();
    $ret = $client->proposicoesLista($_GET['ordem']);
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);