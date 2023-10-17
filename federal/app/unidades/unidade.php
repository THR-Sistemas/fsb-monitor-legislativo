<?php
use templates\GaidoDev;
use modelo\{Usuario, Unidade};

include '../../def.php';
try {
    Aut::filtraPerfilTrata(Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN);
    $codigo = $_GET['codigo'] ?? null;
    $titulo = 'Nova unidade';
    $nome = null;
    $email = null;
    $cep = null;
    $endereco = null;
    $numero = null;
    $complemento = null;
    $bairro = null;
    $uf = null;
    $cidade = null;
    $telefone1 = null;
    $telefone2 = null;
    $telefone3 = null;
    $unidade = new Unidade($codigo);
    if ($codigo) {
        Aut::filtraConta($unidade->getCodConta());
        $titulo = 'Alterar unidade';
        $nome = $unidade->getNome();
        $email = $unidade->getEmail();
        $cep = $unidade->getCep();
        $endereco = $unidade->getEndereco();
        $numero = $unidade->getNumero();
        $complemento = $unidade->getComplemento();
        $bairro = $unidade->getBairro();
        $uf = $unidade->getUf();
        $cidade = $unidade->getCidade();
        $telefone1 = $unidade->getTelefone1();
        $telefone2 = $unidade->getTelefone2();
        $telefone3 = $unidade->getTelefone3();
    }
    include "unidade.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}