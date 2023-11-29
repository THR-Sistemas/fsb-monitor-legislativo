<?php
use app\client\AgenteFederalClient;
use modelo\Usuario;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraPerfilTrata(Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $client = new AgenteFederalClient();
    $ods = $client->ordensDia();
    foreach ($ods as &$od) {
        $data = new DateTime($od['data']);
        $criacao = new DateTime($od['criacao']);
        $od['data_h'] = $data->format('d/m/Y H:i:s');
        $od['criacao_h'] = $criacao->format('d/m/Y H:i:s');
    }
    unset($od);
    include "index.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}