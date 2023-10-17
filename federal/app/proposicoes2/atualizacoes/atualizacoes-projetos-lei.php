<?php
use modelo\Contato;
use modelo\Proposicao;

set_time_limit(0);

include '../../../def.php';
$usuarios = Proposicao::atualizacoesProjetosLei(null, null);
$grupos = include 'grupos.php';
foreach ($usuarios as $usuario) {
    if ($usuario['usuario'] != 'ifood') {
//        continue;
    }
    $count = 0;
    foreach ($usuario['proposicoes'] as $uf) {
        $count += count($uf);
    }
    echo $usuario['usuario'] . ' ' . $count . '<br>';
    ob_start();
    include 'atualizacoes-projetos-lei.html.php';
    $body = ob_get_clean();
    $arrEmails = Contato::emailsAtivos($usuario['codigo']);
    $emails = implode(',', $arrEmails);
//    $emails = 'luisfernandogaido@gmail.com';
    gmail(
        'agentefederal',
        $emails,
        'Atualizações dos Projetos de Lei (' . $usuario['usuario'] . ')',
        $body,
        true,
    );
}