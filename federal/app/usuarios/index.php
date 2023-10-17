<?php
use modelo\Conta;
use templates\GaidoDev;
use modelo\Usuario;

include '../../def.php';
try {
    Aut::filtraPerfilTrata(Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN);
    $perfis = Usuario::PERFIS;
    if (Aut::$perfil != Usuario::PERFIL_MASTER) {
        unset($perfis[1]);
    }
    $contas = Conta::seleciona();
    $codConta = Aut::$perfil != modelo\Usuario::PERFIL_MASTER ? Aut::$codConta : null;
    $usuarios = Usuario::seleciona(null, $codConta, null, null);
    if (Aut::$perfil != Usuario::PERFIL_MASTER) {
        $u = [];
        foreach ($usuarios as $usuario) {
            if ($usuario['perfil'] != Usuario::PERFIL_MASTER) {
                $u[] = $usuario;
            }
        }
        $usuarios = $u;
    }
    $usuarios = array_map(function ($u) {
        $u['indice'] =
            $u['conta'] . ' ' . $u['nome'] . ' ' . $u['email'] . ' ' .
            $u['usuario'] . ' ' . $u['nome_perfil'] . ' ' . $u['nome_status'];
        return $u;
    }, $usuarios);
    $master = Aut::$perfil == Usuario::PERFIL_MASTER;
    $admin = Aut::$perfil == Usuario::PERFIL_ADMIN;
    include "index.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}