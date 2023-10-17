<?php
namespace modelo;

class Conta
{
    const CODIGOS = [
        1 => 'Atlas Veículos',
        2 => 'Grupo Atlas',
    ];

    private $codigo;
    private $nome;
    private $ativa;
    private $criacao;
    private $alteracao;

    public function __construct($codigo)
    {
        if ($codigo) {
            $c = c();
            $codigo = intval($codigo);
            $sql = 'CALL conta_seleciona(' . $codigo . ')';
            $r = $c->query($sql);
            $l = $r->fetch_assoc();
            if (!$l) {
                throw new \Exception('Conta não cadastrada.');
            }
            $this->codigo = $codigo;
            $this->nome = $l['nome'];
            $this->ativa = boolval($l['ativa']);
            $this->criacao = $l['criacao'];
            $this->alteracao = $l['alteracao'];
            $c->next_result();
        }
    }

    public static function seleciona()
    {
        $c = c();
        $r = $c->query('CALL contas_seleciona()');
        $contas = [];
        while ($l = $r->fetch_assoc()) {
            $contas[] = $l;
        }
        $c->next_result();
        return $contas;
    }

    public function getCodigo()
    {
        return $this->codigo;
    }

    public function setCodigo($codigo)
    {
        $this->codigo = $codigo;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function getAtiva()
    {
        return $this->ativa;
    }

    public function setAtiva($ativa)
    {
        $this->ativa = $ativa;
    }

    public function getCriacao()
    {
        return $this->criacao;
    }

    public function setCriacao($criacao)
    {
        $this->criacao = $criacao;
    }

    public function getAlteracao()
    {
        return $this->alteracao;
    }

    public function setAlteracao($alteracao)
    {
        $this->alteracao = $alteracao;
    }

    public function salva()
    {
        if (!$this->nome) {
            throw new \Exception('Nome obrigatório.');
        }
        $c = c();
        $ativa = $this->ativa ? 1 : 0;
        if ($this->codigo) {
            $nome = $c->real_escape_string($this->nome);
            $r = $c->query("CALL conta_altera($this->codigo, '$nome', $ativa)");
            $l = $r->fetch_assoc();
            $this->alteracao = $l['agora'];
        } else {
            $comando = $c->prepare('CALL conta_insere(?, ?)');
            $comando->bind_param('si', $this->nome, $ativa);
            $comando->execute();
            $r = $comando->get_result();
            $l = $r->fetch_assoc();
            $this->codigo = $l['id'];
            $this->criacao = $l['agora'];
            $this->alteracao = $l['agora'];
        }
        $c->next_result();
    }

    public function exclui()
    {
        if ($this->codigo) {
            $c = c();
            $c->query("CALL conta_exclui($this->codigo)");
            $this->codigo = null;
        }

    }

}
