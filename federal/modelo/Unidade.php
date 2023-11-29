<?php

namespace modelo;

use bd\Formatos;
use bd\My;
use Exception;
use Throwable;

class Unidade
{

    private $codigo;
    private $codConta;
    private $nome;
    /**
     * @var string
     */
    private $email;
    /**
     * @var string
     */
    private $endereco;
    /**
     * @var string
     */
    private $numero;
    /**
     * @var string
     */
    private $complemento;
    /**
     * @var string
     */
    private $bairro;
    private $cep;
    /**
     * @var string
     */
    private $uf;
    /**
     * @var string
     */
    private $cidade;
    /**
     * @var string
     */
    private $telefone1;
    /**
     * @var string
     */
    private $telefone2;
    /**
     * @var string
     */
    private $telefone3;
    private $ativa;

    public function __construct($codigo)
    {
        if ($codigo) {
            $codigo = intval($codigo);
            $c = c();
            $r = $c->query('CALL unidade_seleciona(' . $codigo . ')');
            $l = $r->fetch_assoc();
            if (!$l) {
                throw new Exception('Unidade não cadastrada.');
            }
            $this->codigo = $codigo;
            $this->codConta = $l['cod_conta'];
            $this->nome = $l['nome'];
            $this->email = $l['email'];
            $this->endereco = $l['endereco'];
            $this->numero = $l['numero'];
            $this->complemento = $l['complemento'];
            $this->bairro = $l['bairro'];
            $this->cep = Formatos::cepApp($l['cep']);
            $this->uf = $l['uf'];
            $this->cidade = $l['cidade'];
            $this->telefone1 = Formatos::telefoneApp($l['telefone1']);
            $this->telefone2 = Formatos::telefoneApp($l['telefone2']);
            $this->telefone3 = Formatos::telefoneApp($l['telefone3']);
            $this->ativa = $l['ativa'] == 1;
            $c->next_result();
        }
        $this->codigo = $codigo;
    }

    public function getCodigo()
    {
        return $this->codigo;
    }

    public function setCodigo($codigo)
    {
        $this->codigo = intval($codigo);
    }

    public function getCodConta()
    {
        return $this->codConta;
    }

