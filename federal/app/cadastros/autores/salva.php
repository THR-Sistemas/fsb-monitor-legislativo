<?php
use modelo\Autor;

include '../../../def.php';
try {
    Aut::filtraLogado();
    $codigo = intval($_POST['codigo'] ?? null);
    $autor = new Autor($codigo);
    if ($codigo) {
        Aut::filtraConta($autor->getCodConta());
    } else {
        $autor->setCodConta(Aut::$codConta);
    }
    $autor->setNome($_POST['nome']);
    $autor->setPoder($_POST['poder']);
    $autor->setNomeParlamentar($_POST['nome-parlamentar']);
    $autor->setMunicipio($_POST['municipio']);
    $autor->setUf($_POST['uf']);
    $autor->setPartido($_POST['partido']);
    $autor->salva();
    $ret = ['id' => $autor->getCodigo()];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);