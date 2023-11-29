<?php
use bd\Formatos;
use modelo\Proposicao;
use modelo\ProposicaoCustomizacao;
use modelo\Tema;
use modelo\Usuario;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraLogadoTrata();
    $admin = in_array(Aut::$perfil, [Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN]);
    $user = new Usuario(Aut::$codigo);
    $conf = $user->getConf();
    $modoVisualizacao = $_GET['modo'] ?? $conf['modo-visualizacao-minha-proposicao'] ?? 'grid';
    $codigo = intval($_GET['codigo']);
    $proposicao = new Proposicao($codigo);
    $clienteAssociado = $proposicao->cliente(Aut::$codigo);
    $associado = $clienteAssociado['associado'] == 1;
    $classeAssociado = $associado ? '' : 'nao-associado';
    $temas = $proposicao->temas(Aut::$codigo);
    $rotuloTemas = 'Tema';
    if (count($temas) > 1) {
        $rotuloTemas = 'Temas';
    }
    $ementa = $proposicao->getEmenta();
    $link = $proposicao->getLink();
    $data = Formatos::dataApp($proposicao->getData());
    $dataDiario = Formatos::dataApp($proposicao->getDataDiario());
    $status = Proposicao::STATI[$proposicao->getStatus()];
    $regime = Proposicao::REGIMES[$proposicao->getRegime()];
    $formaTramitacao = Proposicao::FORMAS_TRAMITACAO[$proposicao->getFormaTramitacao()];
    $autores = array_map(function ($a) {
        if (!$a['partido']) {
            return $a['nome'];
        }
        return "{$a['nome']} ({$a['partido']})";
    }, $proposicao->autores());
    $rotuloAutores = 'Autor';
    if (count($autores) > 1) {
        $rotuloAutores = 'Autores';
    }

    $setores = $proposicao->setores();
    $rotuloSetores = 'Setor';
    if (count($setores) > 1) {
        $rotuloSetores = 'Setores';
    }

    $segmentos = array_values(array_filter($proposicao->segmentos(), function ($s) {
        return $s['sel'];
    }));
    $rotuloSegmentos = 'Segmento';
    if (count($segmentos) > 1) {
        $rotuloSegmentos = 'Segmentos';
    }

    $assuntos = array_values(array_filter($proposicao->assuntos(), function ($a) {
        return $a['sel'];
    }));
    $rotuloAssuntos = 'Assunto';
    if (count($assuntos) > 1) {
        $rotuloAssuntos = 'Assuntos';
    }

    $integra = $proposicao->getIntegra();
    $explicacao = $proposicao->getExplicacao();

    $tramitacoes = $proposicao->tramitacoes();
    $n = count($tramitacoes);
    $rotuloTramitacoes = 'Tramitação';
    if (count($tramitacoes) > 1) {
        $rotuloTramitacoes = 'Tramitações';
    }

    $comissoesFuturas = array_values(array_filter($proposicao->despacho(), function ($c) {
        return $c['checked'];
    }));
    $rotuloComissoesFuturas = 'Comissão futura';
    if (count($comissoesFuturas) > 1) {
        $rotuloComissoesFuturas = 'Comissões futuras';
    }

    $apensadas = $proposicao->apensadas();
    $rotuloApensadas = 'Proposição apensada';
    if (count($apensadas) > 1) {
        $rotuloApensadas = 'Proposições apensadas';
    }

    $pc = new ProposicaoCustomizacao($codigo, Aut::$codigo);
    $impacto = $pc->getImpacto();
    $descricaoImpacto = $pc->getDescricaoImpacto();
    $stakeholders = $pc->getStakeholders();
    $cenario = $pc->getCenario();
    $observacoes = $pc->getObservacoes();
    $atuacao = $pc->getAtuacao();
    $notaTecnica = $pc->getNotaTecnica();
    $arquivo = $pc->getFullArquivo();
    if (in_array($proposicao->getStatus(), ['arquivado', 'norma'])) {
        $modoVisualizacao .= ' arquivado-norma';
    }
    include "proposicao.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}