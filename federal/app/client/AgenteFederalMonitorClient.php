<?php

namespace app\client;

class AgenteFederalMonitorClient
{
    const URL_BASE = 'https://agentefederal.gaido.dev';
    const TOKEN = 'u24UL3XxPmtmXpcV';

    /**
     * @var resource
     */
    private $ch;

    /**
     * CncClient constructor.
     */
    public function __construct()
    {
        $this->ch = curl_init();
        curl_setopt($this->ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($this->ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($this->ch, CURLOPT_ENCODING, 'gzip');
        curl_setopt($this->ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . self::TOKEN,
        ]);
    }

    private function get(string $endpoint)
    {
        curl_setopt($this->ch, CURLOPT_CUSTOMREQUEST, 'GET');
        curl_setopt($this->ch, CURLOPT_POSTFIELDS, false);
        curl_setopt($this->ch, CURLOPT_URL, self::URL_BASE . $endpoint);
        return curl_exec($this->ch);
    }

    private function post(string $endpoint, $body = null)
    {
        curl_setopt($this->ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($this->ch, CURLOPT_POSTFIELDS, $body);
        curl_setopt($this->ch, CURLOPT_URL, self::URL_BASE . $endpoint);
        return curl_exec($this->ch);
    }

    private function put(string $endpoint, $body = false)
    {
        curl_setopt($this->ch, CURLOPT_CUSTOMREQUEST, 'PUT');
        curl_setopt($this->ch, CURLOPT_POSTFIELDS, $body);
        curl_setopt($this->ch, CURLOPT_URL, self::URL_BASE . $endpoint);
        return curl_exec($this->ch);
    }

    private function json(string $jsonString)
    {
        return json_decode($jsonString, true);
    }

    private function code(): int
    {
        return curl_getinfo($this->ch, CURLINFO_HTTP_CODE);
    }

    public function hello(): string
    {
        return $this->get('/hello');
    }

    public function proposicao(
        string $casa,
        string $siglaTipo,
        int $numero,
        int $ano,
        bool $interessante
    ): array {
        $qs = http_build_query([
            'casa' => $casa,
            'sigla_tipo' => $siglaTipo,
            'numero' => $numero,
            'ano' => $ano,
            'interessante' => $interessante ? 'true' : 'false',
        ]);
        return $this->json($this->get('/proposicao?' . $qs));
    }

    /**
     * @param array $proposicoes
     * @param bool $interessante
     * @return array
     * @throws Exception
     */
    public function proposicoes(array $proposicoes, bool $interessante): array
    {
        $interessante = $interessante ? 'true' : 'false';
        $body = json_encode($proposicoes, JSON_PRETTY_PRINT);
        $res = $this->post('/proposicoes?interessante=' . $interessante, $body);
        if ($this->code() != 200) {
            throw new Exception('proposicoes: status not 200');
        }
        $r = $this->json($res);
        if (!$r) {
            throw new Exception('proposicoes: return not json');
        }
        return $r;
    }

    /**
     * @param array $proposicoes
     * @param bool $interessante
     * @return array
     * @throws Exception
     */
    public function proposicoesAsync(array $proposicoes, bool $interessante): array
    {
        $interessante = $interessante ? 'true' : 'false';
        $body = json_encode($proposicoes, JSON_PRETTY_PRINT);
        $res = $this->post('/proposicoes/async?interessante=' . $interessante, $body);
        if ($this->code() != 200) {
            throw new Exception('proposicoes async: ' . $res);
        }
        $r = $this->json($res);
        if (!$r) {
            throw new Exception('proposicoes async: return not json');
        }
        return $r;
    }

    public function proposicoesAsyncGet(string $id): array
    {
        $res = $this->get('/proposicoes/async/' . $id);
        if ($this->code() != 200) {
            throw new Exception('proposicoes async get: ' . $res);
        }
        $r = $this->json($res);
        if (!$r) {
            throw new Exception('proposicoes async get: return not json');
        }
        return $r;
    }

    /**
     * @param string $casa
     * @param string $ini
     * @param string $fim
     * @return array
     * @throws Exception
     */
    public function proposicoesNovas(string $casa, string $ini, string $fim): array
    {
        $qs = http_build_query([
            'casa' => $casa,
            'ini' => $ini,
            'fim' => $fim,
        ]);
        $res = $this->get('/proposicoes/novas?' . $qs);
        if ($this->code() != 200) {
            throw new Exception('proposicoes novas: ' . $res);
        }
        $r = $this->json($res);
        if (!$r) {
            throw new Exception('proposicoes novas: return not json');
        }
        return $r;
    }

    /**
     * @param string $casa
     * @return array
     * @throws Exception
     */
    public function proposicoesInteressantes(string $casa): array
    {
        $qs = http_build_query([
            'casa' => $casa,
        ]);
        $res = $this->get('/proposicoes/interessantes?' . $qs);
        if ($this->code() != 200) {
            throw new Exception('proposicoes interessantes: ' . $res);
        }
        $r = $this->json($res);
        if (!$r) {
            throw new Exception('proposicoes interessantes: return not json');
        }
        return $r;
    }
}