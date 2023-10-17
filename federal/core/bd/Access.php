<?php
namespace bd;

use DateTime;
use DateTimeZone;
use Exception;
use MongoDB\BSON\UTCDateTime;

class Access
{
    const MAX_ROWS = 500;


    /**
     * @param DateTime $ini
     * @param DateTime $fim
     * @return array
     * @throws Exception
     */
    public static function apps(DateTime $ini, DateTime $fim): array
    {
        $c = mongo('MonGo');
        $coll = $c->php->access;
        $cur = $coll->aggregate([
            [
                '$match' => [
                    'data_hora' => ['$gte' => new UTCDateTime($ini), '$lte' => new UTCDateTime($fim)],
                    'usuario.cod_personificador' => null,
                ]
            ],
            ['$group' => ['_id' => '$app', 'f' => ['$sum' => 1]]],
            ['$project' => ['app' => '$_id', '_id' => 0, 'f' => 1]],
            ['$sort' => ['f' => -1]],
        ]);
        $apps = [];
        foreach ($cur as $l) {
            $apps[] = [
                'f' => $l->f,
                'app' => $l->app,
            ];
        }
        return $apps;
    }

    /**
     * @param DateTime $ini
     * @param DateTime $fim
     * @param string $app
     * @return array[]
     * @throws Exception
     */
    public static function subjects(DateTime $ini, DateTime $fim, string $app): array
    {
        $c = mongo('MonGo');
        $coll = $c->php->access;

        $matchStage = [
            '$match' => [
                'data_hora' => ['$gte' => new UTCDateTime($ini), '$lte' => new UTCDateTime($fim)],
                'usuario.cod_personificador' => null,
                'app' => $app,
            ]
        ];

        $cur = $coll->aggregate([
            $matchStage,
            [
                '$group' => [
                    '_id' => '$remote_addr',
                    'f' => ['$sum' => 1],
                ]
            ],
            [
                '$project' => [
                    'remote_addr' => '$_id',
                    '_id' => 0,
                    'f' => 1,
                ]
            ],
            [
                '$sort' => [
                    'f' => -1
                ]
            ]
        ]);
        $ips = [];
        foreach ($cur as $l) {
            $ips[] = [
                'f' => $l->f,
                'remote_addr' => $l->remote_addr,
            ];
        }

        $cur = $coll->aggregate([
            $matchStage,
            [
                '$group' => [
                    '_id' => '$session_id',
                    'f' => ['$sum' => 1],
                ]
            ],
            [
                '$project' => [
                    'session' => '$_id',
                    '_id' => 0,
                    'f' => 1,
                ]
            ],
            [
                '$sort' => [
                    'f' => -1
                ]
            ]
        ]);
        $sessions = [];
        foreach ($cur as $l) {
            $sessions[] = [
                'f' => $l->f,
                'session' => $l->session,
            ];
        }

        $cur = $coll->aggregate([
            $matchStage,
            [
                '$group' => [
                    '_id' => '$user_agent',
                    'f' => ['$sum' => 1],
                ]
            ],
            [
                '$project' => [
                    'user_agent' => '$_id',
                    '_id' => 0,
                    'f' => 1,
                ]
            ],
            [
                '$sort' => [
                    'f' => -1
                ]
            ]
        ]);
        $userAgents = [];
        foreach ($cur as $l) {
            $userAgents[] = [
                'f' => $l->f,
                'user_agent' => $l->user_agent,
            ];
        }

        $cur = $coll->aggregate([
            $matchStage,
            [
                '$group' => [
                    '_id' => '$usuario.nome',
                    'f' => ['$sum' => 1],
                ]
            ],
            [
                '$project' => [
                    'usuario' => '$_id',
                    '_id' => 0,
                    'f' => 1,
                ]
            ],
            [
                '$sort' => [
                    'f' => -1
                ]
            ]
        ]);
        $usuarios = [];
        foreach ($cur as $l) {
            $usuarios[] = [
                'f' => $l->f,
                'usuario' => $l->usuario,
            ];
        }

        return [
            'ips' => $ips,
            'sessions' => $sessions,
            'user_agents' => $userAgents,
            'usuarios' => $usuarios,
        ];
    }

    /**
     * @param DateTime $ini
     * @param DateTime $fim
     * @param string $app
     * @param string $campo
     * @param string $valor
     * @return array
     * @throws Exception
     */
    public static function drill(
        DateTime $ini,
        DateTime $fim,
        string $app,
        string $campo,
        string $valor
    ): array {
        if ($valor == 'null') {
            $valor = null;
        }
        $c = mongo('MonGo');
        $coll = $c->php->access;
        $cur = $coll->find([
            'data_hora' => ['$gte' => new UTCDateTime($ini), '$lte' => new UTCDateTime($fim)],
            'usuario.cod_personificador' => null,
            'app' => $app,
            $campo => $valor,
        ], ['sort' => ['_id' => -1]]);
        $drill = [];
        foreach ($cur as $l) {
            $tz = new DateTimeZone('America/Sao_Paulo');
            $drill[] = [
                '_id' => $l->_id->__toString(),
                'app' => $l->app,
                'host' => $l->host,
                'usuario' => [
                    'codigo' => $l->usuario->codigo ?? null,
                    'nome' => $l->usuario->nome ?? null,
                    'login' => $l->usuario->login ?? null,
                ],
                'remote_addr' => $l->remote_addr,
                'user_agent' => $l->user_agent,
                'request_method' => $l->request_method,
                'request_scheme' => $l->request_scheme,
                'script_name' => $l->script_name,
                'query_string' => $l->query_string,
                'script_filename' => $l->script_filename,
                'session_id' => $l->session_id,
                'data_hora' => $l->data_hora->toDateTime()->setTimeZone($tz)->format('Y-m-d H:i:s'),
                'tempo' => $l->tempo,
                'memoria' => $l->memoria,
            ];
        }
        return array_slice($drill, 0, self::MAX_ROWS);
    }
}
