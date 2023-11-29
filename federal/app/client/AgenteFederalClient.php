<?php

namespace app\client;

use function curl_exec;
use function http_build_query;
use function json_encode;
use const JSON_PRETTY_PRINT;
use Exception;

class AgenteFederalClient
{

    const URL_BASE = 'https://agentefederal.monitorlegislativo.com.br';
//    const URL_BASE = 'http://localhost:4016';
//    const URL_BASE = 'http://167.99.55.99:4016';
    const TOKEN = 'VkxudqMmJTgFfufD';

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

    /**
     * @param string $endpoint
     * @return bool|string
     * @throws Exception
     */
    private function get(string $endpoint)
    {
        curl_setopt($this->ch, CURLOPT_CUSTOMREQUEST, 'GET');
        curl_setopt($this->ch, CURLOPT_POSTFIELDS, false);
        curl_setopt($this->ch, CURLOPT_URL, self::URL_BASE . $endpoint);
        $ret = curl_exec($this->ch);
        if ($this->code() == 429) {
            throw new Exception('too many requests');
        }
        return $ret;
    }

    /**
     * @param string $endpoint
     * @param $body
     * @return bool|string
     * @throws Exception
     */
    private function post(string $endpoint, $body = null)
    {
        curl_setopt($this->ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($this->ch, CURLOPT_POSTFIELDS, $body);
        curl_setopt($this->ch, CURLOPT_URL, self::URL_BASE . $endpoint);
        $ret = curl_exec($this->ch);
        if ($this->code() == 429) {
            throw new Exception('too many requests');
        }
        return $ret;
    }

    /**
     * @param string $endpoint
     * @param $body
     * @return bool|string
     * @throws Exception
     */
    private function put(string $endpoint, $body = false)
    {
        curl_setopt($this->ch, CURLOPT_CUSTOMREQUEST, 'PUT');
        curl_setopt($this->ch, CURLOPT_POSTFIELDS, $body);
        curl_setopt($this->ch, CURLOPT_URL, self::URL_BASE . $endpoint);
        $ret = curl_exec($this->ch);
        if ($this->code() == 429) {
            throw new Exception('too many requests');
        }
        return $ret;
    }

    /**
     * @param string $endpoint
     * @param $body
     * @return bool|string
     * @throws Exception
     */
    private function delete(string $endpoint, $body = false)
    {
        curl_setopt($this->ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
        if ($body) {
            curl_setopt($this->ch, CURLOPT_POSTFIELDS, $body);
        } else {
            curl_setopt($this->ch, CURLOPT_POSTFIELDS, null);
        }
        curl_setopt($this->ch, CURLOPT_URL, self::URL_BASE . $endpoint);
        $ret = curl_exec($this->ch);
        if ($this->code() == 429) {
            throw new Exception('too many requests');
        }
        return $ret;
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

    public function proposicoesModificadas()
    {
        return $this->json($this->get('/proposicoes/modificadas'));
    }

    public function proposicaoModificadaLida(string $id)
    {
        return $this->json($this->put('/proposicoes/modificadas/lida/' . $id));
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

    /**
     * @param int $numero
     * @param int $ano
     * @param string $abrangencia
     * @param string $tipo
     * @param string $link
     * @return array
     * @throws Exception
     */
    public function proposicaoInsere(
        int $numero,
        int $ano,
        string $abrangencia,
        string $tipo,
        string $link,
        int $prioridade
    ): array {
        $body = json_encode([
            'numero' => $numero,
            'ano' => $ano,
            'abrangencia' => $abrangencia,
            'tipo' => $tipo,
            'link' => $link,
            'prioridade' => $prioridade,
        ], JSON_PRETTY_PRINT);
        $res = $this->post('/proposicoes/insere', $body);
        if ($this->code() != 200) {
            throw new Exception('proposição insere: ' . $res);
        }
        $r = $this->json($res);
        if (!$r) {
            throw new Exception('proposicoes interessantes: return not json');
        }
        return $r;
    }

    /**
     * @param string $id
     * @param int $numero
     * @param int $ano
     * @param string $abrangencia
     * @param string $tipo
     * @param string $link
     * @param int $prioridade
     * @return void
     * @throws Exception
     */
    public function proposicaoAltera(
        string $id,
        int $numero,
        int $ano,
        string $abrangencia,
        string $tipo,
        string $link,
        int $prioridade
    ): void {
        $body = json_encode([
            'id' => $id,
            'numero' => $numero,
            'ano' => $ano,
            'abrangencia' => $abrangencia,
            'tipo' => $tipo,
            'link' => $link,
            'prioridade' => $prioridade,
        ], JSON_PRETTY_PRINT);
        $res = $this->put('/proposicoes/altera', $body);
        if ($this->code() != 200) {
            throw new Exception('proposição insere: ' . $res);
        }
    }

    /**
     * @param string $id
     * @param int $prioridade
     * @return void
     * @throws Exception
     */
    public function proposicaoAlteraPrioridade(string $id, int $prioridade)
    {
        $body = json_encode([
            'id' => $id,
            'prioridade' => $prioridade,
        ], JSON_PRETTY_PRINT);
        $res = $this->put('/proposicoes/altera-prioridade', $body);
        if ($this->code() != 200) {
            throw new Exception('proposição altera prioridade: ' . $res);
        }
    }

    /**
     * @param string $ordem
     * @return array
     * @throws Exception
     */
    public function proposicoesLista(string $ordem): array
    {
        $res = $this->get('/proposicoes/lista?ordem=' . $ordem);
        if ($this->code() != 200) {
            throw new Exception('proposições lista: ' . $res);
        }
        $r = $this->json($res);
        if (!$r) {
            throw new Exception('proposicoes lista: return not json');
        }
        return $r;
    }

    /**
     * @param string $id
     * @return array
     * @throws Exception
     */
    public function proposicaoLista(string $id): array
    {
        $res = $this->get('/proposicoes/lista/' . $id);
        if ($this->code() != 200) {
            throw new Exception('proposição lista: ' . $res);
        }
        $r = $this->json($res);
        if (!$r) {
            throw new Exception('proposição lista: return not json');
        }
        return $r;
    }

    public function proposicaoExclui(string $id): void
    {
        $res = $this->delete('/proposicoes/exclui/' . $id);
        if ($this->code() != 204) {
            throw new Exception('proposição exclui: ' . $res);
        }
    }

    /**
     * @param string $hostname
     * @throws Exception
     */
    public function reboot(string $hostname)
    {
        $body = json_encode([
            'hostname' => $hostname,
        ], JSON_PRETTY_PRINT);
        $res = $this->post('/proposicoes/reboot', $body);
        if ($this->code() != 204) {
            throw new Exception('reboot: ' . $res);
        }
    }

    /**
     * @return array
     * @throws Exception
     */
    public function dominios(): array
    {
        return $this->json($this->get('/dominios'));
    }

    public function coletasUltimas(string $dominio): array
    {
        $pars = http_build_query([
            'dominio' => $dominio,
        ]);
        return $this->json($this->get('/coletas-ultimas?' . $pars));
    }

    public function dominiosMediasMudancas(int $dias): array
    {
        $pars = http_build_query([
            'dias' => $dias,
        ]);
        return $this->json($this->get('/dominios-medias-mudancas?' . $pars));
    }


    /**
     * @return array
     * @throws Exception
     */
    public function termos(): array
    {
        $res = $this->get('/dos/termos');
        if ($this->code() != 200) {
            throw new Exception('termos: ' . $res);
        }
        return $this->json($res);
    }


    /**
     * @param array $termos
     * @throws Exception
     */
    public function alteraTermos(array $termos): void
    {
        $termos = array_filter($termos, function ($t) {
            return boolval($t);
        });
        $termos = array_values($termos);
        $body = json_encode($termos);
        $res = $this->post('/dos/termos', $body);
        if ($this->code() != 201) {
            throw new Exception('altera termos: ' . $res);
        }
    }

    /**
     * @return array
     * @throws Exception
     */
    public function pesquisas(): array
    {
        $res = $this->get('/dos/pesquisas');
        if ($this->code() != 200) {
            throw new Exception('pesquisas: ' . $res);
        }
        return $this->json($res);
    }

    /**
     * @param string $id
     * @return array
     * @throws Exception
     */
    public function pesquisa(string $id): array
    {
        $res = $this->get('/dos/pesquisas/' . $id);
        if ($this->code() != 200) {
            throw new Exception('pesquisa: ' . $res);
        }
        return $this->json($res);
    }

    /**
     * @param string $ini
     * @param string $fim
     * @param array $termos
     * @return array
     * @throws Exception
     */
    public function criaPesquisa(string $ini, string $fim, array $termos): array
    {
        $termos = array_filter($termos, function ($t) {
            return boolval($t);
        });
        $termos = array_values($termos);
        $body = json_encode([
            'ini' => $ini,
            'fim' => $fim,
            'termos' => $termos,
        ]);
        $res = $this->post('/dos/pesquisas', $body);
        if ($this->code() != 200) {
            throw new Exception('cria pesquisa: ' . $res);
        }
        return $this->json($res);
    }

    /**
     * @param string $id
     * @throws Exception
     */
    public function delPesquisa(string $id): void
    {
        $res = $this->delete('/dos/pesquisas/' . $id);
        if ($this->code() != 204) {
            throw new Exception('del pesquisa: ' . $res);
        }
    }

    /**
     * @return array
     */
    public function ordensDia(): array
    {
        return $this->json($this->get('/ods'));
    }

    /**
     * @return array
     */
    public function dous(): array
    {
        return $this->json($this->get('/dous'));
    }

    public function dou(string $data, string $secao): array
    {
        $qs = http_build_query([
            'data' => $data,
            'secao' => $secao,
        ]);
        return $this->json($this->get('/dou?' . $qs));
    }

    /**
     * @param string $data
     * @param string $secao
     * @param string[] $termos
     * @return string
     * @throws Exception
     */
    public function douCruza(string $data, string $secao, array $termos): string
    {
        $body = json_encode([
            'data' => $data,
            'secao' => $secao,
            'termos' => $termos,
        ]);
        $id = $this->post('/dou/cruza', $body);
        if ($this->code() != 201) {
            throw new Exception($id);
        }
        return trim($id);
    }

    /**
     * @param string $data
     * @param string $secao
     * @return array
     */
    public function douCruzamentos(string $data, string $secao): array
    {
        $qs = http_build_query([
            'data' => $data,
            'secao' => $secao,
        ]);
        return $this->json($this->get('/dou/cruzamentos?' . $qs));
    }

    /**
     * @param string $id
     * @return array
     */
    public function douCruzamento(string $id): array
    {
        return $this->json($this->get('/dou/cruzamento/' . $id));
    }

    /**
     * @param string $id
     */
    public function douCruzamentoDel(string $id): void
    {
        $this->json($this->delete('/dou/cruzamento/' . $id));
    }

    /**
     * @param string $idc
     * @param string $idr
     * @param bool $incluido
     * @throws Exception
     */
    public function douCruzamentoIncluiRes(string $idc, string $idr, bool $incluido): void
    {
        $body = json_encode([
            'idc' => $idc,
            'idr' => $idr,
            'incluido' => $incluido,
        ]);
        $this->post('/dou/cruzamento/inclui-res', $body);
        if ($this->code() != 200) {
            throw new Exception('douCruzamentoIncluiRes: code != 200');
        }
    }

    public function douCruzamentoHash(string $hash): array
    {
        return $this->json($this->get('/dou/cruzamento/hash/' . $hash));
    }

    /**
     * @param bool $todas
     * @return array
     */
    public function pautas(bool $todas): array
    {
        $qs = http_build_query([
            'todas' => $todas ? 'true' : 'false'
        ]);
        return $this->json($this->get('/pautas?' . $qs));
    }

    /**
     * @param string $id
     * @throws Exception
     */
    public function pautaArquiva(string $id)
    {
        $this->put('/pautas/arquiva/' . $id);
        if ($this->code() != 200) {
            throw new Exception('status != 200');
        }
    }

    public function novidades(string $data, bool $descartados = false): array
    {
        $descartados = $descartados ? 1 : 0;
        $qs = http_build_query([
            'data' => $data,
            'descartados' => $descartados,
        ]);
        return $this->json($this->get('/projetos/novidades?' . $qs));
    }

    /**
     * @param string $id
     * @throws Exception
     */
    public function descarta(string $id): void
    {
        $this->json($this->get('/projetos/descarta/' . $id));
        if ($this->code() != 200) {
            throw new Exception('status != 200');
        }
    }

    public function palavrasChaves(): array
    {
        return $this->json($this->get('/palavras-chaves'));
    }

    /**
     * @param string $cliente
     * @param array $termos
     * @throws Exception
     */
    public function palavrasChavesSalva(string $cliente, array $termos): void
    {
        $termos = array_map(function ($t) {
            return trim($t);
        }, $termos);
        $termos = array_values(array_filter($termos, function ($t) {
            return $t !== '';
        }));
        $body = json_encode([
            'cliente' => $cliente,
            'termos' => $termos,
        ]);
        $res = $this->post('/palavras-chaves', $body);
        if ($this->code() != 200) {
            throw new Exception('palavrasChavesSalva: ' . $res);
        }
    }

    /**
     * @param string $cliente
     * @throws Exception
     */
    public function palavrasChavesExclui(string $cliente)
    {
        $body = json_encode([
            'cliente' => $cliente,
        ]);
        $res = $this->delete('/palavras-chaves', $body);
        if ($this->code() != 200) {
            throw new Exception('palavrasChavesSalva: ' . $res);
        }
    }

    /**
     * @param string $search
     * @param string $data
     * @param bool $descartados
     * @return void
     * @throws Exception
     */
    public function projetosSearch(string $search, string $data, bool $descartados = false)
    {
        $descartados = $descartados ? 1 : 0;
        $qs = http_build_query([
            'search' => $search,
            'data' => $data,
            'descartados' => $descartados,
        ]);
        $json = $this->get('/projetos/search?' . $qs);
        $ret = $this->json($json);
        if ($ret === null) {
            throw new Exception("projetos search: $json");
        }
        return $ret;
    }

    /**
     * @param array $idfs
     * @throws Exception
     */
    public function projetosSetInteressantes(array $idfs)
    {
        $body = json_encode($idfs);
        $res = $this->post('/projetos/interessantes', $body);
        if ($this->code() != 202) {
            throw new Exception($res);
        }
    }
}
//oi
