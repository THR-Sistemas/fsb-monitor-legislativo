<?php
use modelo\Assinatura;
use pagamentos\pagseguro\PagSeguro;

include '../../def.php';
try {
    if (Sistema::$multiUsuarios) {
        Aut::filtraPerfil('ADMIN');
    } else {
        Aut::filtraLogado();
    }
    $ps = new PagSeguro();
    $assinaturas = Assinatura::selecionaPorUsuario(Aut::$codigo);
    if ($assinaturas['pendente']) {
        $codigoPagamento = $assinaturas['pendente'][0]['codigo_pagamento'];
    } else {
        $assinatura = new \modelo\Assinatura(null);
        $assinatura->setCodConta(Aut::$codConta);
        $assinatura->setCodUsuario(Aut::$codigo);
        $assinatura->setMeses(1);
        $assinatura->setValor(Assinatura::PRECO_MENSAL);
        $assinatura->insere();
        $usuario = Aut::usuario();
        $codigoPagamento = $ps->checkout(
            Assinatura::ITEM_ID,
            Assinatura::ITEM_DESC . ' ' . Sistema::$nome,
            $assinatura->getValor(),
            $assinatura->getMeses(),
            $assinatura->getReferencia(),
            $usuario->getNome(),
            $usuario->getEmail()
        );
        $assinatura->alteraCodigoPagamento($codigoPagamento);
    }
    $url = $ps->urlPagamento($codigoPagamento);
    $ret = ['erro' => false, 'url' => $url];
} catch (\Exception $e) {
    if (isset($assinatura) && $assinatura->getCodigo()) {
        $assinatura->exclui();
    }
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);
