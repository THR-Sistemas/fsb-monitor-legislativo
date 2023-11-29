<?php
use app\client\AgenteFederalClient;
use modelo\Autor;
use modelo\Comissao;
use modelo\Poder;
use modelo\Proposicao;
use modelo\TipoMovimento;
use modelo\Tramitacao;
use modelo\Usuario;

include '../../../def.php';
try {

    //Apresentação de Proposição
    $codTipoMovimentoPadraoRj = 6;

    Aut::filtraPerfilTrata(Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $p = json_decode($_POST['p'], true);
    $pOld = $p;
    $poder = Poder::SINONIMOS[$p['origem']] ?? Poder::LEGISLATIVO;
    if ($p['uf'] == 'SF') {
        $client = new AgenteFederalClient();
        $res = $client->projetosSearch($p['identificacao'], '');
        if ($res != null && count($res) == 1) {
            $p = $res[0];
        }
    }
    $proposicao = new Proposicao(0);
    $proposicao->setCodConta(Aut::$codConta);
    $proposicao->setPoder($poder);
    $proposicao->setUf($p['uf']);
    $proposicao->setMunicipio($p['municipio']);
    $proposicao->setTipo($p['tipo']);
    $proposicao->setNumero($p['numero']);
    $proposicao->setAno($p['ano']);
    $proposicao->setEmenta($p['ementa']);
    $proposicao->setData($p['data']);
    $proposicao->setDataDiario($p['data_diario']);
    $proposicao->setRegime($p['regime']);
    $proposicao->setFormaTramitacao('apreciacao_plenario');
    $proposicao->setStatus('tramitacao');
    $proposicao->setAcompanhada(true);
    if ($p['uf'] == 'CD') {
        $proposicao->montaIntegra($p['integra']);
    } else {
        $proposicao->montaIntegra($p['link']);
    }
    $proposicao->setLink($p['link'], $p['uf'], $p['codigo']);
    $codAutores = [];
    if (is_array($p['autores'])) {
        foreach ($p['autores'] as $a) {
            $cod = Autor::getOrCreate(Aut::$codConta, $a['nome'], $a['partido'], $a['uf'], $poder);
            if ($cod != 0) {
                $codAutores[] = $cod;
            }
        }
    }
    $proposicao->salva($codAutores, null, null, null);
    if (is_array($p['movimento'])) {
        foreach ($p['movimento'] as $m) {
            if ($m['ambito'] == 'Protocolar') {
                continue;
            }
            $tramitacao = new Tramitacao(0);
            $tramitacao->setCodProposicao($proposicao->getCodigo());
            if ($p['uf'] == 'RJ') {
                $tramitacao->setCodTipoMovimento($codTipoMovimentoPadraoRj);
            } else {
                $tramitacao->setCodTipoMovimento(TipoMovimento::getOrCreate(Aut::$codConta, $m['tipo_movimento']));
            }
            if ($p['uf'] == 'CD') {
                $cod = Comissao::getOrCreate(Aut::$codConta, $m['localizacao'], $m['localizacao'], 'CD', '');
                if ($cod) {
                    $tramitacao->setCodComissao($cod);
                }
            }
            $tramitacao->setDataTramitacao($m['data_tramitacao']);
            $tramitacao->setDataMovimento($m['data_movimento']);
            $tramitacao->setDescricao($m['descricao']);
            $tramitacao->setIntegra($m['integra']);
            $tramitacao->salva(false);
        }
    }
    if (is_array($p['comissoes'])) {
        $codComissoes = [];
        foreach ($p['comissoes'] as $c) {
            if ($c['nome'] == '' && $c['sigla'] == '') {
                continue;
            }
            $cod = Comissao::getOrCreate(Aut::$codConta, $c['nome'], $c['sigla'], $p['uf'], $p['municipio']);
            $codComissoes[] = $cod;
        }
        $proposicao->salvaComissoesFuturas($codComissoes);
    }
    $ret = ['id' => $proposicao->getCodigo()];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);