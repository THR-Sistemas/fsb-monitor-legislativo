<?php
namespace modelo;

use bd\My;
use Exception;

class Tipo
{
    private int $codigo;
    private int $codConta;
    private string $nome;
    private string $sigla;

    /**
     * Tipo constructor.
     * @param int $codigo
     * @throws Exception
     */
    public function __construct(int $codigo)
    {
        $this->codigo = $codigo;
        if (!$codigo) {
            return;
        }
        $c = My::con();
        $r = $c->query("SELECT cod_conta, nome, sigla FROM tipo WHERE codigo = $codigo");
        $l = $r->fetch_assoc();
        if (!$l) {
            throw new Exception('tipo não encontrado');
        }
        $this->codConta = $l['cod_conta'];
        $this->nome = $l['nome'];
        $this->sigla = $l['sigla'];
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
     * @throws Exception
     */
    public function salva()
    {
        $c = My::con();
        if ($this->codigo) {
            $query = <<< ALTERA
                UPDATE tipo SET
                nome = ?,
                sigla = ?
                WHERE codigo = ?                
            ALTERA;
            $com = $c->prepare($query);
            $com->bind_param('ssi', $this->nome, $this->sigla, $this->codigo);
            $com->execute();
        } else {
            $query = <<< INSERE
                insert into tipo
                (cod_conta, nome, sigla)
                values
                (?, ?, ?)
            INSERE;
            $com = $c->prepare($query);
            $com->bind_param('iss', $this->codConta, $this->nome, $this->sigla);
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
        $c->query("DELETE FROM tipo WHERE codigo = $this->codigo");
    }

    /**
     * @param int $codConta
     * @return array
     * @throws Exception
     */
    public static function lista(int $codConta): array
    {
        $tipos = [];
        $c = My::con();
        $r = $c->query("SELECT codigo, nome, sigla FROM tipo  WHERE cod_conta = $codConta ORDER BY nome");
        while ($l = $r->fetch_assoc()) {
            $tipos[] = $l;
        }
        return $tipos;
    }

    /**
     * @param int $codConta
     * @param string $sigla
     * @return string|null
     * @throws Exception
     */
    public static function nomeBySigla(int $codConta, string $sigla): ?string
    {
        $tipos = self::lista($codConta);
        foreach ($tipos as $tipo) {
            if ($tipo['sigla'] == $sigla) {
                return $tipo['nome'];
            }
        }
        return null;
    }
}