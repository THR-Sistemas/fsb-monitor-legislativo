<?php
use modelo\Proposicao;
use modelo\ProposicaoCustomizacao;

include '../../def.php';
try {
    Aut::filtraLogado();
    $codigo = intval($_POST['codigo']);
    $impacto = $_POST['impacto'] != 'undefined' ? intval($_POST['impacto']) : null;
    $proposicao = new Proposicao($codigo);
    $proposicao->filtraCliente(Aut::$codigo);
    $pc = new ProposicaoCustomizacao($codigo, Aut::$codigo);
    $pc->setImpacto($impacto);
    $pc->setDescricaoImpacto($_POST['descricao_impacto']);
    $pc->setStakeholders($_POST['stakeholders']);
    $pc->setCenario($_POST['cenario']);
    $pc->setObservacoes($_POST['observacoes']);
    $pc->setAtuacao($_POST['atuacao']);
    $pc->setNotaTecnica($_POST['nota_tecnica']);
    $pc->salva();
    $ret = [];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);