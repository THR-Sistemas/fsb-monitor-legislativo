<?php
use app\client\AgenteFederalClient;
use modelo\Usuario;

include '../../def.php';
try {
    Aut::filtraPerfil (Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $termos = array_map(function ($t) {
        return trim($t);
    }, explode("\n", $_POST['termos']));
    $client = new AgenteFederalClient();
    $client->criaPesquisa($_POST['ini'], $_POST['fim'], $termos);
    $ret = [];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);