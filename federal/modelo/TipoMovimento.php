<?php
namespace modelo;

use Exception;
use bd\My;

class TipoMovimento
{
    private int $codigo;
    private int $codConta;
    private string $nome;
    private int $idMonitor = 0;
    private bool $red = false;

    /**
     * TipoMovimento constructor.
     * @param int $codigo
     * @throws Exception
     */
    public function __construct(int $codigo)
    {
        if ($codigo) {
            $c = My::con();
            $query = <<< CONSTROI
                SELECT cod_conta, nome, id_monitor, red
                FROM tipo_movimento
                WHERE codigo = $codigo
            CONSTROI;
            $r = $c->query($query);
            $l = $r->fetch_assoc();
            if (!$l) {
                throw new Exception('tipo movimento não encontrado');
            }
            $this->codConta = $l['cod_conta'];
            $this->nome = $l['nome'];
            $this->idMonitor = $l['id_monitor'];
            $this->red = $l['red'] == 1;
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
     * @return int
     */
    public function getIdMonitor(): int
    {
        return $this->idMonitor;
    }

    /**
     * @param int $idMonitor
     */
    public function setIdMonitor(int $idMonitor): void
    {
        $this->idMonitor = $idMonitor;
    }

    /**
     * @return bool
     */
    public function isRed(): bool
    {
        return $this->red;
    }

    /**
     * @param bool $red
     */
    public function setRed(bool $red): void
    {
        $this->red = $red;
    }

    /**
     * @throws Exception
     */
    public function salva()
    {
        $c = My::con();
        $red = $this->isRed() ? 1 : 0;
        if ($this->codigo) {
            $query = <<< ALTERA
                UPDATE tipo_movimento
                SET nome = ?
                WHERE codigo = ?
            ALTERA;
            $com = $c->prepare($query);
            $com->bind_param('si', $this->nome, $this->codigo);
            $com->execute();
        } else {
            $query = <<< INSERE
                INSERT INTO tipo_movimento
                (cod_conta, nome, id_monitor, red)
                VALUES
                (?, ?, ?, ?)
            INSERE;
            $com = $c->prepare($query);
            $com->bind_param('isii', $this->codConta, $this->nome, $this->idMonitor, $red);
            $com->execute();
            $this->codigo = $com->insert_id;
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public function exclui(): void
    {
        $c = My::con();
        $c->query("DELETE FROM tipo_movimento WHERE  codigo = $this->codigo");
    }

    /**
     * @param int $codConta
     * @return array
     * @throws Exception
     */
    public static function lista(int $codConta): array
    {
        $c = My::con();
        $r = $c->query("SELECT codigo, nome, id_monitor, red FROM tipo_movimento WHERE cod_conta = $codConta");
        $tipos = [];
        while ($l = $r->fetch_assoc()) {
            $tipos[] = $l;
        }
        return $tipos;
    }

    /**
     * @param int $codConta
     * @param string|null $nome
     * @return int|null
     * @throws Exception
     */
    public static function getOrCreate(int $codConta, ?string $nome): ?int
    {
        if (!$nome) {
            return null;
        }
        $c = My::con();
        $query = "SELECT codigo FROM tipo_movimento WHERE cod_conta = ? AND  nome = ? LIMIT 1";
        $com = $c->prepare($query);
        $com->bind_param('is', $codConta, $nome);
        $com->execute();
        $r = $com->get_result();
        $l = $r->fetch_assoc();
        if ($l) {
            return $l['codigo'];
        }
        $tipo = new TipoMovimento(0);
        $tipo->setCodConta($codConta);
        $tipo->setNome($nome);
        $tipo->salva();
        return $tipo->codigo;
    }
}