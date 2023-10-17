<?php
namespace modelo;

use bd\Formatos;
use bd\My;
use SodiumException;
use function implode;
use Exception;

class Comissao
{
    private int $codigo;
    private int $codConta;
    private string $nome;
    private string $sigla;
    private string $uf;
    private ?string $municipio;
    private int $idMonitor = 0;
    private string $indice;
    private string $criacao;
    private string $alteracao;

    /**
     * Comissao constructor.
     * @param int $codigo
     * @throws Exception
     */
    public function __construct(int $codigo)
    {
        if ($codigo) {
            $c = My::con();
            $query = <<< CONSTROI
                SELECT cod_conta, nome, sigla, uf, municipio, id_monitor, indice, criacao, alteracao
                FROM comissao
                WHERE codigo = $codigo
            CONSTROI;
            $r = $c->query($query);
            $l = $r->fetch_assoc();
            if (!$l) {
                throw new Exception('comissão não encontrada');
            }
            $this->codConta = $l['cod_conta'];
            $this->nome = $l['nome'];
            $this->sigla = $l['sigla'];
            $this->uf = $l['uf'];
            $this->municipio = $l['municipio'];
            $this->idMonitor = $l['id_monitor'];
            $this->indice = $l['indice'];
            $this->criacao = $l['criacao'];
            $this->alteracao = $l['alteracao'];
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
    public function getCodConta(): int
    {
        return $this->codConta;
    }

    /**
     * @param int $codConta
     */
    public function setCodConta(int $codConta): void
    {
        $this->codConta = $codConta;
    }

    /**
     * @return string
     */
    public function getNome(): string
    {
        return $this->nome;
    }

    /**
     * @param string $nome
     */
    public function setNome(string $nome): void
    {
        $this->nome = $nome;
    }

    /**
     * @return string
     */
    public function getSigla(): string
    {
        return $this->sigla;
    }

    /**
     * @param string $sigla
     */
    public function setSigla(string $sigla): void
    {
        $this->sigla = $sigla;
    }

    /**
     * @return string
     */
    public function getUf(): string
    {
        return $this->uf;
    }

    /**
     * @param string $uf
     */
    public function setUf(string $uf): void
    {
        $this->uf = $uf;
    }

    /**
     * @return string|null
     */
    public function getMunicipio(): ?string
    {
        return $this->municipio;
    }

    /**
     * @param string|null $municipio
     */
    public function setMunicipio(?string $municipio): void
    {
        if ($municipio === '') {
            $municipio = null;
        }
        $this->municipio = $municipio;
    }

    /**
     * @return int|mixed
     */
    public function getIdMonitor()
    {
        return $this->idMonitor;
    }

    /**
     * @param int|mixed $idMonitor
     */
    public function setIdMonitor($idMonitor): void
    {
        $this->idMonitor = $idMonitor;
    }

    /**
     * @return string
     */
    public function getIndice(): string
    {
        return $this->indice;
    }

    /**
     * @param string $indice
     */
    public function setIndice(string $indice): void
    {
        $this->indice = $indice;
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
        $indice = implode(' ', [
            $this->nome,
            $this->sigla,
            $this->uf,
            $this->municipio,
        ]);
        if ($this->codigo) {
            $query = <<< ALTERA
                UPDATE comissao SET
                nome = ?,
                sigla = ?,
                uf = ?,
                municipio = ?,
                id_monitor = ?,
                indice = ?,
                alteracao = ?
                WHERE codigo = ?
            ALTERA;
            $com = $c->prepare($query);
            $com->bind_param(
                'ssssissi',
                $this->nome,
                $this->sigla,
                $this->uf,
                $this->municipio,
                $this->idMonitor,
                $this->indice,
                $this->alteracao,
                $this->codigo,
            );
            $com->execute();
        } else {
            $query = <<< INSERE
                INSERT INTO comissao
                (cod_conta, nome, sigla, uf, municipio, id_monitor, indice, criacao, alteracao)
                VALUES
                (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())            
            INSERE;
            $com = $c->prepare($query);
            $com->bind_param(
                'issssis',
                $this->codConta,
                $this->nome,
                $this->sigla,
                $this->uf,
                $this->municipio,
                $this->idMonitor,
                $indice,
            );
            $com->execute();
            $this->codigo = $com->insert_id;
        }
    }

    /**
     * @throws Exception
     */
    public function exclui()
    {
        $c = My::con();
        $c->query("DELETE FROM comissao WHERE codigo = $this->codigo");
    }

    /**
     * @param int $codConta
     * @param string|null $search
     * @return array
     * @throws Exception
     */
    public static function lista(int $codConta, ?string $search): array
    {
        $c = My::con();
        $search = Formatos::ft($search);
        if (!$search) {
            $query = <<< LISTA1
                SELECT codigo, uf, municipio, sigla, nome
                FROM comissao
                WHERE cod_conta = ?  
                ORDER BY uf, municipio, sigla
            LISTA1;
            $com = $c->prepare($query);
            $com->bind_param('i', $codConta);
        } else {
            $query = <<< LISTA2
                SELECT codigo, uf, municipio, sigla, nome
                FROM comissao
                WHERE cod_conta = ? AND
                      MATCH(indice) AGAINST (? IN BOOLEAN MODE)
                ORDER BY uf, municipio, sigla
            LISTA2;
            $com = $c->prepare($query);
            $com->bind_param('is', $codConta, $search);
        }
        $com->execute();
        $r = $com->get_result();
        $comissoes = [];
        while ($l = $r->fetch_assoc()) {
            $comissoes[] = $l;
        }
        return $comissoes;


    }

    /**
     * @param int $codConta
     * @param string $nome
     * @param string $sigla
     * @param string $uf
     * @param string $municipio
     * @return int
     * @throws Exception
     */
    public static function getOrCreate(int $codConta, string $nome, string $sigla, string $uf, string $municipio): int
    {
        if ($nome == '' || $uf == '') {
            return 0;
        }
        $c = My::con();
        $query = <<< GET_OR_CREATE
            SELECT codigo
            FROM comissao
            WHERE cod_conta = ? AND
                  nome = ? AND
                  uf = ? AND
                  municipio = ?
        GET_OR_CREATE;
        $com = $c->prepare($query);
        $com->bind_param('isss', $codConta, $nome, $uf, $municipio);
        $com->execute();
        $r = $com->get_result();
        $l = $r->fetch_assoc();
        if ($l) {
            return $l['codigo'];
        }
        $comissao = new Comissao(0);
        $comissao->setCodConta($codConta);
        $comissao->setNome($nome);
        $comissao->setSigla($sigla != '' ? $sigla : $nome);
        $comissao->setUf($uf);
        $comissao->setMunicipio($municipio);
        $comissao->salva();
        return $comissao->getCodigo();
    }
}