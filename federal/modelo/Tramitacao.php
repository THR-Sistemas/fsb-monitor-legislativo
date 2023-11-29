<?php
namespace modelo;

use bd\Formatos;
use bd\My;
use Exception;
use function implode;
use function nl2br;
use function substr;

class Tramitacao
{
    private int $codigo;
    private int $codProposicao;
    private ?int $codTipoMovimento;
    private ?int $codComissao;
    private ?int $codRelator;
    private string $dataTramitacao;
    private string $dataMovimento;
    private ?string $descricao;
    private ?string $integra;
    private string $criacao;

    /**
     * Tramitacao constructor.
     * @param int $codigo
     * @throws Exception
     */
    public function __construct(int $codigo)
    {
        if ($codigo) {
            $c = My::con();
            $query = <<< CONSTROI
                SELECT t.cod_proposicao, t.cod_tipo_movimento, t.cod_comissao, t.cod_relator,
                       t.data_tramitacao, t.data_movimento, t.descricao, t.integra, t.criacao
                FROM tramitacao t
                INNER JOIN proposicao p ON t.cod_proposicao = p.codigo
                LEFT JOIN tipo_movimento tm ON t.cod_tipo_movimento = tm.codigo
                LEFT JOIN comissao c ON t.cod_comissao = c.codigo
                LEFT JOIN autor a ON t.cod_relator = a.codigo
                WHERE t.codigo = $codigo
            CONSTROI;
            $r = $c->query($query);
            $l = $r->fetch_assoc();
            if (!$l) {
                throw new Exception('tramitação não encontrada');
            }
            $this->codProposicao = $l['cod_proposicao'];
            $this->codTipoMovimento = $l['cod_tipo_movimento'];
            $this->codComissao = $l['cod_comissao'];
            $this->codRelator = $l['cod_relator'];
            $this->dataTramitacao = $l['data_tramitacao'];
            $this->dataMovimento = $l['data_movimento'];
            $this->descricao = $l['descricao'];
            $this->integra = $l['integra'];
            $this->criacao = $l['criacao'];
        }
        $this->codigo = $codigo;
    }

    /**
     * @return int
     */
    public function getCodigo(): int
    {
        return $this->codigo;
    }

    /**
     * @param int $codigo
     */
    public function setCodigo(int $codigo): void
    {
        $this->codigo = $codigo;
    }

    /**
     * @return int
     */
    public function getCodProposicao(): int
    {
        return $this->codProposicao;
    }

    /**
     * @return Proposicao
     * @throws Exception
     */
    public function getProposicao(): Proposicao
    {
        return new Proposicao($this->codProposicao);
    }

    /**
     * @param int $codProposicao
     */
    public function setCodProposicao(int $codProposicao): void
    {
        $this->codProposicao = $codProposicao;
    }

    /**
     * @return int|null
     */
    public function getCodTipoMovimento(): ?int
    {
        return $this->codTipoMovimento;
    }

    /**
     * @return TipoMovimento|null
     * @throws Exception
     */
    public function getTipoMovimento(): ?TipoMovimento
    {
        return new TipoMovimento($this->codTipoMovimento);
    }

    /**
     * @param int|null $codTipoMovimento
     */
    public function setCodTipoMovimento(?int $codTipoMovimento): void
    {
        if (!$codTipoMovimento) {
            $codTipoMovimento = null;
        }
        $this->codTipoMovimento = $codTipoMovimento;
    }

    /**
     * @return int|null
     */
    public function getCodComissao(): ?int
    {
        return $this->codComissao;
    }

    /**
     * @return Comissao
     * @throws Exception
     */
    public function getComissao(): Comissao
    {
        return new Comissao($this->codComissao);
    }

    /**
     * @param int|null $codComissao
     */
    public function setCodComissao(?int $codComissao): void
    {
        if (!$codComissao) {
            $codComissao = null;
        }
        $this->codComissao = $codComissao;
    }

    /**
     * @return int|null
     */
    public function getCodRelator(): ?int
    {
        return $this->codRelator;
    }

    public function getRelator(): Autor
    {
        return new Autor($this->codRelator);
    }

    /**
     * @param int|null $codRelator
     */
    public function setCodRelator(?int $codRelator): void
    {
        if (!$codRelator) {
            $codRelator = null;
        }
        $this->codRelator = $codRelator;
    }

    /**
     * @return string
     */
    public function getDataTramitacao(): string
    {
        return $this->dataTramitacao;
    }

    /**
     * @param string $dataTramitacao
     */
    public function setDataTramitacao(string $dataTramitacao): void
    {
        $this->dataTramitacao = substr($dataTramitacao, 0, 10);
    }

    /**
     * @return string
     */
    public function getDataMovimento(): string
    {
        return $this->dataMovimento;
    }

    /**
     * @param string $dataMovimento
     */
    public function setDataMovimento(string $dataMovimento): void
    {
        $this->dataMovimento = substr($dataMovimento, 0, 10);
    }

    /**
     * @return string|null
     */
    public function getDescricao(): ?string
    {
        return $this->descricao;
    }

    /**
     * @param string|null $descricao
     */
    public function setDescricao(?string $descricao): void
    {
        if ($descricao == '') {
            $descricao = null;
        }
        $this->descricao = $descricao;
    }

    /**
     * @return string|null
     */
    public function getIntegra(): ?string
    {
        return $this->integra;
    }

