<?php
use modelo\Proposicao;

include '../../def.php';
try {
    Aut::filtraLogado();
    $proposicao = new Proposicao($_POST['cod_proposicao']);
    if ($_POST['checked'] == 'true') {
        $proposicao->addTema(Aut::$codigo, $_POST['tema']);
    } else {
        $proposicao->removeTema($_POST['cod_tema']);
    }
    $ret = [];
} catch (Throwable $e) {
    error_log($ret);
    $ret = ['erro' => true, 'mensagem', $e->getMessage()];
}
printJson($ret);