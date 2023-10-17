<?php
use modelo\Proposicao;

include '../../def.php';
try {
    Aut::filtraPerfil('MASTER', 'ADMIN');
    Proposicao::importaCliente(intval($_POST['cod_usuario_destino']), intval($_POST['cod_usuario_origem']));
    $ret = [];
} catch (Exception $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
echo json_encode($ret);
