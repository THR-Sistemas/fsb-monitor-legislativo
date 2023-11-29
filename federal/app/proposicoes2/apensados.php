<?php
use modelo\Proposicao;
use modelo\Tramitacao;
use modelo\Usuario;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraPerfilTrata (Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $codigo = intval($_GET['codigo'] ?? null);
    $proposicao = new Proposicao($codigo);
    Aut::filtraContaTrata($proposicao->getCodConta());
    $apensadas = $proposicao->apensadas();
    include "apensados.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}