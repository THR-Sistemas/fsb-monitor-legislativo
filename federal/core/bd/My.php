<?php

namespace bd;

use Exception;
use mysqli;
use mysqli_result;
use const SERVIDOR;

class My
{
    const ERR_DUPLICIDADE = 1062;
    const ERR_CHAVE_ESTRANGEIRA = 1451;

    public static $dataSourcePadrao;
    private static $conexoes = [];

    /**
     *
     * @param string $dataSource
     * @return mysqli
     * @throws Exception
     */
    public static function con($dataSource = null): mysqli
    {

            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            $confs = conf('mysql');
            $conf = $confs[SERVIDOR] ?? null;
            if ($conf) {
                if (!$dataSource) {
                    $dataSource = self::$dataSourcePadrao ?: array_keys($conf)[0];
                }
                if (!isset(self::$conexoes[$dataSource])) {
                    if (isset($conf[$dataSource])) {
                        $conf = $conf[$dataSource];
                        $mysqli = mysqli_init();
                        $mysqli->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
<<<<<<< Updated upstream
                        $mysqli->real_connect($conf->servidor, $conf->usuario, $conf->senha, 'federal');
=======
                        $mysqli->real_connect('localhost', 'root', 'X#3wKRLxqv@4xX', 'federal');
>>>>>>> Stashed changes
                        //$mysqli->set_scharset('utf8mb4');
                        self::$conexoes[$dataSource] = $mysqli;
                    } else {
                        throw new Exception('Conexão MySQL de nome "' . $dataSource . '" não configurada.');
                    }
                }
                return self::$conexoes[$dataSource];
            } else {
                throw new Exception('Sem conf MySQL para ' . SERVIDOR . '.');
            }
    }

    /**
     * @param mysqli $c
     * @param $nomeProcedure
     * @param $parametros
     * @return mysqli_result|mysqli_result[]
     */
    public static function call(mysqli $c, $nomeProcedure, $parametros)
    {
        $sql = 'CALL ' . $nomeProcedure . '(' . implode(',', My::escapeArray($c, $parametros)) . ')';
        $c->multi_query($sql);
        $ret = [];
        do {
            if ($r = $c->store_result()) {
                $ret[] = $r;
            }
        } while ($c->more_results() && $c->next_result());
        if (count($ret) == 1) {
            return $ret[0];
        }
        return $ret;
    }

    public static function escape(mysqli $c, $dado)
    {
        if ($dado === null) {
            return 'NULL';
        }
        if (is_string($dado)) {
            return "'" . $c->real_escape_string($dado) . "'";
        }
        return $dado;
    }

    public static function escapeArray(mysqli $c, array $dados)
    {
        $ret = [];
        foreach ($dados as $d) {
            $ret[] = self::escape($c, $d);
        }
        return $ret;
    }
}
