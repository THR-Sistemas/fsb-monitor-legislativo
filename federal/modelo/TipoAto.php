<?php
namespace modelo;

use bd\My;
use Exception;

class TipoAto
{
    private int $codigo;
    private int $codConta;
    private string $nome;
    private ?string $idMonitor;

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
        $r = $c->query("SELECT cod_conta, nome, id_monitor FROM tipo_ato WHERE codigo = $codigo");
        $l = $r->fetch_assoc();
        if (!$l) {
            throw new Exception('tipo de ato não encontrado');
        }
        $this->codConta = $l['cod_conta'];
        $this->nome = $l['nome'];
        $this->idMonitor = $l['id_monitor'];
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
     * @return string|null
     */
    public function getIdMonitor(): ?string
    {
        return $this->idMonitor;
    }

    /**
     * @param string|null $idMonitor
     */
    public function setIdMonitor(?string $idMonitor): void
    {
        $this->idMonitor = $idMonitor;
    }

    /**
     * @throws Exception
     */
    public function salva()
    {
        $c = My::con();
        if ($this->codigo) {
            $query = <<< ALTERA
                UPDATE tipo_ato SET
                nome = ?
                WHERE codigo = ?                
            ALTERA;
            $com = $c->prepare($query);
            $com->bind_param('si', $this->nome, $this->codigo);
            $com->execute();
        } else {
            $query = <<< INSERE
                insert into tipo_ato
                (cod_conta, nome)
                values
                (?, ?)
            INSERE;
            $com = $c->prepare($query);
            $com->bind_param('is', $this->codConta, $this->nome);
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
        $c->query("DELETE FROM tipo_ato WHERE codigo = $this->codigo");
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
        $r = $c->query("SELECT codigo, nome, id_monitor FROM tipo_ato  WHERE cod_conta = $codConta ORDER BY nome");
        while ($l = $r->fetch_assoc()) {
            $tipos[] = $l;
        }
        return $tipos;
    }
}