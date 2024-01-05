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

    private static $dataSourceDefault = null;
    private static $connections = [];

    /**
     * Establishes a MySQL connection.
     *
     * @param string $dataSource Name of the data source.
     * @return mysqli MySQLi object on success.
     * @throws Exception If unable to connect or if configuration is missing.
     */
    public static function con($dataSource = null): mysqli
    {
        \mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        $confs = conf('mysql');
        $config = $confs[SERVIDOR] ?? null;

        if (!$config) {
            throw new Exception('No MySQL configuration for ' . SERVER_CONSTANT . '.');
        }

        if (!$dataSource) {
            $dataSource = self::$dataSourceDefault ?: array_keys($config)[0];
        }

        if (!isset(self::$connections[$dataSource])) {
            if (isset($config[$dataSource])) {
                $config = $config[$dataSource];
                // var_dump($config);
                $mysqli = new mysqli($config['servidor'], $config['usuario'], $config['senha'], $config['banco']);
                // var_dump($mysqli);
                if ($mysqli->connect_error) {
                    throw new Exception('Connection failed: ' . $mysqli->connect_error);
                }

                self::$connections[$dataSource] = $mysqli;
            } else {
                throw new Exception('MySQL connection named "' . $dataSource . '" is not configured.');
            }
        }

        return self::$connections[$dataSource];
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
