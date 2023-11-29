<?php
use modelo\Proposicao;

include '../../def.php';
try {
    $proposicao = new Proposicao($_GET['cod-proposicao']);
    Aut::filtraConta($proposicao->getCodConta());
    $ultimaTramitacao = $proposicao->tramitacoes()[0] ?? null;
    $ret = [];
    if($ultimaTramitacao){
        $ret = [
          'data-tramitacao' => $ultimaTramitacao['data_tramitacao'],
          'data-movimento' => $ultimaTramitacao['data_movimento'],
          'cod-comissao' => $ultimaTramitacao['cod_comissao'],
          'nome-comissao' => $ultimaTramitacao['comissao'],
          'cod-relator' => $ultimaTramitacao['cod_relator'],
          'nome-relator' => $ultimaTramitacao['relator'],
          'cod-tipo-movimento' => $ultimaTramitacao['cod_tipo_movimento'],
          'descricao' => $ultimaTramitacao['descricao'],
          'integra' => $ultimaTramitacao['integra'],
        ];
    }
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $mensagem];
}
printJson($ret);