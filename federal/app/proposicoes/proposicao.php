<?php
use app\client\AgenteFederalClient;
use modelo\Usuario;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraPerfilTrata(Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $client = new AgenteFederalClient();
    $id = $_GET['id'] ?? null;
    $titulo = 'Nova proposição';
    $tipo = null;
    $numero = null;
    $ano = null;
    $abrangencia = null;
    $link = null;
    $prioridade = 1;
    if ($id) {
        $proposicao = $client->proposicaoLista($id);
        $titulo = 'Alterar proposição';
        $tipo = $proposicao['tipo'];
        $numero = $proposicao['numero'];
        $ano = $proposicao['ano'];
        $abrangencia = $proposicao['abrangencia'];
        $link = $proposicao['link'];
        $prioridade = $proposicao['prioridade'];
    }
    include "proposicao.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}