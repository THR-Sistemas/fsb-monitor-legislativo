<?php
namespace datahora;

use DateTime;
use DateInterval;
use Exception;
use function intval;

class DataHora
{
    const MESES = [
        '1' => 'JANEIRO',
        '2' => 'FEVEREIRO',
        '3' => 'MARÇO',
        '4' => 'ABRIL',
        '5' => 'MAIO',
        '6' => 'JUNHO',
        '7' => 'JULHO',
        '8' => 'AGOSTO',
        '9' => 'SETEMBRO',
        '10' => 'OUTUBRO',
        '11' => 'NOVEMBRO',
        '12' => 'DEZEMBRO',
    ];

    public static function dataOuFimMes(string $data): string
    {
        $d = new DateTime($data);
        $dataFormatada = $d->format('Y-m-d');
        if ($data != $dataFormatada) {
            $d = new DateTime(substr($data, 0, 7) . '-01');
            $d->modify('last day of this month');
            return $d->format('Y-m-d');
        }
        return $data;
    }

    public static function diaExtenso(DateTime $d): string
    {
        $dia = $d->format('j');
        $mes = self::MESES[$d->format('n')];
        $ano = $d->format('Y');
        return "$dia de $mes de $ano";
    }

    /** Retorna um array de datas com distância de um mês entre si representando mensalidades.
     * Enquanto uma data cair num final de semana ou feriado, ela é avançada em um dia. A data subsequente
     * a uma data avançada terá, com isso, uma distância menor que um mês.
     * @param string $dataInicial Data no formato yyyy-mm-dd
     * @param int $meses
     * @return array
     * @throws Exception
     */
    public static function mensalidades(string $dataInicial, int $meses): array
    {
        $dataAnos = new DateTime($dataInicial);
        $anoInicial = $dataAnos->format('Y');
        $dataAnos->add(new DateInterval('P' . $meses . 'M'));
        $anoFinal = intval($dataAnos->format('Y')) + 1;
        $client = new CncClient();
        $f = $client->feriados($anoInicial, $anoFinal);
        $feriados = [];
        foreach ($f as $feriado) {
            $feriados[$feriado] = true;
        }
        $d = new DateTime($dataInicial);
        $mensalidades = [];
        for ($i = 0; $i < $meses; $i++) {
            $d2 = clone $d;
            $data = $d->format('Y-m-d');
            $diaSemana = $d->format('w');
            while ($diaSemana == '0' || $diaSemana == '6' || isset($feriados[$data])) {
                $d2->add(new DateInterval('P1D'));
                $data = $d2->format('Y-m-d');
                $diaSemana = $d2->format('w');
            }
            $mensalidades[] = $data;
            $d->add(new DateInterval('P1M'));
        }
        return $mensalidades;
    }

    /**
     * @param string $modo
     * @param string|null $data
     * @return string[]
     * @throws Exception
     */
    public static function iniFim(string $modo, ?string $data = null): array
    {
        $dia = new DateTime($data ?? null);
        switch ($modo) {
            case 'dia':
                $ini = $dia->format('Y-m-d') . ' 00:00:00';
                $fim = $dia->format('Y-m-d') . ' 23:59:59';
                break;
            case 'semana':
                if ($dia->format('w') != 0) {
                    $dia->modify('sunday this week')->modify('-7 day');
                }
                $ini = $dia->format('Y-m-d') . ' 00:00:00';
                $dia->modify('+6 day');
                $fim = $dia->format('Y-m-d') . ' 23:59:59';
                break;
            case 'mes':
                $dia->modify('first day of this month');
                $ini = $dia->format('Y-m-d') . ' 00:00:00';
                $dia->modify('last day of this month');
                $fim = $dia->format('Y-m-d') . ' 23:59:59';
                break;
            case 'ano':
                $ini = $dia->format('Y-01-01') . ' 00:00:00';
                $fim = $dia->format('Y-12-31') . ' 23:59:59';
                break;
            default:
                throw new Exception('modo inválido');
        }
        return ['ini' => $ini, 'fim' => $fim];
    }

    public static function horas(DateInterval $di): string
    {
        $days = intval($di->format('%a'));
        $hours = 24 * $days + $di->h;
        $minutos = $di->format('%I');
        if ($hours > 0) {
            return "{$hours}h{$minutos}m";
        }
        return "{$minutos}m";
    }
}