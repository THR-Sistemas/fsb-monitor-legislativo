<?php
use app\client\AgenteFederalClient;
use modelo\Usuario;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraPerfilTrata (Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $client = new AgenteFederalClient();
    $termos = $client->termos();
    $value = implode("\n", $termos);
    include "termos.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}