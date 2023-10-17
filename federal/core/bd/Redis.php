<?php
namespace bd;

use Predis\Client;
use Exception;

class Redis
{

    /**
     * @var Client|null
     */
    private static ?Client $predis = null;


    /**
     * @return void
     */
    public static function ini(): void
    {
//        include RAIZ . '/../lib/predis-1.1/autoload.php';
//        include RAIZ . '/../lib/predis-1.1.6/autoload.php';
//        include RAIZ . '/../lib/predis-1.1.10/autoload.php';
        include RAIZ . '/../lib/predis-2.1.1/autoload.php';
    }

    /**
     * @return Client
     * @throws Exception
     */
    public static function con(): Client
    {
        if (!self::$predis) {
            $conf = conf('redis')[SERVIDOR];
            self::$predis = new Client($conf['parameters'], ['prefix' => APP . ':']);
            if ($conf['auth']) {
                self::$predis->auth($conf['auth']);
            }
        }
        return self::$predis;
    }

    /**
     * @param $predis Client
     * @param $pattern
     */
    public static function delKeys($predis, $pattern)
    {
        $keys = $predis->keys($pattern);
        foreach ($keys as $key) {
            $k = str_replace(APP . ':', '', $key);
            $predis->del($k);
        }
    }
}