    /**
     * @param string|null $integra
     */
    public function setIntegra(?string $integra): void
    {
        if ($integra == '') {
            $integra = null;
        }
        $this->integra = $integra;
    }

    /**
     * @return string
     */
    public function getCriacao(): string
    {
        return $this->criacao;
    }

    /**
     * @param string $criacao
     */
    public function setCriacao(string $criacao): void
    {
        $this->criacao = $criacao;
    }

    /**
     * @param bool $notifica
     * @throws Exception
     */
    public function salva(bool $notifica)
    {
        $indice = implode(',', [
            $this->descricao,
        ]);
        $proposicao = new Proposicao($this->codProposicao);
        $c = My::con();
        if ($this->codigo) {
            $query = <<< ALTERA
                UPDATE tramitacao SET
                cod_tipo_movimento = ?,
                cod_comissao = ?,
                cod_relator = ?,
                data_tramitacao = ?,
                data_movimento = ?,
                descricao = ?,
                integra = ?,
                indice = ?
                WHERE codigo = ?
            ALTERA;
            $com = $c->prepare($query);
            $com->bind_param(
                'iiisssssi',
                $this->codTipoMovimento,
                $this->codComissao,
                $this->codRelator,
                $this->dataTramitacao,
                $this->dataMovimento,
                $this->descricao,
                $this->integra,
                $indice,
                $this->codigo,
            );
            $com->execute();
        } else {
            $query = <<< ALTERA
                INSERT INTO tramitacao
                (
                 cod_proposicao, cod_tipo_movimento, cod_comissao, cod_relator,
                 data_tramitacao, data_movimento, descricao, integra, indice, criacao
                )
                VALUES
                (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ALTERA;
            $com = $c->prepare($query);
            $com->bind_param(
                'iiiisssss',
                $this->codProposicao,
                $this->codTipoMovimento,
                $this->codComissao,
                $this->codRelator,
                $this->dataTramitacao,
                $this->dataMovimento,
                $this->descricao,
                $this->integra,
                $indice,
            );
            $com->execute();
            $this->codigo = $com->insert_id;
            $proposicao = new Proposicao($this->codProposicao);
            $proposicao->salvaAlteracaoAgora();
        }
        if ($notifica) {
            $proposicao->notifica();
        }
    }

    /**
     * @throws Exception
     */
    public function exclui()
    {
        $c = My::con();
        $c->query("DELETE FROM tramitacao WHERE codigo = $this->codigo");
    }

    /**
     * @param int $codProposicao
     * @return array
     * @throws Exception
     */
    public static function lista(int $codProposicao): array
    {
        $c = My::con();
        $query = <<< LISTA
            SELECT t.codigo, t.data_tramitacao, t.data_movimento, tm.nome tipo_movimento, t.cod_tipo_movimento,
                   c.nome comissao, c.sigla sigla_comissao, t.cod_comissao, a.nome relator, a.partido partido_relator,
                   t.cod_relator, t.descricao, t.criacao, t.integra
            FROM tramitacao t
            LEFT JOIN tipo_movimento tm ON t.cod_tipo_movimento = tm.codigo
            LEFT JOIN comissao c ON t.cod_comissao = c.codigo
            LEFT JOIN autor a ON t.cod_relator = a.codigo
            WHERE t.cod_proposicao = $codProposicao
            ORDER BY t.data_tramitacao DESC, t.data_movimento DESC, t.codigo DESC
        LISTA;
        $r = $c->query($query);
        $tramitacoes = [];
        while ($l = $r->fetch_assoc()) {
            $l['data_tramitacao_h'] = Formatos::dataApp($l['data_tramitacao']);
            $l['data_movimento_h'] = Formatos::dataApp($l['data_movimento']);
            $tramitacoes[] = $l;
        }
        return $tramitacoes;
    }

    /**
     * @param string $uf
     * @param string $municipio
     * @return array
     * @throws Exception
     */
    public static function descricoesFrequentes(string $uf, string $municipio): array
    {
        if ($uf == '') {
            throw new Exception('informe uma uf');
        }
        $c = My::con();
        if ($municipio != '') {
            $query = <<< DESCRICOES_FREQUENTES1
                SELECT t.descricao, COUNT(*) f
                FROM tramitacao t
                INNER JOIN proposicao p ON t.cod_proposicao = p.codigo
                WHERE p.uf = ? AND p.municipio = ? AND
                            t.descricao IS NOT NULL
                GROUP BY t.descricao
                ORDER BY f DESC
                LIMIT 100
            DESCRICOES_FREQUENTES1;
            $com = $c->prepare($query);
            $com->bind_param('ss', $uf, $municipio);
        } else {
            $query = <<< DESCRICOES_FREQUENTES1
                SELECT t.descricao, COUNT(*) f
                FROM tramitacao t
                INNER JOIN proposicao p ON t.cod_proposicao = p.codigo
                WHERE p.uf = ? AND p.municipio IS NULL AND
                            t.descricao IS NOT NULL
                GROUP BY t.descricao
                ORDER BY f DESC
                LIMIT 100
            DESCRICOES_FREQUENTES1;
            $com = $c->prepare($query);
            $com->bind_param('s', $uf);
        }
        $com->execute();
        $r = $com->get_result();
        $descricoes = [];
        while ($l = $r->fetch_assoc()) {
            $descricoes[] = $l;
        }
        return $descricoes;
    }
}