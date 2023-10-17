<?php
include '../../def.php';
try {
    Aut::filtraPerfil('MASTER');
    $conta = new modelo\Conta($_GET['codigo']);
    $conta->setAtiva($_GET['ativa'] ?? false);
    $conta->salva();
    $ret = ['erro' => false, 'ativa' => $conta->getAtiva()];
} catch (\Exception $e) {
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
echo json_encode($ret);