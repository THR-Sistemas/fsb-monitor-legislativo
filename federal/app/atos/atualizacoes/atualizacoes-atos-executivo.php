<?php
use modelo\Ato;
use modelo\Contato;

set_time_limit(0);

include '../../../def.php';
$usuarios = Ato::atualizacoesAtosExecutivo(null, null);
$grupos = include '../../proposicoes2/atualizacoes/grupos.php';
foreach ($usuarios as $usuario) {
    $count = 0;
    foreach ($usuario['atos'] as $uf) {
        $count += count($uf);
    }
    echo $usuario['usuario'] . ' ' . $count . '<br>';
    ob_start();
    include 'atualizacoes-atos-executivo.html.php';
    $body = ob_get_clean();
    $arrEmails = Contato::emailsAtivos($usuario['codigo']);
    $emails = implode(',', $arrEmails);
    gmail(
        'agentefederal',
        $emails,
        'Atualizações dos Atos do Executivo (' . $usuario['usuario'] . ')',
        $body,
        true,
    );
}