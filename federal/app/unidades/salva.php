<?php
include '../../def.php';
try {
    Aut::filtraPerfil('MASTER', 'ADMIN');
    if ($_POST['codigo']) {
        $codigo = intval($_POST['codigo']);
        $unidade = new modelo\Unidade($codigo);
        Aut::filtraConta($unidade->getCodConta());
    } else {
        $codigo = null;
        $unidade = new modelo\Unidade($codigo);
        $unidade->setCodConta(Aut::$codConta);
        $unidade->setAtiva(true);
    }
    $unidade->setNome($_POST['nome']);
    $unidade->setEmail($_POST['email']);
    $unidade->setEndereco($_POST['endereco']);
    $unidade->setNumero($_POST['numero']);
    $unidade->setComplemento($_POST['complemento']);
    $unidade->setBairro($_POST['bairro']);
    $unidade->setCep($_POST['cep']);
    $unidade->setUf($_POST['uf']);
    $unidade->setCidade($_POST['cidade']);
    $unidade->setTelefone1($_POST['telefone1']);
    $unidade->setTelefone2($_POST['telefone2']);
    $unidade->setTelefone3($_POST['telefone3']);
    $unidade->salva();
    $ret = ['erro' => false, 'id' => $unidade->getCodigo()];
} catch (Throwable $e) {
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
echo json_encode($ret);
