<?php
use app\client\AgenteFederalClient;
use modelo\Usuario;
use templates\GaidoDev;

include '../../../def.php';
try {
    Aut::filtraPerfilTrata (Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $client = new AgenteFederalClient();
    $pcs = $client->palavrasChaves();
    $mc = [];
    foreach ($pcs as $pc) {
        $mc[$pc['cliente']] = [
            'cliente' => $pc['cliente'],
            'termos' => $pc['termos'],
        ];
    }
    $clientes = Usuario::seleciona(Aut::$codConta, Usuario::PERFIL_CLIENTE, null);
    $clientes = array_map(function ($cliente) use ($mc) {
        return [
            'cliente' => $cliente['nome'],
            'termos' => implode("\n", $mc[$cliente['nome']]['termos'] ?? []),
        ];
    }, $clientes);
    include "palavras-chaves.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}