<?php
use modelo\Autor;
use modelo\Comissao;

include '../../../def.php';
try {
    Aut::filtraLogado();
    $codigo = intval($_POST['codigo'] ?? null);
    $comissao = new Comissao($codigo);
    if ($codigo) {
        Aut::filtraConta($comissao->getCodConta());
    } else {
        $comissao->setCodConta(Aut::$codConta);
    }
    $comissao->setNome($_POST['nome']);
    $comissao->setSigla($_POST['sigla']);
    $comissao->setMunicipio($_POST['municipio']);
    $comissao->setUf($_POST['uf']);
    $comissao->salva();
    $ret = ['id' => $comissao->getCodigo()];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);