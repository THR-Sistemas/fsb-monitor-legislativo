<?php
use templates\GaidoDev;
use modelo\{Proposicao, Usuario, Conta};

include '../../def.php';
try {
    Aut::filtraPerfilTrata('MASTER', 'ADMIN');
    $perfis = Usuario::PERFIS;
    $perfis = array_filter($perfis, function ($perfil) {
        if (Aut::$perfil == Usuario::PERFIL_MASTER) {
            return true;
        }
        return $perfil != 'MASTER';
    });
    $perfis = array_filter($perfis, function ($p) {
        return Aut::isGaido() || $p != 'PADRÃO';
    });
    $stati = Usuario::STATI;
    $contas = Conta::seleciona();
    $contas = array_filter($contas, function ($conta) {
        if (Aut::$perfil == Usuario::PERFIL_MASTER) {
            return true;
        }
        return Aut::$codConta == $conta['codigo'];
    });
    $codigo = null;
    $titulo = 'Novo usuário';
    $perfil = null;
    $codConta = null;
    $status = null;
    $nome = null;
    $email = null;
    $celular = null;
    $nomeUsuario = null;
    $apelido = null;
    if (isset($_GET['codigo'])) {
        $codigo = intval($_GET['codigo']);
        $titulo = 'Alterar usuário';
    }
    $usuario = new Usuario(intval($codigo));
    if ($usuario->getPerfil() == Usuario::PERFIL_MASTER && Aut::$perfil != Usuario::PERFIL_MASTER) {
        throw new Exception('Sem permissão para acessar cadastro de MASTER.');
    }
    $codConta = $usuario->getCodConta();
    if (!$codConta) {
        $codConta = Aut::$codConta;
    } else {
        Aut::filtraConta($usuario->getCodConta());
    }
    $nome = $usuario->getNome();
    $email = $usuario->getEmail();
    $celular = $usuario->getCelular();
    $nomeUsuario = $usuario->getUsuario();
    $perfil = $usuario->getPerfil();
    $status = $usuario->getStatus() ?: modelo\Usuario::STATUS_ATIVO;
    $apelido = $usuario->getApelido();

    $countProposicoes = Proposicao::countCliente(intval($codigo));

    include "usuario.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}