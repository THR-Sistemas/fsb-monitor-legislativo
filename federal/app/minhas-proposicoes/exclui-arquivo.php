<?php
use modelo\Proposicao;
use modelo\ProposicaoCustomizacao;

include '../../def.php';
try {
    Aut::filtraLogado();
    $codigo = intval($_POST['codigo']);
    $proposicao = new Proposicao($codigo);
    $proposicao->filtraCliente(Aut::$codigo);
    $pc = new ProposicaoCustomizacao($codigo, Aut::$codigo);
    $pc->excluiArquivo();
    $ret = [];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);