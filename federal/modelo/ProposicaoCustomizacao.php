<?php

namespace modelo;

use bd\My;
use Exception;
use function dirFilesApp;
use function domFilesApp;
use function move_uploaded_file;
use function now;
use function pathinfo;
use function print_r;
use function token;
use function unlink;
use const PATHINFO_EXTENSION;

class ProposicaoCustomizacao
{

    const DIR = '/minhas_proposicoes_arquivos';

    private int $codProposicao;
    private int $codCliente;
    private ?int $impacto = null;
    private ?string $descricaoImpacto;
    private ?string $stakeholders;
    private ?string $cenario;
    private ?string $observacoes;
    private ?string $atuacao;
    private ?string $notaTecnica;
    private ?string $arquivo;
    private string $alteracao;

    /**
     * @param int $codProposicao
     * @param int $codCliente
     * @throws Exception
     */
    public function __construct(int $codProposicao, int $codCliente)
    {
        if ($codProposicao != 0 && $codCliente != 0) {
            $c = My::con();
            $query = <<< CONSTRUCT
                SELECT impacto, descricao_impacto, stakeholders, cenario, observacoes, atuacao, nota_tecnica,
                       arquivo, alteracao
                FROM proposicao_customizacao
                WHERE   cod_proposicao = $codProposicao AND
                        cod_cliente = $codCliente
            CONSTRUCT;
            $r = $c->query($query);
            $l = $r->fetch_assoc();
            $this->impacto = $l['impacto'] ?? null;
            $this->descricaoImpacto = $l['descricao_impacto'] ?? null;
            $this->stakeholders = $l['stakeholders'] ?? null;
            $this->cenario = $l['cenario'] ?? null;
            $this->observacoes = $l['observacoes'] ?? null;
            $this->atuacao = $l['atuacao'] ?? null;
            $this->notaTecnica = $l['nota_tecnica'] ?? null;
            $this->arquivo = $l['arquivo'] ?? null;
            $this->alteracao = $l['alteracao'] ?? now()->format('Y-m-d H:i:s');
        }
        $this->codProposicao = $codProposicao;
        $this->codCliente = $codCliente;
    }

    /**
     * @return int
     */
    public function getCodProposicao(): int
    {
        return $this->codProposicao;
    }

    /**
     * @param int $codProposicao
     */
    public function setCodProposicao(int $codProposicao): void
    {
        $this->codProposicao = $codProposicao;
    }

    /**
     * @return int
     */
    public function getCodCliente(): int
    {
        return $this->codCliente;
    }

    /**
     * @param int $codCliente
     */
    public function setCodCliente(int $codCliente): void
    {
        $this->codCliente = $codCliente;
    }

    /**
     * @return int|null
     */
    public function getImpacto(): ?int
    {
        return $this->impacto;
    }

    /**
     * @param int|null $impacto
     */
    public function setImpacto(?int $impacto): void
    {
        $this->impacto = $impacto;
    }

    /**
     * @return string|null
     */
    public function getDescricaoImpacto(): ?string
    {
        return $this->descricaoImpacto;
    }

    /**
     * @param string|null $descricaoImpacto
     */
    public function setDescricaoImpacto(?string $descricaoImpacto): void
    {
        if ($descricaoImpacto === '') {
            $descricaoImpacto = null;
        }
        $this->descricaoImpacto = $descricaoImpacto;
    }

    /**
     * @return string|null
     */
    public function getStakeholders(): ?string
    {
        return $this->stakeholders;
    }

    /**
     * @param string|null $stakeholders
     */
    public function setStakeholders(?string $stakeholders): void
    {
        if ($stakeholders === '') {
            $stakeholders = null;
        }
        $this->stakeholders = $stakeholders;
    }

    /**
     * @return string|null
     */
    public function getCenario(): ?string
    {
        return $this->cenario;
    }

    /**
     * @param string|null $cenario
     */
    public function setCenario(?string $cenario): void
    {
        if ($cenario === '') {
            $cenario = null;
        }
        $this->cenario = $cenario;
    }

    /**
     * @return string|null
     */
    public function getObservacoes(): ?string
    {
        return $this->observacoes;
    }

