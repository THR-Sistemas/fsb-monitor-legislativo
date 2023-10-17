<?php
use modelo\Assinatura;
use modelo\Usuario;

include '../../def.php';
try {
    Aut::filtraPerfil(Usuario::PERFIL_PRESTADOR);
    $assinatura = Assinatura::assina(Aut::$codigo, 1, $_POST['periodo'], $_POST['tipo']);
    $ret = [
        'asaas_invoice_url' => $assinatura->asaasInvoiceUrl
    ];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => $e->getMessage()];
}
printJson($ret);