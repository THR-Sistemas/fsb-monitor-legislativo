<?php
namespace modelo;

use Exception;
use bd\My;

class Segmento
{
    private int $codigo;
    private int $codConta;
    private string $nome;

    /**
     * Segmento constructor.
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
        $r = $c->query("SELECT cod_conta, nome FROM segmento WHERE codigo = $this->codigo");
        $l = $r->fetch_assoc();
        if (!$l) {
            throw new Exception('segmento não encontrado');
        }
        $this->codConta = $l['cod_conta'];
        $this->nome = $l['nome'];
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

    public function salva()
    {
        $c = My::con();
        if (!$this->codigo) {
            $query = <<< INSERE
                insert into segmento
                (cod_conta, nome)
                values
                (?, ?)                
            INSERE;
            $com = $c->prepare($query);
            $com->bind_param('is', $this->codConta, $this->nome);
            $com->execute();
            $this->codigo = $com->insert_id;
        } else {
            $query = <<< ALTERA
                update segmento set
                nome = ?
                where codigo = ?
            ALTERA;
            $com = $c->prepare($query);
            $com->bind_param('si', $this->nome, $this->codigo);
            $com->execute();
        }
    }

    /**
     * @throws Exception
     */
    public function exclui()
    {
        $c = My::con();
        $c->query("DELETE FROM segmento WHERE  codigo = $this->codigo");
    }

    /**
     * @param int $codConta
     * @return array
     * @throws Exception
     */
    public static function lista(int $codConta): array
    {
        $c = My::con();
        $r = $c->query("SELECT codigo, nome, 0 sel FROM segmento WHERE cod_conta = $codConta ORDER BY nome");
        $segmentos = [];
        while ($l = $r->fetch_assoc()) {
            $segmentos[] = $l;
        }
        return $segmentos;
    }

}