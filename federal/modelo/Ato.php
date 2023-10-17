<?php

namespace modelo;

use bd\Formatos;
use bd\My;
use DateTime;
use Exception;
use function array_filter;
use function array_values;
use function implode;
use function in_array;
use function strip_tags;
use function strval;
use function trim;
use const SITE;

class Ato
{
    public int $codigo;
    public int $codConta;
    public string $uf;
    public ?string $municipio;
    public ?string $sigla;
    public string $tipo;
    public int $numero;
    public int $ano;
    public string $ementa;
    public string $data;
    public string $dataDiario;
    public ?string $integra;
    public ?string $explicacao;
    public ?string $link;
    public string $criacao;
    public string $alteracao;
    public ?string $notificacao;
    public ?int $idMonitor;
    public ?string $ultimaNovidade;

    /**
     * @param int $codigo
     * @throws Exception
     */
    public function __construct(int $codigo)
    {
        if ($codigo) {
            $c = My::con();
            $query = <<< CONSTROI
                SELECT cod_conta, uf, municipio, sigla, tipo, numero, ano, ementa, data, data_diario, integra,
                       explicacao, link, criacao, alteracao, notificacao, id_monitor, ultima_novidade
                FROM ato
                WHERE codigo = $codigo
            CONSTROI;
            $r = $c->query($query);
            $l = $r->fetch_assoc();
            if (!$l) {
                throw new Exception('ato não encontrado');
            }
            $this->codConta = $l['cod_conta'];
            $this->uf = $l['uf'];
            $this->municipio = $l['municipio'];
            $this->sigla = $l['sigla'];
            $this->tipo = $l['tipo'];
            $this->numero = $l['numero'];
            $this->ano = $l['ano'];
            $this->ementa = $l['ementa'];
            $this->data = $l['data'];
            $this->dataDiario = $l['data_diario'];
            $this->integra = $l['integra'];
            $this->explicacao = $l['explicacao'];
            $this->link = $l['link'];
            $this->criacao = $l['criacao'];
            $this->alteracao = $l['alteracao'];
            $this->notificacao = $l['notificacao'];
            $this->idMonitor = $l['id_monitor'];
            $this->ultimaNovidade = $l['ultima_novidade'];
        }
        $this->codigo = $codigo;
    }

    /**
     * @throws Exception
     */
    public function salva(?array $setores, ?array $segmentos, ?array $assuntos, bool $notifica)
    {
        $c = My::con();
        $indice = implode(' ', [
            $this->uf,
            $this->municipio,
            $this->sigla,
            $this->tipo,
            $this->numero,
            $this->ano,
            $this->ementa,
        ]);
        if ($this->codigo) {
            $query = <<< ALTERA
                UPDATE ato SET
                uf = ?,
                municipio = ?,
                sigla = ?,
                tipo = ?,
                numero = ?,
                ano = ?,
                ementa = ?,
                data = ?,
                data_diario = ?,
                integra = ?,
                explicacao = ?,
                link = ?,
                alteracao = NOW(),
                indice = ?
                WHERE codigo = ?
            ALTERA;
            $com = $c->prepare($query);
            $com->bind_param(
                'ssssiisssssssi',
                $this->uf,
                $this->municipio,
                $this->sigla,
                $this->tipo,
                $this->numero,
                $this->ano,
                $this->ementa,
                $this->data,
                $this->dataDiario,
                $this->integra,
                $this->explicacao,
                $this->link,
                $indice,
                $this->codigo,
            );
            $com->execute();
        } else {
            $query = <<< INSERE
                INSERT INTO ato
                (
                 cod_conta, uf, municipio, sigla, tipo, numero, ano, ementa, data, data_diario,
                 integra, explicacao, link, criacao, alteracao, indice
                )
                VALUES
                (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW(), ?)
            INSERE;
            $com = $c->prepare($query);
            $com->bind_param(
                'issssiisssssss',
                $this->codConta,
                $this->uf,
                $this->municipio,
                $this->sigla,
                $this->tipo,
                $this->numero,
                $this->ano,
                $this->ementa,
                $this->data,
                $this->dataDiario,
                $this->integra,
                $this->explicacao,
                $this->link,
                $indice,
            );
            $com->execute();
            $this->codigo = $com->insert_id;
            $com->close();
        }
        $c->query("DELETE FROM ato_setor WHERE cod_ato = $this->codigo");
        $com2 = $c->prepare("INSERT INTO ato_setor (cod_ato, setor) VALUES (?, ?)");

        foreach ($setores as $setor) {
            $com2->bind_param('is', $this->codigo, $setor);
            $com2->execute();
        }
        $com2->close();

        $c->query("DELETE FROM ato_segmento WHERE cod_ato = $this->codigo");
        $com3 = $c->prepare("INSERT INTO ato_segmento (cod_ato, cod_segmento) VALUES (?, ?)");
        foreach ($segmentos as $codSegmento) {
            $com3->bind_param('ii', $this->codigo, $codSegmento);
            $com3->execute();
        }
        $com3->close();

        $c->query("DELETE FROM ato_assunto WHERE cod_ato = $this->codigo");
        $com4 = $c->prepare("INSERT INTO ato_assunto (cod_ato, cod_assunto) VALUES (?, ?)");
        foreach ($assuntos as $codAssunto) {
            $com4->bind_param('ii', $this->codigo, $codAssunto);
            $com4->execute();
        }
        $com4->close();
        if ($notifica) {
            $c->query("UPDATE ato SET notificacao = NOW() WHERE codigo = $this->codigo");
        }
    }

