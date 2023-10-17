<?php
use modelo\Usuario;

include '../../def.php';
try {
    Aut::filtraLogado();
    $user = new Usuario(Aut::$codigo);
    $conf = $user->getConf();
    $modoVisualizacao = $_GET['modo'] ?? $conf['modo-visualizacao-minha-proposicao'] ?? 'grid';
    if (isset($_GET['modo'])) {
        $conf['modo-visualizacao-minha-proposicao'] = $_GET['modo'];
        $user->alteraConf($conf);
    }
    $ret = [];
} catch (Throwable $e) {
    var_dump($e);exit;
    error_log($e);
    $ret = ['erro' => true, 'mensagem', $e->getMessage()];
}
printJson($ret);