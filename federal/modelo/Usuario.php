<?php
namespace modelo;

use Exception;
use bd\Formatos;
use bd\My;
use JsonSerializable;
use function array_fill;
use function array_merge;
use function boolval;
use function implode;
use function json_decode;
use function now;
use function str_replace;
use function strlen;

class Usuario implements JsonSerializable
{

    const PERFIL_MASTER = 'master';
    const PERFIL_ADMIN = 'admin';
    const PERFIL_CLIENTE = 'cliente';
    const PERFIL_FUNCIONARIO = 'funcionario';
    const PERFIL_DOU = 'dou';

    const PERFIS = [
        'master' => 'MASTER',
        'admin' => 'ADMIN',
        'cliente' => 'CLIENTE',
        'funcionario' => 'FUNCIONARIO',
        'dou' => 'DOU',
    ];

    const STATUS_PENDENTE = 1;
    const STATUS_ATIVO = 2;
    const STATUS_INATIVO = 3;
    const STATUS_PROVISORIO = 4;

    const STATI = [
        1 => 'PENDENTE',
        2 => 'ATIVO',
        3 => 'INATIVO',
        4 => 'PROVISORIO',
    ];

    private int $codigo;
    private int $codConta;
    private ?string $sessionId = null;
    private string $conta;
    private bool $contaAtiva;
    private string $nome;
    private string $email;
    private ?string $celular = null;
    private ?string $cpfCnpj = null;
    private string $usuario;
    private ?string $senha;
    private string $perfil;
    private int $status;
    private string $apelido;
    private ?array $conf = null;
    private string $criacao;
    private string $alteracao;

    /**
     * @param int $codigo
     * @throws Exception
     */
    public function __construct(int $codigo)
    {
        if ($codigo) {
            $c = My::con();
            $query = <<< CONSTROI
                SELECT u.cod_conta, u.session_id, c.nome conta, c.ativa conta_ativa, u.nome, u.email, u.celular,
                       u.cpf_cnpj, u.usuario, u.senha, u.perfil, u.`status`, u.apelido, u.conf, u.criacao, u.alteracao
                FROM usuario u
                INNER JOIN conta c ON u.cod_conta = c.codigo
                WHERE u.codigo = $codigo;
            CONSTROI;
            $r = $c->query($query);
            $l = $r->fetch_assoc();
            if (!$l) {
                throw new Exception('Usuário não cadastrado.');
            }
            $this->codigo = $codigo;
            $this->codConta = $l['cod_conta'];
            $this->sessionId = $l['session_id'];
            $this->conta = $l['conta'];
            $this->contaAtiva = boolval($l['conta_ativa']);
            $this->nome = $l['nome'];
            $this->email = $l['email'];
            $this->celular = Formatos::telefoneApp($l['celular']);
            if (strlen($l['cpf_cnpj'] ?? '') == 11) {
                $this->cpfCnpj = Formatos::cpfApp($l['cpf_cnpj']);
            } elseif (strlen($l['cpf_cnpj'] ?? '') == 14) {
                $this->cpfCnpj = Formatos::cnpjApp($l['cpf_cnpj']);
            } else {
                $this->cpfCnpj = null;
            }
            $this->usuario = $l['usuario'];
            $this->senha = $l['senha'];
            $this->perfil = $l['perfil'];
            $this->status = $l['status'];
            $this->apelido = $l['apelido'];
            $this->conf = [];
            if ($l['conf']) {
                $this->conf = json_decode($l['conf'], true);
            }
            $this->criacao = $l['criacao'];
            $this->alteracao = $l['alteracao'];
        } else {
            $this->codigo = $codigo;
        }
    }

    public function jsonSerialize(): array
    {
        return [
            'codigo' => $this->codigo,
            'cod_conta' => $this->codConta,
            'nome' => $this->nome,
            'email' => $this->email,
            'celular' => $this->celular,
            'usuario' => $this->usuario,
            'perfil' => $this->perfil,
            'status' => $this->status,
            'apelido' => $this->apelido,
        ];
    }