    /**
     * @throws Exception
     */
    public function exclui()
    {
        $c = My::con();
        $c->query("DELETE FROM ato WHERE codigo = $this->codigo");
    }

    /**
     * @return array
     * @throws Exception
     */
    public function setores(): array
    {
        $c = My::con();
        $query = <<< SETORES
            SELECT setor
            FROM ato_setor
            WHERE cod_ato = $this->codigo
        SETORES;
        $r = $c->query($query);
        $setores = [];
        while ($l = $r->fetch_assoc()) {
            $setores[] = $l['setor'];
        }
        return $setores;
    }

    /**
     * @return array
     * @throws Exception
     */
    public function segmentos(): array
    {
        $c = My::con();
        $query = <<< SEGMENTOS
            SELECT s.codigo, s.nome, ps.cod_ato IS NOT NULL sel
            FROM segmento s
            LEFT JOIN ato_segmento ps ON s.codigo = ps.cod_segmento AND ps.cod_ato = $this->codigo
        SEGMENTOS;
        $r = $c->query($query);
        $segmentos = [];
        while ($l = $r->fetch_assoc()) {
            $segmentos[] = $l;
        }
        return $segmentos;
    }

    /**
     * @return array
     * @throws Exception
     */
    public function assuntos(): array
    {
        $c = My::con();
        $query = <<< ASSUNTOS
            SELECT a.codigo, a.nome, pa.cod_ato IS NOT NULL sel
            FROM assunto a
            LEFT JOIN ato_assunto pa ON a.codigo = pa.cod_assunto AND pa.cod_ato = $this->codigo
        ASSUNTOS;
        $r = $c->query($query);
        $assuntos = [];
        while ($l = $r->fetch_assoc()) {
            $assuntos[] = $l;
        }
        return $assuntos;
    }

    /**
     * @return array
     * @throws Exception
     */
    public function clientes(): array
    {
        $c = My::con();
        $query = <<< CLIENTES
            SELECT	u.codigo, u.usuario, u.email,
                    EXISTS(
                        SELECT *
                        FROM ato_cliente
                        WHERE cod_cliente = u.codigo AND cod_ato = $this->codigo
                    ) associado,
                   (
                       select tempo_real FROM ato_cliente
                       WHERE cod_cliente = u.codigo AND cod_ato = $this->codigo
                   ) tempo_real
            FROM usuario u
            WHERE u.perfil = 'cliente'
            ORDER BY associado DESC, u.usuario
        CLIENTES;
        $r = $c->query($query);
        $clientes = [];
        while ($l = $r->fetch_assoc()) {
            $l['tempo_real'] = $l['tempo_real'] == 1 ? 1 : 0;
            $clientes[] = $l;
        }
        return $clientes;
    }

