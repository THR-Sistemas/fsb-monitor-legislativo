<?php
use app\client\AgenteFederalClient;
use modelo\Usuario;

include '../../def.php';
try {
    Aut::filtraPerfil(Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $client = new AgenteFederalClient();
    if ($_POST['id']) {
        $client->proposicaoAltera(
            $_POST['id'],
            $_POST['numero'],
            $_POST['ano'],
            $_POST['abrangencia'],
            $_POST['tipo'],
            $_POST['link'],
            $_POST['prioridade'],
        );
        $id = $_POST['id'];
    } else {
        $r = $client->proposicaoInsere(
            $_POST['numero'],
            $_POST['ano'],
            $_POST['abrangencia'],
            $_POST['tipo'],
            $_POST['link'],
            $_POST['prioridade'],
        );
        $id = $r['id'];
    }
    $ret = ['id' => $id];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);