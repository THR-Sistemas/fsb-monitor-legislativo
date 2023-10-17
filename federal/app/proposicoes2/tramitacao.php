<?php
use modelo\Proposicao;
use modelo\TipoMovimento;
use modelo\Tramitacao;
use modelo\Usuario;
use templates\GaidoDev;

include '../../def.php';
try {
    Aut::filtraPerfilTrata (Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $codigo = intval($_GET['codigo'] ?? null);
    $codProposicao = intval($_GET['cod-proposicao'] ?? null);
    $codTipoMovimento = null;
    $codComissao = null;
    $nomeComissao = null;
    $codRelator = null;
    $nomeRelator = null;
    $dataTramitacao = date('Y-m-d');
    $dataMovimento = $dataTramitacao;
    $descricao = null;
    $integra = null;
    $tiposMovimento = array_map(function ($t) {
        $t['classe'] = $t['red'] == '1' ? 'red' : '';
        return $t;
    }, TipoMovimento::lista(Aut::$codConta));
    if ($codigo) {
        $tramitacao = new Tramitacao($codigo);
        $codProposicao = $tramitacao->getCodProposicao();
        $codTipoMovimento = $tramitacao->getCodTipoMovimento();
        if ($tramitacao->getCodComissao()) {
            $comissao = $tramitacao->getComissao();
            $codComissao = $comissao->getCodigo();
            $nomeComissao = $comissao->getNome();
        }
        if ($tramitacao->getCodRelator()) {
            $relator = $tramitacao->getRelator();
            $codRelator = $relator->getCodigo();
            $nomeRelator = $relator->getNome();
        }
        $dataTramitacao = $tramitacao->getDataTramitacao();
        $dataMovimento = $tramitacao->getDataMovimento();
        $descricao = $tramitacao->getDescricao();
        $integra = $tramitacao->getIntegra();
    }
    $proposicao = new Proposicao($codProposicao);
    $ultimaTramitacao = $proposicao->tramitacoes()[0] ?? null;
    $uf = $proposicao->getUf();
    $municipio = $proposicao->getMunicipio();
    include "tramitacao.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}