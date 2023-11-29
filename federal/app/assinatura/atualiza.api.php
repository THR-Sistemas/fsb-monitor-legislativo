<?php
use modelo\Assinatura;
use pagamentos\pagseguro\PagSeguro;

include '../../def.php';
try {
    $ps = new PagSeguro();
    $ps->checkPassword();
    $assinatura = Assinatura::byReferencia($_GET['referencia']);
    $paga = $_GET['paga'] == 'true';
    $assinatura->atualiza($_GET['transacao'], $paga);
    //todo se paga é true, dispare e-mail para as partes interessadas.
    $ret = ['erro' => false];
} catch (\Exception $e) {
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);