    public function cliente(int $codigo): array
    {
        $clientes = $this->clientes();
        foreach ($clientes as $cliente) {
            if ($cliente['codigo'] == $codigo) {
                return $cliente;
            }
        }
        return [
            'codigo' => $codigo,
            'usuario' => null,
            'associado' => 0,
            'tempo_real' => 0,
        ];
    }

    /**
     * @param int $codCliente
     * @param int $tempoReal
     * @throws Exception
     */
    public function salvaTempoReal(int $codCliente, int $tempoReal)
    {
        $c = My::con();
        $query = <<< SALVA_TEMPO_REAL
            UPDATE ato_cliente SET tempo_real = $tempoReal
            WHERE cod_ato = $this->codigo AND cod_cliente = $codCliente
        SALVA_TEMPO_REAL;
        $c->query($query);
    }


    public function __toString(): string
    {
        return trim("$this->tipo $this->numero/$this->ano $this->uf $this->municipio $this->sigla");
    }

    /**
     * @param int $codCliente
     * @param bool $associar
     * @param bool $tempoReal
     * @param bool $proprioCliente
     * @return void
     * @throws Exception
     */
    public function associaDissociaCliente(int $codCliente, bool $associar, bool $tempoReal, bool $proprioCliente)
    {
        $c = My::con();
        if ($associar) {
            $tempoReal = $tempoReal ? 1 : 0;
            if ($proprioCliente) {
                $c->query("REPLACE INTO ato_cliente VALUES ($this->codigo, $codCliente, $tempoReal, NOW())");
            } else {
                $c->query("REPLACE INTO ato_cliente VALUES ($this->codigo, $codCliente, $tempoReal, NULL)");
            }
        } else {
            $c->query(
                "DELETE FROM ato_cliente WHERE cod_ato = $this->codigo AND cod_cliente = $codCliente"
            );
        }
        $this->indexa();
    }

    /**
     * @return void
     * @throws Exception
     */
    public function indexa()
    {
        if (!$this->codigo) {
            return;
        }
        $c = My::con();
        $termos = [
            $this->uf,
            $this->municipio,
            $this->sigla,
            $this->tipo,
            $this->numero,
            $this->ano,
            $this->ementa,
        ];
        foreach ($this->clientes() as $cliente) {
            if ($cliente['associado'] == 0) {
                continue;
            }
            $termos[] = $cliente['usuario'];
        }
        $indice = implode(' ', $termos);
        $com = $c->prepare("UPDATE ato SET indice = ? WHERE codigo = ?");
        $com->bind_param('si', $indice, $this->codigo);
        $com->execute();
    }

    /**
     * @param int $codConta
     * @param string|null $search
     * @param string|null $uf
     * @param string|null $municipio
     * @param bool $admin
     * @return array
     * @throws Exception
     */
    public static function lista(
        int $codConta,
        ?string $search,
        ?string $uf,
        ?string $municipio,
        bool $admin
    ): array
    {
        $c = My::con();
        if (!$search) {
            if ($admin) {
                $query = <<< LISTA1
                    SELECT a.codigo, a.uf, a.municipio, a.sigla, a.tipo, a.numero, a.ano, a.ementa,
                           COALESCE(a.notificacao, a.data) notificacao 
                    FROM ato a
                    LEFT JOIN ato_cliente ac ON a.codigo = ac.cod_ato
                    WHERE cod_conta = ? AND a.ano >= 2022
                    AND ac.cod_ato IS NULL
                LISTA1;
            } else {
                $query = <<< LISTA1
                    SELECT codigo, uf, municipio, sigla, tipo, numero, ano, ementa,
                           COALESCE(notificacao, data) notificacao 
                    FROM ato
                    WHERE cod_conta = ?
                    ORDER BY notificacao DESC
                LISTA1;
            }
            $com = $c->prepare($query);
            $com->bind_param('i', $codConta);

        } else {
            $search = Formatos::ft($search);
            $query = <<< LISTA2
                SELECT codigo, uf, municipio, sigla, tipo, numero, ano, ementa,
                       COALESCE(notificacao, data) notificacao
                FROM ato
                WHERE MATCH(indice) AGAINST(? IN BOOLEAN MODE) AND
                      cod_conta = ?
                ORDER BY notificacao DESC
            LISTA2;
            $com = $c->prepare($query);
            $com->bind_param('si', $search, $codConta);
        }
        $com->execute();
        $r = $com->get_result();
        $atos = [];
        while ($l = $r->fetch_assoc()) {
            $dt = new DateTime($l['notificacao']);
            $l['ementa'] = strip_tags($l['ementa'], ['<br>', '<b>']);
            $l['dias'] = (new DateTime())->diff($dt)->format('%a');
            $atos[] = $l;
        }
        if ($uf) {
            $atos = array_values(array_filter($atos, function ($p) use ($uf) {
                return $uf == $p['uf'];
            }));
        }
        if ($municipio) {
            if ($municipio == 'Estadual' || $municipio == 'Federal') {
                $atos = array_values(array_filter($atos, function ($p) {
                    return $p['municipio'] === null;
                }));
            } else {
                $atos = array_values(array_filter($atos, function ($p) use ($municipio) {
                    return $municipio == $p['municipio'];
                }));
            }
        }
        return $atos;
    }

