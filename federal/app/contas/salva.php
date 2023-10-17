<?php
include '../../def.php';
try {
    Aut::filtraPerfil('MASTER');
    $conta = new modelo\Conta($_POST['codigo']);
    $conta->setNome($_POST['nome']);
    $conta->setAtiva($_POST['ativa'] ?? 0);
    $conta->salva();
    $ret = ['erro' => false, 'id' => $conta->getCodigo()];
} catch (\Exception $e) {
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
echo json_encode($ret);