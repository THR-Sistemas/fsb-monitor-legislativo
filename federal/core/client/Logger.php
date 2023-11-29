<?php

namespace client;

use function http_build_query;

class Logger extends Rest74
{
    const URL_BASE = 'http://localhost:4022';
//    const URL_BASE = 'https://logger.gaido.dev';
    const TOKEN = 'hCY3YYcq';

    public function __construct()
    {
        parent::__construct(self::URL_BASE, self::TOKEN);
    }

    /**
     * @param string $ini
     * @param string $fim
     * @return array
     * @throws \Exception
     */
    public function accessApps(string $ini, string $fim): array
    {
        $pars = http_build_query([
            'ini' => $ini,
            'fim' => $fim,
        ]);
        return $this->json($this->get('/access-apps?' . $pars));
    }
}