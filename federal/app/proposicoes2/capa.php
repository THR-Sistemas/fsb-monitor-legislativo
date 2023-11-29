<?php
use modelo\Assunto;
use modelo\Autor;
use modelo\Poder;
use modelo\Proposicao;
use modelo\Segmento;
use modelo\Setor;
use modelo\Tipo;
use modelo\Usuario;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraPerfilTrata(Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $poderes = Poder::ALL;
    $ufs = Autor::ufs(Aut::$codConta);
    $tipos = Tipo::lista(Aut::$codConta);
    $stati = Proposicao::STATI;
    $regimes = Proposicao::REGIMES;
    $formasTramitacao = Proposicao::FORMAS_TRAMITACAO;
    $setores = Setor::ALL;
    $segmentos = Segmento::lista(Aut::$codConta);
    $assuntos = Assunto::lista(Aut::$codConta);
    $codigo = intval($_GET['codigo'] ?? null);
    $municipio = null;
    $poder = Poder::LEGISLATIVO;
    $uf = null;
    $tipo = null;
    $numero = null;
    $ano = null;
    $ementa = null;
    $acompanhada = true;
    $data = null;
    $dataDiario = null;
    $status = null;
    $regime = null;
    $formaTramitacao = null;
    $integra = null;
    $explicacao = null;
    $link = null;
    $setoresSelecionados = [];
    $criacao = null;
    if ($codigo) {
        $proposicao = new Proposicao($codigo);
        $municipio = $proposicao->getMunicipio();
        $poder = $proposicao->getPoder();
        $uf = $proposicao->getUf();
        $tipo = $proposicao->getTipo();
        $numero = $proposicao->getNumero();
        $ano = $proposicao->getAno();
        $ementa = $proposicao->getEmenta();
        $acompanhada = $proposicao->isAcompanhada();
        $data = $proposicao->getData();
        $dataDiario = $proposicao->getDataDiario();
        $status = $proposicao->getStatus();
        $regime = $proposicao->getRegime();
        $formaTramitacao = $proposicao->getFormaTramitacao();
        $integra = $proposicao->getIntegra();
        $explicacao = $proposicao->getExplicacao();
        $link = $proposicao->getLink();
        $setoresSelecionados = $proposicao->setores();
        $segmentos = $proposicao->segmentos();
        $assuntos = $proposicao->assuntos();
        $criacao = $proposicao->getCriacao();
    }
    include "capa.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}