<?php
use modelo\Autor;
use modelo\Poder;
use modelo\Proposicao;
use modelo\Tramitacao;
use modelo\Usuario;

include '../../../def.php';
try {
    Aut::filtraPerfilTrata (Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $codProposicao = intval($_POST['cod_proposicao']);
    $m = json_decode($_POST['m'], true);
    $tramitacao = new Tramitacao(0);
    $tramitacao->setCodProposicao($codProposicao);
    $tramitacao->setDataTramitacao(substr($m['data_tramitacao'], 0, 10));
    $tramitacao->setDataMovimento(substr($m['data_movimento'], 0, 10));
    $tramitacao->setDescricao(strip_tags($m['descricao'], '<a>'));
    $tramitacao->salva(false);
    $ret = [];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);