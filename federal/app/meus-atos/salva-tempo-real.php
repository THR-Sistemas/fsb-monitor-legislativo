<?php
use modelo\Ato;
use modelo\Proposicao;
use modelo\ProposicaoCustomizacao;

include '../../def.php';
try {
    Aut::filtraLogado();
    $codigo = intval($_POST['codigo']);
    $proposicao = new Ato($codigo);
    $proposicao->salvaTempoReal(Aut::$codigo, $_POST['tempo_real']);
    $ret = [];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);