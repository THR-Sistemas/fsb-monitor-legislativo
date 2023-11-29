<?php
use modelo\Proposicao;

include '../../def.php';
ini_set('memory_limit', -1);
Aut::filtraLogado();
$impacto = $_GET['impacto'] !== '' ? intval($_GET['impacto']) : null;
$search = $_GET['search'] ?: null;
$status = $_GET['status'] ?: null;
$temas = array_values(array_filter(explode(',', $_GET['temas']), function ($t) {
    if($t === '0'){
        return true;
    }
    return $t;
}));
$uf = $_GET['uf'] ?: null;
$municipio = $_GET['municipio'] ?: null;
if ($municipio) {
    [$municipio, $uf] = explode(' - ', $municipio);
}
$proposicoes = Proposicao::load(Aut::$codigo, true, $impacto, $search, $status, $temas, $uf, $municipio);
$out = [
    [
        'Impacto',
        'Descrição do impacto',
        'UF',
        'Município',
        'Tipo',
        'Número',
        'Ano',
        'Status',
        'Temas',
        'Ementa',
        'Explicação',
        'Autores',
        'Partidos autores',
        'Despacho',
        'Regime',
        'Forma de tramitação',
        'Localização',
        'Situação',
        'Relator',
        'Parecer relator',
        'Histórico',
        'Próximos passos',
        'Cenário',
        'Observações',
        'Atuação',
        'Nota técnica',
        'Stakeholders',
        'Canvas',
        'Projetos apensados',
    ]
];
foreach ($proposicoes as $p) {
    $localizacao = null;
    $situacao = null;
    $relator = null;
    $parecerRelator = null;
    $ut = $p['tramitacoes'][0] ?? null;
    if ($ut) {
        $localizacao = $ut['data_tramitacao_h'] . ' ' . $ut['sigla_comissao'];
        $situacao = $ut['data_tramitacao_h'] . ' - ' .
            $ut['sigla_comissao'] . ' - ' .
            $ut['tipo_movimento'] . ' - ' .
            str_replace(['&nbsp;'], [' '], strip_tags($ut['descricao']));
        $situacao = trim($situacao);
        if ($ut['relator']) {
            $relator = $ut['relator'] . '(' . $ut['partido_relator'] . ')';
        }
        if ($relator) {
            $parecerRelator = $localizacao . ' - ' . $relator . ' - ' . $ut['tipo_movimento'];
        } else {
            $parecerRelator = $localizacao . ' - ' . $ut['tipo_movimento'];
        }
    }
    $historico = join('|', array_map(function ($t) {
        return $t['data_tramitacao_h'] . ' - ' .
            $t['tipo_movimento'] . ' - ' .
            $t['sigla_comissao'] . ' - ' .
            $t['relator'];
    }, $p['tramitacoes']));
    $proximosPassos = join('|', array_map(function ($t) {
        return $t['sigla'] . ' - ' . $t['nome'];
    }, $p['comissoes_futuras']));
    $out[] = [
        $p['impacto'],
        $p['descricao_impacto'],
        $p['uf'],
        $p['municipio'],
        $p['tipo'],
        $p['numero'],
        $p['ano'],
        $p['status'],
        join(';', $p['temas']),
        $p['ementa'],
        str_replace(['&nbsp;'], [' '], strip_tags($p['explicacao'] ?? '')),
        join(';', array_map(function ($a) {
            return $a['nome'];
        }, $p['autores'])),
        join(';', array_map(function ($a) {
            return $a['partido'];
        }, $p['autores'])),
        join(' / ', array_map(function ($a) {
            return $a['sigla'];
        }, array_filter($p['despacho'], function ($d) {
            return $d['checked'] == 1;
        }))),
        $p['regime'],
        $p['forma_tramitacao'],
        $localizacao,
        $situacao,
        $relator,
        $parecerRelator,
        $historico,
        $proximosPassos,
        $p['cenario'],
        $p['observacoes'],
        $p['atuacao'],
        $p['nota_tecnica'],
        $p['stakeholders'],
        $p['arquivo'],
        join('|', array_map(function ($projeto) {
            return $projeto['string'];
        }, $p['apensadas'])),
    ];
}
excelFromArray($out, 'proposicoes.xlsx');