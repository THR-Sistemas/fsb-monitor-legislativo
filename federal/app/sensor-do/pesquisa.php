<?php
use app\client\AgenteFederalClient;
use modelo\Usuario;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraPerfilTrata (Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $client = new AgenteFederalClient();
    $pesquisa = $client->pesquisa($_GET['id']);
    $cruzamentos = [];
    foreach ($pesquisa['cruzamentos'] as $c) {
        if(!$c['encontrados']){
            continue;
        }
        $cruzamentos[] = $c;
    }
    include "pesquisa.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}