    /**
     * @param int $codCliente
     * @param string $search
     * @param string $uf
     * @param string $municipio
     * @param int $horas
     * @return array
     * @throws Exception
     */
    public static function find(
        int $codCliente,
        string $search,
        string $uf,
        string $municipio,
        int $horas
    ): array {
        if ($search || $uf || $municipio) {
            $horas = 0;
        }
        $c = My::con();
        if ($search) {
            $search = Formatos::ft($search);
            $query = <<< FIND_SEARCH
                SELECT a.codigo, a.uf, a.municipio, a.sigla, a.tipo, a.numero, a.ano, a.ementa,
                       COALESCE(a.notificacao, a.data) notificacao,
                       a.criacao > SUBDATE(NOW(), INTERVAL $horas HOUR) novidade
                FROM ato a
                INNER JOIN ato_cliente ac ON a.codigo = ac.cod_ato
                WHERE ac.cod_cliente = ? AND
                      MATCH(a.indice) AGAINST (? IN BOOLEAN MODE)
                ORDER BY COALESCE(a.notificacao, a.data) DESC 
            FIND_SEARCH;
            $com = $c->prepare($query);
            $com->bind_param('is', $codCliente, $search);
            $com->execute();
            $r = $com->get_result();
        } elseif ($horas) {
            $query = <<< FIND_RECENTES
                SELECT a.codigo, a.uf, a.municipio, a.sigla, a.tipo, a.numero, a.ano, a.ementa,
                       COALESCE(a.notificacao, a.data) notificacao,
                       a.criacao > SUBDATE(NOW(), INTERVAL $horas HOUR) novidade
                FROM ato a
                INNER JOIN ato_cliente ac ON a.codigo = ac.cod_ato
                WHERE ac.cod_cliente = $codCliente AND
                      COALESCE(a.notificacao, a.data) > SUBDATE(NOW(), INTERVAL $horas HOUR) AND
                      COALESCE(a.notificacao, a.data) <= NOW()
                ORDER BY COALESCE(a.notificacao, a.data) DESC
            FIND_RECENTES;
            $r = $c->query($query);
        } else {
            $query = <<< FIND_RECENTES
                SELECT a.codigo, a.uf, a.municipio, a.sigla, a.tipo, a.numero, a.ano, a.ementa,
                       COALESCE(a.notificacao, a.data) notificacao,
                       a.criacao > SUBDATE(NOW(), INTERVAL $horas HOUR) novidade
                FROM ato a
                INNER JOIN ato_cliente ac ON a.codigo = ac.cod_ato
                WHERE ac.cod_cliente = $codCliente
                ORDER BY COALESCE(a.notificacao, a.data) DESC
            FIND_RECENTES;
            $r = $c->query($query);
        }
        $atos = [];
        while ($l = $r->fetch_assoc()) {
            $dt = new DateTime($l['notificacao']);
            $l['ementa'] = strip_tags($l['ementa'], '<br>');
            $l['dias'] = (new DateTime())->diff($dt)->format('%a');
            $atos[] = $l;
        }
        if ($uf) {
            $atos = array_values(array_filter($atos, function ($p) use ($uf) {
                return $uf == $p['uf'];
            }));
        }
        if ($municipio) {
            if ($municipio == 'Estadual' || $municipio == 'Federal') {
                $atos = array_values(array_filter($atos, function ($p) {
                    return $p['municipio'] === null;
                }));
            } else {
                $atos = array_values(array_filter($atos, function ($p) use ($municipio) {
                    return $municipio == $p['municipio'];
                }));
            }
        }
        return $atos;
    }

