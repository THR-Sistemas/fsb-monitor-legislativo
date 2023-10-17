<?php
use modelo\Proposicao;
use modelo\ProposicaoCustomizacao;

include '../../def.php';
try {
    Aut::filtraLogado();
    $codigo = intval($_POST['codigo']);
    $proposicao = new Proposicao($codigo);
    $proposicao->associaDissociaCliente(Aut::$codigo, false, false, true);
    $identificacao = $proposicao->identificacao();
    $ret = [];
    ob_start();
    include 'email-desacompanhamento-proposicao.html.php';
    $corpo = ob_get_clean();
    gmail(
        Aut::usuario()->getNome() ?? 'anônimo',
//        'luisfernandogaido@gmail.com',
        'flavia@monitorlegislativo.com.br',
        'Proposição deixou de ser acompanhada',
        $corpo,
        false,
    );
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);