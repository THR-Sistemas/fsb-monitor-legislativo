<?php
namespace bd;

class SQLServerFactory
{
    private static $conexoes = [];

    /**
     * @param null|string $dataSource
     * @return false|mixed|resource
     * @throws \Exception
     */
    public static function con($dataSource = null)
    {
        $conf = conf('sqlserver')[SERVIDOR];
        if (!$dataSource) {
            $dataSource = array_keys($conf)[0];
        }
        if (!isset($conf[$dataSource])) {
            throw new \Exception('Configuração de banco SQL Server não existente.');
        }
        if (isset(self::$conexoes[$dataSource])) {
            return self::$conexoes[$dataSource];
        }
        $con = sqlsrv_connect($conf[$dataSource]['servidor'], [
            "Database" => $conf[$dataSource]['banco'],
            "UID" => $conf[$dataSource]['usuario'],
            "PWD" => $conf[$dataSource]['senha'],
        ]);
        if ($con === false) {
            throw new \Exception(sqlsrv_errors());
        }
        self::$conexoes[$dataSource] = $con;
        return $con;
    }

    /**
     * @param $con
     * @param $query
     * @return bool|resource
     * @throws \Exception
     */
    public static function query($con, $query)
    {
        $r = sqlsrv_query($con, $query);
        if ($r === false) {
            throw new \Exception(sqlsrv_errors());
        }
        return $r;
    }

}