    /**
     * @param int|null $codCliente
     * @param int|null $codAto
     * @return array
     * @throws Exception
     */
    public static function atualizacoesAtosExecutivo(?int $codCliente, ?int $codAto): array
    {
        $c = My::con();
        $perfil = Usuario::PERFIL_CLIENTE;
        $r = $c->query("SELECT codigo, usuario, email FROM usuario WHERE perfil = '$perfil' AND status = 2");
        $usuarios = [];
        while ($l = $r->fetch_assoc()) {
            if ($codCliente != null && $l['codigo'] != $codCliente) {
                continue;
            }
            $atosPorUf = [];
            $atos = self::find($l['codigo'], '', '', '', 24);
            foreach ($atos as $a) {
                if ($codAto != null && $a['codigo'] != $codAto) {
                    continue;
                }
                $ato = new Ato($a['codigo']);;
                $a['identificacao'] = strval($ato);
                $a['endpoint'] = SITE . '/app/meus-atos/ato.php?codigo=' . $a['codigo'];
                $atosPorUf[$a['uf']][] = $a;
            }
            $usuario = [
                'codigo' => $l['codigo'],
                'usuario' => $l['usuario'],
                'email' => $l['email'],
                'atos' => $atosPorUf,
            ];
            if (!$atos) {
                continue;
            }
            $usuarios[] = $usuario;
        }
        return $usuarios;
    }

    /**
     * @param int $codCliente
     * @return array
     * @throws Exception
     */
    public static function ufs(int $codCliente): array
    {
        $c = My::con();
        if ($codCliente != 0) {
            $query = <<< UFS
                SELECT a.uf, COUNT(*) count
                FROM ato a
                INNER JOIN ato_cliente ac ON a.codigo = ac.cod_ato
                WHERE ac.cod_cliente = $codCliente
                GROUP BY a.uf
                ORDER BY a.uf
            UFS;
        } else {
            $query = <<< UFS
                SELECT uf, COUNT(*) count
                FROM ato
                GROUP BY uf
                ORDER BY uf
            UFS;
        }
        $r = $c->query($query);
        $ufs = [];
        while ($l = $r->fetch_assoc()) {
            $ufs[] = $l;
        }
        return $ufs;
    }

    /**
     * @param int $codCliente
     * @param string|null $uf
     * @return array
     * @throws Exception
     */
    public static function municipios(int $codCliente, ?string $uf): array
    {
        if (!$uf) {
            return [];
        }
        $c = My::con();
        if ($codCliente != 0) {
            $query = <<< UFS
                SELECT a.municipio, COUNT(*) count
                FROM ato_cliente ac
                INNER JOIN ato a ON ac.cod_ato = a.codigo
                WHERE ac.cod_cliente = ? AND
                      a.uf = ?
                GROUP BY a.municipio
                ORDER BY a.municipio
            UFS;
            $com = $c->prepare($query);
            $com->bind_param('is', $codCliente, $uf);
        } else {
            $query = <<< UFS
                SELECT a.municipio, COUNT(*) count
                FROM ato a
                WHERE a.uf = ?
                GROUP BY a.municipio
                ORDER BY a.municipio
            UFS;
            $com = $c->prepare($query);
            $com->bind_param('s', $uf);
        }
        $com->execute();
        $r = $com->get_result();
        $municipios = [];
        while ($l = $r->fetch_assoc()) {
            if (!$l['municipio']) {
                if (in_array($uf, ['UN', 'CD', 'SF'])) {
                    $l['municipio'] = 'Federal';
                } else {
                    $l['municipio'] = 'Estadual';
                }
            }
            $municipios[] = $l;
        }
        return $municipios;
    }

}