    /**
     * @param string|null $observacoes
     */
    public function setObservacoes(?string $observacoes): void
    {
        if ($observacoes === '') {
            $observacoes = null;
        }
        $this->observacoes = $observacoes;
    }

    /**
     * @return string|null
     */
    public function getAtuacao(): ?string
    {
        return $this->atuacao;
    }

    /**
     * @param string|null $atuacao
     */
    public function setAtuacao(?string $atuacao): void
    {
        if ($atuacao === '') {
            $atuacao = null;
        }
        $this->atuacao = $atuacao;
    }

    /**
     * @return string|null
     */
    public function getNotaTecnica(): ?string
    {
        return $this->notaTecnica;
    }

    /**
     * @param string|null $notaTecnica
     */
    public function setNotaTecnica(?string $notaTecnica): void
    {
        if ($notaTecnica === '') {
            $notaTecnica = null;
        }
        $this->notaTecnica = $notaTecnica;
    }

    /**
     * @return string|null
     */
    public function getArquivo(): ?string
    {
        return $this->arquivo;
    }

    /**
     * @return string|null
     * @throws Exception
     */
    public function getFullArquivo(): ?string
    {
        if (!$this->arquivo) {
            return null;
        }
        return domFilesApp() . self::DIR . '/' . $this->arquivo;
    }

    /**
     * @param string|null $arquivo
     */
    public function setArquivo(?string $arquivo): void
    {
        $this->arquivo = $arquivo;
    }

    /**
     * @return string
     */
    public function getAlteracao(): string
    {
        return $this->alteracao;
    }

    /**
     * @param string $alteracao
     */
    public function setAlteracao(string $alteracao): void
    {
        $this->alteracao = $alteracao;
    }

    /**
     * @throws Exception
     */
    public function salva()
    {
        $c = My::con();
        $query = <<< SALVA
            REPLACE INTO proposicao_customizacao
            (
             cod_proposicao, cod_cliente, impacto, descricao_impacto, stakeholders,
             cenario, observacoes, atuacao, nota_tecnica, alteracao
            )
            VALUES
            (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        SALVA;
        $com = $c->prepare($query);
        $com->bind_param(
            'iiissssss',
            $this->codProposicao,
            $this->codCliente,
            $this->impacto,
            $this->descricaoImpacto,
            $this->stakeholders,
            $this->cenario,
            $this->observacoes,
            $this->atuacao,
            $this->notaTecnica,
        );
        $com->execute();
    }

    /**
     * @param array $files
     * @return string
     * @throws Exception
     */
    public function salvaArquivo(array $files): string
    {
        $ext = pathinfo($files['name'], PATHINFO_EXTENSION);
        $arquivo = token(8) . '.' . $ext;
        $newFile = dirFilesApp() . self::DIR . '/' . $arquivo;
        $moveu = @move_uploaded_file($files['tmp_name'], $newFile);
        if (!$moveu) {
            throw new Exception('proposição customização: erro ao mover arquivo');
        }
        $c = My::con();
        $query = "UPDATE proposicao_customizacao SET arquivo = ? WHERE cod_proposicao = ? AND cod_cliente = ?";
        $com = $c->prepare($query);
        $com->bind_param('sii', $arquivo, $this->codProposicao, $this->codCliente);
        $com->execute();
        return domFilesApp() . self::DIR . '/' . $arquivo;
    }

    /**
     * @throws Exception
     */
    public function excluiArquivo()
    {
        if (!$this->arquivo) {
            return;
        }
        $file = dirFilesApp() . self::DIR . '/' . $this->arquivo;
        $excluiu = @unlink($file);
        if (!$excluiu) {
            throw new Exception('proposição customização: erro ao excluir arquivo');
        }
        $c = My::con();
        $query = "UPDATE proposicao_customizacao SET arquivo = NULL WHERE cod_proposicao = ? AND cod_cliente = ?";
        $com = $c->prepare($query);
        $com->bind_param('ii', $this->codProposicao, $this->codCliente);
        $com->execute();
        $this->arquivo = null;
    }
}