    /**
     * @throws Exception
     */
    public function salva()
    {
        if (!$this->codConta) {
            throw new Exception('Código da conta obrigatório.');
        }
        if (!$this->nome) {
            throw new Exception('Nome obrigatório.');
        }
        if (!$this->email) {
            throw new Exception('E-mail obrigatório.');
        }
        if (!$this->usuario) {
            $this->usuario = $this->email;
        }
        if (!$this->senha) {
            if (!$this->codigo) {
                throw new Exception('Senha obrigatória na criação do usuário');
            }
            $this->senha = null;
        }
        if (!$this->perfil) {
            throw new Exception('Perfil obrigatório.');
        }
        if (!$this->status) {
            throw new Exception('Status obrigatório.');
        }
        if (!$this->apelido) {
            $this->apelido = $this->nome;
        }
        $celular = Formatos::telefoneBd($this->celular);
        if (strlen($this->cpfCnpj ?? '') == 14) {
            $this->cpfCnpj = Formatos::cpfBd($this->cpfCnpj);
        } elseif (strlen($this->cpfCnpj ?? '') == 18) {
            $this->cpfCnpj = Formatos::cnpjBd($this->cpfCnpj);
        } else {
            $this->cpfCnpj = null;
        }
        $indice = $this->nome . ' ' . $this->usuario . ' ' . $this->email . ' ' . $this->apelido . ' ' . $this->cpfCnpj;
        $c = My::con();
        if ($this->codigo) {
            $query = <<< ALTERA
                UPDATE usuario SET
                cod_conta = ?,
                session_id = ?,
                nome = ?,
                email = ?,
                celular = ?,
                cpf_cnpj = ?,
                usuario = ?,
                senha = COALESCE(?, senha),
                perfil = ?,
                status = ?,
                apelido = ?,
                indice = ?,
                alteracao = NOW()
                WHERE codigo = ?                
            ALTERA;
            $com = $c->prepare($query);
            $com->bind_param(
                'issssssssissi',
                $this->codConta,
                $this->sessionId,
                $this->nome,
                $this->email,
                $celular,
                $this->cpfCnpj,
                $this->usuario,
                $this->senha,
                $this->perfil,
                $this->status,
                $this->apelido,
                $indice,
                $this->codigo,
            );
            $com->execute();
            $this->alteracao = now()->format('Y-m-d H:i:s');
        } else {
            $query = <<< INSERE
                INSERT INTO usuario
                (
                 cod_conta, session_id, nome, email, celular, cpf_cnpj, usuario, senha, perfil,
                 status, apelido, conf, indice, criacao, alteracao
                )
                VALUES
                (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())                
            INSERE;
            $com = $c->prepare($query);
            $com->bind_param(
                'issssssssisss',
                $this->codConta,
                $this->sessionId,
                $this->nome,
                $this->email,
                $celular,
                $this->cpfCnpj,
                $this->usuario,
                $this->senha,
                $this->perfil,
                $this->status,
                $this->apelido,
                $this->conf,
                $indice,
            );
            $com->execute();
            $this->codigo = $com->insert_id;
            $this->criacao = $this->alteracao = now()->format('Y-m-d H:i:s');
        }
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

    /**
     * @return string
     */
    public function getConta(): string
    {
        return $this->conta;
    }

    /**
     * @return string|null
     */
    public function getSessionId(): ?string
    {
        return $this->sessionId;
    }

    /**
     * @param string|null $sessionId
     */
    public function setSessionId(?string $sessionId): void
    {
        $this->sessionId = $sessionId;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function getNomeReal(): ?string
    {
        if ($this->email == "$this->nome@$this->nome") {
            return null;
        }
        return $this->nome;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getEmailReal()
    {
        if ($this->email == "$this->usuario@$this->usuario") {
            return null;
        }
        return $this->email;
    }

    public function setEmail($email)
    {
        $this->email = Formatos::email($email);
    }

    /**
     * @return string|null
     */
    public function getCelular()
    {
        return $this->celular;
    }

    /**
     * @param string|null $celular
     * @return void
     */
    public function setCelular(?string $celular): void
    {
        $this->celular = $celular;
    }

    /**
     * @return string|null
     */
    public function getCpfCnpj(): ?string
    {
        return $this->cpfCnpj;
    }

    /**
     * @param string|null $cpfCnpj
     */
    public function setCpfCnpj(?string $cpfCnpj): void
    {
        $this->cpfCnpj = $cpfCnpj;
    }

    public function getUsuario()
    {
        return $this->usuario;
    }

    public function setUsuario($usuario)
    {
        $this->usuario = $usuario;
    }

    public function getSenha()
    {
        return $this->senha;
    }

    public function setSenha(?string $senha)
    {
        if (!$senha) {
            $this->senha = null;
            return;
        }
        $this->senha = password_hash($senha, PASSWORD_DEFAULT);
    }

    public function getPerfil()
    {
        return $this->perfil;
    }

    /**
     * @param $perfil
     * @throws Exception
     */
    public function setPerfil($perfil)
    {
        if ($this->codigo == 1 && $perfil != self::PERFIL_MASTER) {
            throw new Exception('impossível fazer downgrande no usuário 1');
        }
        $perfis = self::PERFIS;
        if (!isset($perfis[$perfil])) {
            throw new Exception('Código do perfil não existe.');
        }
        $this->perfil = $perfil;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function setStatus($status)
    {
        $stati = self::STATI;
        if (!isset($stati[$status])) {
            throw new Exception('Status de usuário não existe.');
        }
        $this->status = intval($status);
    }

    public function getApelido()
    {
        return $this->apelido;
    }

    public function setApelido($apelido)
    {
        $this->apelido = $apelido;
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

    /**
     * @return mixed
     */
    public function getConf(): array
    {
        return $this->conf;
    }

    /**
     * @param mixed $conf
     */
    public function setConf(array $conf): void
    {
        $this->conf = $conf;
    }

    public function getContaAtiva()
    {
        return $this->contaAtiva;
    }

    public function setContaAtiva($contaAtiva)
    {
        $this->contaAtiva = $contaAtiva;
    }

    /**
     * @throws Exception
     */
    public function exclui()
    {
        if ($this->codigo) {
            $c = My::con();
            $c->query("DELETE FROM usuario WHERE codigo = $this->codigo");
            $this->codigo = 0;
        }
    }

    public function getCodUnidade()
    {
        if ($this->codigo) {
            $c = My::con();
            $r = $c->query("SELECT cod_unidade FROM unidade_usuario WHERE cod_usuario = $this->codigo");
            $l = $r->fetch_assoc();
            if ($l) {
                return $l['cod_unidade'];
            } else {
                return null;
            }
        } else {
            return null;
        }
    }

    /**
     * @param array $conf
     * @throws Exception
     */
    public function alteraConf(array $conf)
    {
        $c = My::con();
        $com = $c->prepare("UPDATE usuario SET conf = ? WHERE codigo = ?");
        $confJson = json_encode($conf);
        $com->bind_param('si', $confJson, $this->codigo);
        $com->execute();
        $this->conf = $conf;
    }

    /**
     * @throws Exception
     */
    public function ativa()
    {
        $c = My::con();
        if ($this->status == self::STATUS_PENDENTE) {
            $status = self::STATUS_ATIVO;
            $c->query("UPDATE usuario SET status = $status WHERE codigo = $this->codigo");
        }
    }

    public function provisorio(): bool
    {
        return $this->status == self::STATUS_PROVISORIO;
    }

    public function getPlano(): string
    {
        return 'free';
    }

    /**
     * @param $codConta
     * @param $perfil
     * @param $status
     * @return array
     * @throws Exception
     */
    public static function seleciona($codConta, $perfil, $status)
    {
        $query = <<< SELECIONA
            SELECT u.codigo, u.cod_conta, c.nome conta, u.nome, u.email, u.celular, u.usuario, u.perfil, u.status,
                   u.criacao
            FROM usuario u
            INNER JOIN conta c ON u.cod_conta = c.codigo
            WHERE u.cod_conta = IFNULL(?, u.cod_conta) AND
                  u.perfil = IFNULL(?, u.perfil) AND
                  u.status = IFNULL(?, u.status)
            ORDER BY u.criacao DESC ;
        SELECIONA;
        $c = My::con();
        $com = $c->prepare($query);
        $com->bind_param('isi', $codConta, $perfil, $status);
        $com->execute();
        $r = $com->get_result();
        $usuarios = [];
        while ($l = $r->fetch_assoc()) {
            $l['nome_perfil'] = Usuario::perfil($l['perfil']);
            $l['nome_status'] = Usuario::status($l['status']);
            $usuarios[] = $l;
        }
        return $usuarios;
    }

    /**
     * @param int|null $codConta
     * @param string|null $perfil
     * @param string|null $search
     * @param int[] $status
     * @return array
     * @throws Exception
     */
    public static function load(?int $codConta, ?string $perfil, ?string $search, array $status): array
    {
        $c = My::con();
        $conditions = [];
        $params = [];
        $where = '';
        if ($codConta != null) {
            $conditions[] = "u.cod_conta = ?";
            $params[] = $codConta;
        }
        if ($perfil != null) {
            $conditions[] = "u.perfil = ?";
            $params[] = $perfil;
        }
        if ($search !== null) {
            $search = str_replace(['.', '-', '/'], '', $search);
            $search = Formatos::ft($search);
            $conditions[] = "MATCH(u.indice) AGAINST(? IN BOOLEAN MODE)";
            $params[] = $search;
        }
        if ($status != null) {
            $questions = implode(',', array_fill(0, count($status), '?'));
            $conditions[] = "u.status IN ($questions)";
            $params = array_merge($params, $status);
        }
        if ($params) {
            $where = "WHERE " . implode(" AND ", $conditions);
        }
        $query = <<< LOAD
            SELECT c.nome conta, u.codigo, u.nome, u.email, u.celular, u.usuario, u.perfil, u.status, u.criacao
            FROM usuario u
            INNER JOIN conta c ON u.cod_conta = c.codigo
            $where
            ORDER BY codigo DESC
        LOAD;
        $com = $c->prepare($query);
        $com->execute($params);
        $r = $com->get_result();
        $usuarios = [];
        while ($l = $r->fetch_assoc()) {
            $l['nome_status'] = self::STATI[$l['status']];
            $usuarios[] = $l;
        }
        return $usuarios;
    }

    /**
     * @param $perfil
     * @return string
     * @throws Exception
     */
    public static function perfil($perfil): string
    {
        $perfis = self::PERFIS;
        if (!isset($perfis[$perfil])) {
            throw new Exception('Código do perfil não existe.');
        }
        return $perfis[$perfil];
    }

    public static function status($status)
    {
        $stati = self::STATI;
        if (!isset($stati[$status])) {
            throw new Exception('Status de usuário não existe.');
        }
        return $stati[$status];
    }

    public static function alteraSenha($email, $senha)
    {
        $usuario = self::porEmail($email);
        $usuario->setSenha($senha);
        $usuario->salva();
    }

    /**
     * @param string|null $email
     * @return Usuario
     * @throws Exception
     */
    public static function porEmail(?string $email): Usuario
    {
        if (!$email) {
            return new Usuario(null);
        }
        $c = My::con();
        $email = $c->escape_string($email);
        $r = $c->query("SELECT codigo FROM usuario WHERE email = '$email'");
        $l = $r->fetch_assoc();
        return new Usuario($l['codigo'] ?? 0);
    }

    /**
     * @param $celular
     * @return Usuario
     * @throws Exception
     */
    public static function porCelular(string $celular)
    {
        $c = My::con();
        $celular = Formatos::telefoneBd($celular);
        $query = <<< SQL
            SELECT codigo
            from usuario
            where celular = ?
            order by codigo desc 
            limit 1;
        SQL;
        $com = $c->prepare($query);
        $com->bind_param('s', $celular);
        $com->execute();
        $r = $com->get_result();
        $l = $r->fetch_assoc();
        return new Usuario($l['codigo'] ?? null);
    }
}
