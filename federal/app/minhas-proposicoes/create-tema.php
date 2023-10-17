<?php
use modelo\Proposicao;

include '../../def.php';
try {
    Aut::filtraLogado();
    $proposicao = new Proposicao($_POST['cod_proposicao']);
    $proposicao->addTema(Aut::$codigo, $_POST['tema']);
    $allTemas = Proposicao::allTemas(Aut::$codigo);
    $temas = $proposicao->temas(Aut::$codigo);
    $ret = ['all_temas' => $allTemas, 'temas' => $temas];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);