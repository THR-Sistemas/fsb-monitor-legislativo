<?php
use modelo\Proposicao;
use modelo\Tramitacao;
use modelo\Usuario;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraPerfilTrata (Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $codProposicao = intval($_GET['codigo'] ?? null);
    $proposicao = new Proposicao($codProposicao);
    Aut::filtraContaTrata($proposicao->getCodConta());
    $comissoesFuturas = array_map(function ($c){
        $c['classe'] = $c['checked'] == 1 ? 'checked': '';
        return $c;
    }, $proposicao->despacho());
    include "comissoes-futuras.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}