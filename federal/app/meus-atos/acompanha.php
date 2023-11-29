<?php
use modelo\Ato;
use modelo\Proposicao;
use modelo\ProposicaoCustomizacao;

include '../../def.php';
try {
    Aut::filtraLogado();
    $codigo = intval($_POST['codigo']);
    $proposicao = new Ato($codigo);
    $proposicao->associaDissociaCliente(Aut::$codigo, true, false, true);
    $ret = [];
//    $identificacao = $proposicao->identificacao();
//    ob_start();
//    include 'email-acompanhamento-proposicao.html.php';
//    $corpo = ob_get_clean();
//    gmail('flavia@monitorlegislativo.com.br', 'Novo Acompanhamento de Proposição', $corpo);
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);