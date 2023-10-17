<?php
namespace modelo\relatorios;

use bd\My;
use DateInterval;
use modelo\Usuario;
use mysqli_result;
use function explode;
use function in_array;
use function now;
use Exception;
use function strip_tags;

class Quantitativos
{
    private int $codUsuario;
    private string $ini;
    private string $fim;
    private int $admin;
    private array $temas;

    /**
     * @param int $codUsuario
     * @param string $intervalo
     * @throws Exception
     */
    public function __construct(int $codUsuario, string $intervalo)
    {
        $usuario = new Usuario($codUsuario);
        $perfisAdmin = [Usuario::PERFIL_ADMIN, Usuario::PERFIL_MASTER, Usuario::PERFIL_FUNCIONARIO];
        $this->admin = in_array($usuario->getPerfil(), $perfisAdmin) ? 1 : 0;
        $this->codUsuario = $codUsuario;
        $now = now();
        $this->fim = $now->format('Y-m-d');
        $this->ini = match ($intervalo) {
            '15d' => $now->sub(new DateInterval('P15D'))->format('Y-m-d'),
            '30d' => $now->sub(new DateInterval('P30D'))->format('Y-m-d'),
            '60d' => $now->sub(new DateInterval('P60D'))->format('Y-m-d'),
            '180d' => $now->sub(new DateInterval('P180D'))->format('Y-m-d'),
            '1a' => $now->sub(new DateInterval('P1Y'))->format('Y-m-d'),
            default => throw new Exception('intervalo inválido'),
        };
        $this->fim = now()->format('Y-m-d');
        $this->ini .= ' 00:00:00';
        $this->fim .= ' 23:59:59';
        $c = My::con();
        $query = <<< TEMAS
            SELECT p.codigo, GROUP_CONCAT(t.tema) temas
            FROM tema t
            INNER JOIN proposicao_tema pt ON t.codigo = pt.cod_tema AND t.cod_cliente = $codUsuario
            INNER JOIN proposicao p ON pt.cod_proposicao = p.codigo
            INNER JOIN proposicao_cliente pc ON p.codigo = pc.cod_proposicao AND pc.cod_cliente = $codUsuario
            GROUP BY p.codigo    
        TEMAS;
        $r = $c->query($query);
        $this->temas = [];
        while ($l = $r->fetch_assoc()) {
            $this->temas[$l['codigo']] = explode(',', $l['temas']);
        }
    }

    /**
     * @return array
     * @throws Exception
     */
    public function novos(): array
    {
        $c = My::con();
        $query = <<< NOVOS
            SELECT DISTINCT p.codigo, p.tipo, p.numero, p.ano, p.municipio, p.uf, p.ementa
            FROM proposicao p
            INNER JOIN proposicao_cliente pc ON p.codigo = pc.cod_proposicao
            WHERE (pc.cod_cliente = $this->codUsuario OR $this->admin = 1) AND
                  pc.criacao BETWEEN '$this->ini' AND '$this->fim'
            ORDER BY p.uf, p.municipio, p.tipo, p.numero, p.ano
        NOVOS;
        return $this->resultToArray($c->query($query));
    }

    /**
     * @return array
     * @throws Exception
     */
    public function sancionadosPromulgados(): array
    {
        $c = My::con();
        $query = <<< SANCIONADOS_PROMULGADOS
            SELECT DISTINCT p.codigo, p.tipo, p.numero, p.ano, p.municipio, p.uf, p.ementa
            FROM proposicao p
            INNER JOIN tramitacao t ON p.codigo = t.cod_proposicao
            INNER JOIN proposicao_cliente pc ON p.codigo = pc.cod_proposicao
            WHERE (pc.cod_cliente = $this->codUsuario OR $this->admin = 1) AND
                  t.cod_tipo_movimento IN (112, 113, 89) AND
                  t.data_tramitacao BETWEEN '$this->ini' AND '$this->fim'
            ORDER BY p.uf, p.municipio, p.tipo, p.numero, p.ano
        SANCIONADOS_PROMULGADOS;
        return $this->resultToArray($c->query($query));
    }

