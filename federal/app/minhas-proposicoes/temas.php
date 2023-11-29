<?php
use modelo\Proposicao;

include '../../def.php';
try {
    Aut::filtraLogado();
    $proposicao = new Proposicao($_GET['cod-proposicao']);
    $allTemas = Proposicao::allTemas(Aut::$codigo);
    $temas = $proposicao->temas(Aut::$codigo);
    $ret = ['all_temas' => $allTemas, 'temas' => $temas];
} catch (Throwable $e) {
    error_log($ret);
    $ret = ['erro' => true, 'mensagem', $e->getMessage()];
}
printJson($ret);