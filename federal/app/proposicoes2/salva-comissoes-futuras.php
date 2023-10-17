<?php
use modelo\Proposicao;
use modelo\Tramitacao;
use modelo\Usuario;

include '../../def.php';
try {
    Aut::filtraPerfil (Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $proposicao = new Proposicao($_POST['cod']);
    Aut::filtraConta($proposicao->getCodConta());
    $cods = array_values(array_filter(explode(',', $_POST['cods']), function ($cod) {
        return $cod != '';
    }));
    $proposicao->salvaComissoesFuturas($cods);
    $ret = [];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);