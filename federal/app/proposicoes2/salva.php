<?php
use modelo\Proposicao;
use modelo\Usuario;

include '../../def.php';
try {
    Aut::filtraPerfil (Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $codigo = intval($_POST['codigo'] ?? 0);
    $proposicao = new Proposicao($codigo);
    if ($codigo) {
        Aut::filtraConta($proposicao->getCodConta());
    } else {
        $proposicao->setCodConta(Aut::$codConta);
    }
    $proposicao->setPoder($_POST['poder']);
    $proposicao->setUf($_POST['uf']);
    $proposicao->setMunicipio($_POST['municipio']);
    $proposicao->setTipo($_POST['tipo']);
    $proposicao->setNumero($_POST['numero']);
    $proposicao->setAno($_POST['ano']);
    $proposicao->setEmenta($_POST['ementa']);
    $proposicao->setData($_POST['data']);
    $proposicao->setDataDiario($_POST['data-diario']);
    $proposicao->setRegime($_POST['regime']);
    $proposicao->setFormaTramitacao($_POST['forma-tramitacao']);
    $proposicao->setStatus($_POST['status']);
    $proposicao->setAcompanhada($_POST['acompanhada'] == '1');
    $proposicao->setIntegra($_POST['integra']);
    $proposicao->setExplicacao($_POST['explicacao']);
    $proposicao->setLink($_POST['link'], null, null);
    $autores = array_values(array_filter(explode(',', $_POST['autores'] ?? ''), function ($cod) {
        if ($cod) {
            return true;
        }
        return false;
    }));
    $proposicao->salva($autores, $_POST['setor'] ?? [], $_POST['segmento'] ?? [], $_POST['assunto'] ?? []);
    $ret = ['id' => $proposicao->getCodigo()];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);