<?php
use app\client\AgenteFederalClient;
use modelo\Usuario;

include '../../../def.php';
try {
    Aut::filtraPerfilTrata (Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $client = new AgenteFederalClient();
    $termos = explode("\n", $_POST['termos']);
    $client->palavrasChavesSalva($_POST['cliente'], $termos);
    $ret = [];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);