    /**
     * @return array
     * @throws Exception
     */
    public function vetados(): array
    {
        $c = My::con();
        $query = <<< VETADOS
            SELECT DISTINCT p.codigo, p.tipo, p.numero, p.ano, p.municipio, p.uf, p.ementa
            FROM proposicao p
            INNER JOIN tramitacao t ON p.codigo = t.cod_proposicao
            INNER JOIN proposicao_cliente pc ON p.codigo = pc.cod_proposicao
            WHERE (pc.cod_cliente = $this->codUsuario OR $this->admin = 1) AND
                  t.cod_tipo_movimento IN (122, 123) AND
                  t.data_tramitacao BETWEEN '$this->ini' AND '$this->fim'
            ORDER BY p.uf, p.municipio, p.tipo, p.numero, p.ano
        VETADOS;
        return $this->resultToArray($c->query($query));
    }

    /**
     * @return array
     * @throws Exception
     */
    public function arquivados(): array
    {
        $c = My::con();
        $query = <<< ARQUIVADOS
            SELECT DISTINCT p.codigo, p.tipo, p.numero, p.ano, p.municipio, p.uf, p.ementa
            FROM proposicao p
            INNER JOIN tramitacao t ON p.codigo = t.cod_proposicao
            INNER JOIN proposicao_cliente pc ON p.codigo = pc.cod_proposicao
            WHERE (pc.cod_cliente = $this->codUsuario OR $this->admin = 1) AND
                  t.cod_tipo_movimento IN (31) AND
                  t.data_tramitacao BETWEEN '$this->ini' AND '$this->fim'
            ORDER BY p.uf, p.municipio, p.tipo, p.numero, p.ano
        ARQUIVADOS;
        return $this->resultToArray($c->query($query));
    }

    /**
     * @return array
     * @throws Exception
     */
    public function apresentados(): array
    {
        $c = My::con();
        $query = <<< ARQUIVADOS
            SELECT DISTINCT p.codigo, p.tipo, p.numero, p.ano, p.municipio, p.uf, p.ementa
            FROM proposicao p
            INNER JOIN tramitacao t ON p.codigo = t.cod_proposicao
            INNER JOIN proposicao_cliente pc ON p.codigo = pc.cod_proposicao
            WHERE (pc.cod_cliente = $this->codUsuario OR $this->admin = 1) AND
                  t.cod_tipo_movimento IN (6) AND
                  t.data_tramitacao BETWEEN '$this->ini' AND '$this->fim'
            ORDER BY p.uf, p.municipio, p.tipo, p.numero, p.ano
        ARQUIVADOS;
        return $this->resultToArray($c->query($query));
    }

    /**
     * @return array
     * @throws Exception
     */
    public function tramitados(): array
    {
        $c = My::con();
        $query = <<< ARQUIVADOS
            SELECT DISTINCT p.codigo, p.tipo, p.numero, p.ano, p.municipio, p.uf, p.ementa
            FROM proposicao p
            INNER JOIN tramitacao t ON p.codigo = t.cod_proposicao
            INNER JOIN proposicao_cliente pc ON p.codigo = pc.cod_proposicao
            WHERE (pc.cod_cliente = $this->codUsuario OR $this->admin = 1) AND
                  t.data_tramitacao BETWEEN '$this->ini' AND '$this->fim'
            ORDER BY p.uf, p.municipio, p.tipo, p.numero, p.ano
        ARQUIVADOS;
        return $this->resultToArray($c->query($query));
    }

    public function resultToArray(mysqli_result $r): array
    {
        $arr = [];
        while ($l = $r->fetch_assoc()) {
            $l['ementa'] = strip_tags($l['ementa']);
            $l['temas'] = $this->temas[$l['codigo']] ?? [];
            $arr[] = $l;
        }
        return $arr;
    }
}