    public function setCodConta($codConta)
    {
        $this->codConta = intval($codConta);
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function setNome($nome)
    {
        $this->nome = mb_strtoupper($nome);
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function setEmail($email)
    {
        $this->email = Formatos::email($email);
    }

    public function getEndereco()
    {
        return $this->endereco;
    }

    public function setEndereco($endereco)
    {
        $this->endereco = $endereco;
    }

    public function getNumero()
    {
        return $this->numero;
    }

    public function setNumero($numero)
    {
        $this->numero = $numero;
    }

    public function getComplemento()
    {
        return $this->complemento;
    }

    public function setComplemento($complemento)
    {
        $this->complemento = $complemento;
    }

    public function getBairro()
    {
        return $this->bairro;
    }

    public function setBairro($bairro)
    {
        $this->bairro = $bairro;
    }

    public function getCep()
    {
        return $this->cep;
    }

    public function setCep($cep)
    {
        $this->cep = Formatos::cepApp($cep);
    }

    public function getUf()
    {
        return $this->uf;
    }

    public function setUf($uf)
    {
        $this->uf = $uf;
    }

    public function getCidade()
    {
        return $this->cidade;
    }

    public function setCidade($cidade)
    {
        $this->cidade = $cidade;
    }

    public function getTelefone1()
    {
        return $this->telefone1;
    }

    public function setTelefone1($telefone1)
    {
        $this->telefone1 = Formatos::telefoneApp($telefone1);
    }

    public function getTelefone2()
    {
        return $this->telefone2;
    }

    public function setTelefone2($telefone2)
    {
        $this->telefone2 = Formatos::telefoneApp($telefone2);
    }

    public function getTelefone3()
    {
        return $this->telefone3;
    }

    public function setTelefone3($telefone3)
    {
        $this->telefone3 = Formatos::telefoneApp($telefone3);
    }

    public function getAtiva()
    {
        return $this->ativa;
    }

    public function setAtiva($ativa)
    {
        $this->ativa = $ativa;
    }

    public function salva()
    {
        if (!$this->nome) {
            throw new Exception('Nome obrigatório.');
        }
        if (!$this->email) {
            throw new Exception('E-mail obrigatório.');
        }
        if (!$this->endereco) {
            throw new Exception('Endereço obrigatório.');
        }
        if (!$this->numero) {
            throw new Exception('Número obrigatório.');
        }
        if (!$this->bairro) {
            throw new Exception('Bairro obrigatório.');
        }
        if (!$this->cep) {
            throw new Exception('CEP obrigatório.');
        }
        if (!$this->uf) {
            throw new Exception('UF obrigatório.');
        }
        if (!$this->cidade) {
            throw new Exception('Cidade obrigatório.');
        }
        if (!$this->telefone1) {
            throw new Exception('Primeiro telefone obrigatório.');
        }
        if ($this->ativa === null) {
            throw new Exception('Campo ativa/inativa obrigatório.');
        }
        try {
            $c = c();
            if ($this->codigo) {
                $query = 'CALL unidade_altera(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
                $par = [
                    $this->codigo,
                    $this->codConta,
                    $this->nome,
                    $this->email,
                    $this->endereco,
                    $this->numero,
                    $this->complemento,
                    $this->bairro,
                    Formatos::cepBd($this->cep),
                    $this->uf,
                    $this->cidade,
                    Formatos::telefoneBd($this->telefone1),
                    Formatos::telefoneBd($this->telefone2),
                    Formatos::telefoneBd($this->telefone3),
                    $this->ativa ? 1 : 0,
                ];
                $comando = $c->prepare($query);
                $comando->bind_param('iissssssssssssi', ...$par);
                $comando->execute();

            } else {
                $query = 'CALL unidade_insere(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
                $par = [
                    $this->codConta,
                    $this->nome,
                    $this->email,
                    $this->endereco,
                    $this->numero,
                    $this->complemento,
                    $this->bairro,
                    Formatos::cepBd($this->cep),
                    $this->uf,
                    $this->cidade,
                    Formatos::telefoneBd($this->telefone1),
                    Formatos::telefoneBd($this->telefone2),
                    Formatos::telefoneBd($this->telefone3),
                    $this->ativa ? 1 : 0,
                ];
                $comando = $c->prepare($query);
                $comando->bind_param('issssssssssssi', ...$par);
                $comando->execute();
                $r = $comando->get_result();
                $l = $r->fetch_assoc();
                $this->codigo = $l['id'];
                $c->next_result();
            }
        } catch (Throwable $e) {
            if ($e->getCode() == My::ERR_DUPLICIDADE) {
                throw new Exception('Nome ou e-mail já cadastrado.', $e->getCode(), $e);
            }
            throw new Exception($e->getMessage(), $e->getCode(), $e);
        }
    }

    public function exclui()
    {
        if ($this->codigo) {
            $c = c();
            $c->query('CALL unidade_exclui(' . $this->codigo . ')');
            $this->codigo = null;
        }

    }

    public function associaUsuario($codUsuario)
    {
        if ($this->codigo) {
            $codUsuario = (int)$codUsuario;
            $c = My::con();
            $sql = "CALL unidade_associa_usuario($this->codigo, $codUsuario)";
            $c->query($sql);
        }
    }

    public function dissociaUsuario($codUsuario)
    {
        if ($this->codigo) {
            $codUsuario = (int)$codUsuario;
            $c = My::con();
            $sql = "CALL unidade_dissocia_usuario($this->codigo, $codUsuario)";
            $c->query($sql);
        }
    }

    public static function seleciona($codConta, $ativa)
    {
        $codConta = intval($codConta);
        $ativa = $ativa ? 1 : 0;
        $c = c();
        $query = "CALL unidades_seleciona($codConta, $ativa)";
        $r = $c->query($query);
        $unidades = [];
        while ($l = $r->fetch_assoc()) {
            $unidades[] = $l;
        }
        $c->next_result();
        return $unidades;
    }

    public static function funcionarios($codConta, $codUnidade)
    {
        $codConta = (int)$codConta;
        $codUnidade = (int)$codUnidade;
        $c = My::con();
        $sql = "SELECT
                  u.codigo,
                  u.nome,
                  u.perfil,
                  exists(SELECT *
                         FROM unidade_usuario
                         WHERE cod_usuario = u.codigo AND
                               cod_unidade = ?) associado
                FROM usuario u
                WHERE u.cod_conta = ? AND u.status = 2";
        $comando = $c->prepare($sql);
        $comando->bind_param('ii', $codUnidade, $codConta);
        $comando->execute();
        $r = $comando->get_result();
        $funcionarios = [];
        while ($l = $r->fetch_assoc()) {
            $l['nome_perfil'] = Usuario::perfil($l['perfil']);
            $funcionarios[] = $l;
        }
        return $funcionarios;
    }

    /**Constrói uma unidade com base no código de um usuário associado a ela.
     * @param $codUsuario
     * @return Unidade|NULL
     */
    public static function porUsuario($codUsuario)
    {
        $c = My::con();
        $codUsuario = (int)$codUsuario;
        $sql = "SELECT cod_unidade FROM unidade_usuario WHERE cod_usuario = $codUsuario";
        $r = $c->query($sql);
        $l = $r->fetch_assoc();
        if ($l) {
            return new Unidade($l['cod_unidade']);
        }
    }
}
