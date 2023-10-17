<?php
namespace app\client;

use client\Rest;
use Exception;
use function http_build_query;

class Reporter extends Rest
{
    const URL_BASE = 'https://reporter.gaido.dev';
    const TOKEN = 'z9KpyRtd';

    public function __construct()
    {
        parent::__construct(self::URL_BASE, self::TOKEN);
    }

    /**
     * @return string
     * @throws Exception
     */
    public function hello(): string
    {
        return $this->get('/hello');
    }

    /**
     * @param string|null $ini Formato YYYY-MM-DDTHH:MM:SS
     * @param string|null $fim Formato YYYY-MM-DDTHH:MM:SS
     * @return array
     * @throws Exception
     */
    public function hostNames(?string $ini = null, ?string $fim = null): array
    {
        $pars = http_build_query([
            'ini' => $ini,
            'fim' => $fim,
        ]);
        return $this->json($this->get('/hostnames?' . $pars));
    }

    /**
     * @param string|null $ini
     * @param string|null $fim
     * @return array
     * @throws Exception
     */
    public function fileNames(?string $ini = null, ?string $fim = null): array
    {
        $pars = http_build_query([
            'ini' => $ini,
            'fim' => $fim,
        ]);
        return $this->json($this->get('/filenames?' . $pars));
    }

    /**
     * @param string|null $search
     * @param string|null $ini
     * @param string|null $fim
     * @param bool $asc
     * @param int $limit
     * @return array
     * @throws Exception
     */
    public function lines(
        ?string $search = null,
        ?string $ini = null,
        ?string $fim = null,
        bool $asc = false,
        int $limit = 1000,
    ): array {
        $pars = http_build_query([
            'search' => $search,
            'ini' => $ini,
            'fim' => $fim,
            'asc' => $asc ? 'true' : 'false',
            'limit' => $limit,
        ]);
        return $this->json($this->get('/lines?' . $pars));
    }

    /**
     * @param string $id
     * @param bool $asc
     * @param int $limit
     * @return array
     * @throws Exception
     */
    public function linesNear(string $id, bool $asc = false, int $limit = 1000): array
    {
        $pars = http_build_query([
            'id' => $id,
            'asc' => $asc ? 'true' : 'false',
            'limit' => $limit,
        ]);
        return $this->json($this->get('/lines/near?' . $pars));
    }
}