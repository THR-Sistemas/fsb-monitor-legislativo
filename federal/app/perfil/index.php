<?php
include '../../def.php';
try {
    Aut::filtraLogadoTrata();
    $contas = \modelo\Conta::seleciona();
    $perfis = modelo\Usuario::PERFIS;
    $perfis = \modelo\Usuario::PERFIS;
    $usuario = Aut::usuario();
    $nome = $usuario->getNome();
    $cod_conta = $usuario->getCodConta();
    $email = $usuario->getEmail();
    $perfil = $usuario->getPerfil();
    $conta = $usuario->getCodConta();
    $nome_usuario = $usuario->getUsuario();
    $apelido = $usuario->getApelido();
    $criacao = $usuario->getCriacao();
    $alteracao = $usuario->getAlteracao();
    if (Aut::$perfil == \modelo\Usuario::PERFIL_MASTER) {
        $sou_eu = Aut::$codigo == 1;
        include 'index-master.html.php';
    } else {
        unset($perfis[1]);
        $objConta = new modelo\Conta($usuario->getCodConta());
        $nome_conta = $objConta->getNome();
        include 'index.html.php';
    }
} catch (\Exception $e) {
    templates\Elite::erro($e);
}