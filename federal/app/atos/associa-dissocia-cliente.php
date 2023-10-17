<?php
use modelo\Ato;
use modelo\Proposicao;
use modelo\Usuario;

include '../../def.php';
try {
    Aut::filtraPerfil (Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $ato = new Ato($_POST['cod_ato']);
    Aut::filtraContaTrata($ato->codConta);
    $ato->associaDissociaCliente(
        $_POST['cod_cliente'],
        $_POST['associar'] == 'true',
        $_POST['tempo_real'] == 'true',
        false
    );
    $ret = [];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);