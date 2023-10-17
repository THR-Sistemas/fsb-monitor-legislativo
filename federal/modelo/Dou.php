<?php
namespace modelo;

use app\client\AgenteFederalClient;
use DateTime;
use Exception;
use function array_values;
use function count;
use function implode;
use function usort;

class Dou
{
    const MESES = [
        '01' => 'jan',
        '02' => 'fev',
        '03' => 'mar',
        '04' => 'abr',
        '05' => 'mai',
        '06' => 'jun',
        '07' => 'jul',
        '08' => 'ago',
        '09' => 'set',
        '10' => 'out',
        '11' => 'nov',
        '12' => 'dez',
    ];
    const DIAS_SEMANA = [
        1 => 'seg',
        2 => 'ter',
        3 => 'qua',
        4 => 'qui',
        5 => 'sex',
        6 => 'sáb',
        7 => 'dom',
    ];

    /**
     * @return array
     * @throws Exception
     */
    public static function lista(): array
    {
        $client = new AgenteFederalClient();
        $dous = $client->dous();
        $ret = [];
        foreach ($dous as $dou) {
            $dia = self::dia($dou['data']);
            if (!isset($ret[$dia])) {
                $ret[$dia] = [
                    'data' => $dou['data'],
                    'dia' => $dia,
                    'secoes' => [],
                ];
            }
            $ret[$dia]['secoes'][] = [
                'secao' => $dou['secao'],
                'arts' => $dou['arts'],
                'cruz' => $dou['cruz'],
            ];
        }
        return array_values($ret);
    }

    /**
     * Isto não é de fato os dados do DOU. É apenas a árvore de órgãos com seus artigos.
     * Decidi não usar mais isso no programa, mas foi tão complexo construir esta árvore que
     * deixarei tombado como patrimônio histórico, hehe.
     *
     * @param string $data
     * @param string $secao
     * @return array
     * @throws Exception
     */
    public static function getOld(string $data, string $secao): array
    {
        $client = new AgenteFederalClient();
        $dou = $client->dou($data, $secao);
        $dou['dia'] = self::dia($dou['data']);
        $arvore = [];
        foreach ($dou['arts'] as $a) {
            $no = &$arvore;
            $last = count($a['hierarquia']) - 1;
            foreach ($a['hierarquia'] as $i => $h) {
                if (!isset($no[$h])) {
                    $no[$h] = [
                        'nome' => $h,
                        'nos' => [],
                    ];
                }
                if ($i == $last) {
                    $no[$h]['arts'][] = $a;
                    unset($no[$h]['nos']);
                } else {
                    $no = &$no[$h]['nos'];
                }
            }
        }
        return self::nodeValues($arvore);
    }

    public static function get(string $data, string $secao): array
    {
        $client = new AgenteFederalClient();
        $dou = $client->dou($data, $secao);
        $dou['dia'] = self::dia($dou['data']);
        return $dou;
    }

    /**
     * @param string $data
     * @return string
     * @throws Exception
     */
    public static function dia(string $data): string
    {
        $data = new DateTime($data);
        return $data->format('d') . '/' .
            self::MESES[$data->format('m')] . ' ' .
            self::DIAS_SEMANA[$data->format('w')];
    }

    public static function cruza(string $data, string $secao, array $termos): string
    {
        $client = new AgenteFederalClient();
        return $client->douCruza($data, $secao, $termos);
    }

    public static function excluiCruzamento(string $id)
    {
        $client = new AgenteFederalClient();
        $client->douCruzamentoDel($id);
    }

    public static function cruzamentos(string $data, string $secao): array
    {
        $client = new AgenteFederalClient();
        return $client->douCruzamentos($data, $secao);
    }

    public static function cruzamento(string $id): array
    {
        $client = new AgenteFederalClient();
        $cruz = $client->douCruzamento($id);
        foreach ($cruz['res'] as &$art) {
            $art['hierarquia_s'] = implode(',', $art['hierarquia']);
            $art['hierarquia_h'] = implode('<span> &gt; </span>', $art['hierarquia']);
            if ($art['termos'] == null) {
                $art['termos'] = [];
            }
        }
        unset($art);
        usort($cruz['res'], function ($a, $b) {
            if ($a['hierarquia_s'] < $b['hierarquia_s']) {
                return -1;
            }
            if ($a['hierarquia_s'] > $b['hierarquia_s']) {
                return 1;
            }
            return 0;
        });
        return $cruz;
    }

    private static function nodeValues($tree): array
    {
        $tree = array_values($tree);
        foreach ($tree as &$el) {
            if (isset($el['nos'])) {
                $el['nos'] = self::nodeValues($el['nos']);
            }
        }
        unset($el);
        return $tree;
    }

    /**
     * @param string $idc
     * @param string $idr
     * @param bool $incluido
     * @throws Exception
     */
    public static function cruzamentoIncluiRes(string $idc, string $idr, bool $incluido)
    {
        $client = new AgenteFederalClient();
        $client->douCruzamentoIncluiRes($idc, $idr, $incluido);
    }

    public static function cruzamentoHash(string $hash): array
    {
        $client = new AgenteFederalClient();
        $cruz = $client->douCruzamentoHash($hash);
        foreach ($cruz['res'] as &$art) {
            $art['hierarquia_h'] = implode('<span> &gt; </span>', $art['hierarquia']);
            $art['hierarquia_s'] = implode(',', $art['hierarquia']);
            if ($art['termos'] == null) {
                $art['termos'] = [];
            }
        }
        unset($art);
        usort($cruz['res'], function ($a, $b) {
            if ($a['hierarquia_s'] < $b['hierarquia_s']) {
                return -1;
            }
            if ($a['hierarquia_s'] > $b['hierarquia_s']) {
                return 1;
            }
            return 0;
        });
        return $cruz;
    }

}