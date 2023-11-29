<?php
use JetBrains\PhpStorm\NoReturn;
use modelo\Assinatura;
use modelo\Usuario;
use bd\My;
use bd\Formatos;

class Aut
{
    const FREQUENCIA_VALIDACAO = 600;
    const EXPIRACAO_TOKEN = 300;

    public static ?int $codigo = null;
    public static ?int $codConta = null;
    public static ?string $perfil = null;
    public static ?int $codPersonificador = null;
    public static ?int $ultimaValidacao = null;
    private static ?Usuario $usuario = null;
    public static ?Assinatura $assinatura;

    public static function usuario(): ?Usuario
    {
        return self::$usuario;
    }

    /**
     * @param $usuarioEmail
     * @param $senha
     * @return void
     * @throws Exception
     */
    public static function login($usuarioEmail, $senha = null): void
    {
        $c = My::con();
        $sql = <<< LOGIN
            SELECT u.codigo, u.senha
            FROM usuario u
            INNER JOIN conta c ON u.cod_conta = c.codigo
            WHERE u.usuario = ? OR u.email = ?
        LOGIN;

        $com = $c->prepare($sql);
        $com->bind_param('ss', $usuarioEmail, $usuarioEmail);
        $com->execute();
        $r = $com->get_result();
        $l = $r->fetch_assoc();
        if (!$l) {
            throw new Exception('Usuário/senha inválidos.');
        }
        if ($senha !== null && !password_verify($senha, $l['senha'])) {
            throw new Exception('Usuário/senha inválidos.');
        }
//        var_dump('oi');
        self::valida($l['codigo']);
        if ($senha != null) {
            regeraId();
        }
    }

    /**
     * @param $codigo
     * @param bool $ativa
     * @return void
     * @throws Exception
     */
    public static function valida($codigo, bool $ativa = false): void
    {
        $usuario = new Usuario($codigo);
        if ($usuario->getStatus() == Usuario::STATUS_INATIVO) {
            throw new Exception('Usuário desativado.');
        }
        if (!$ativa && $usuario->getStatus() == Usuario::STATUS_PENDENTE) {
            throw new Exception('Usuário pendente de ativação.');
        }
        if ($usuario->getPerfil() != Usuario::PERFIL_MASTER && !$usuario->getContaAtiva()) {
            throw new Exception('Conta inativa.');
        }
        self::$usuario = $usuario;
        self::$assinatura = Assinatura::vigente(self::usuario()->getCodigo(), self::usuario()->getCodConta());
        self::salva();
    }

    public static function salva(): void
    {
        if (self::$usuario) {
            $_SESSION['usuario'] = serialize(self::$usuario);
            $_SESSION['assinatura'] = serialize(self::$assinatura);
            $_SESSION['ultima_validacao'] = $_SERVER['REQUEST_TIME'];
            if (self::$codPersonificador) {
                $_SESSION['cod_personificador'] = self::$codPersonificador;
            }
            self::ini();
        } else {
            self::logout();
        }
    }

    public static function ini(): void
    {
        if (isset($_SESSION['usuario'])) {
            try {
                self::$usuario = unserialize($_SESSION['usuario']);
                self::$codigo = self::$usuario->getCodigo();
                self::$codConta = self::$usuario->getCodConta();
                self::$perfil = self::$usuario->getPerfil();
                self::$assinatura = unserialize($_SESSION['assinatura']);
                if (isset($_SESSION['cod_personificador'])) {
                    self::$codPersonificador = $_SESSION['cod_personificador'];
                }
                self::$ultimaValidacao = $_SESSION['ultima_validacao'];
                if (($_SERVER['REQUEST_TIME'] - self::$ultimaValidacao) > self::FREQUENCIA_VALIDACAO) {
                    self::valida(self::$codigo);
                }
            } catch (Throwable $e) {
                error_log($e);
                self::logout();
            }
        }
    }

    public static function logout(): void
    {
        session_regenerate_id(true);
        session_destroy();
        self::$codigo = null;
        self::$codConta = null;
        self::$perfil = null;
        self::$usuario = null;
        self::$codPersonificador = null;
        self::$ultimaValidacao = null;
    }

    public static function filtraLogadoTrata(): void
    {
        try {
            self::filtraLogado();
        } catch (Exception $ex) {
            self::trata($ex);
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public static function filtraLogado(): void
    {
        if (!self::logado()) {
            throw new Exception('Não autenticado.', 1);
        }
    }

    public static function logado(): bool
    {
        return self::$usuario != null;
    }

    #[NoReturn]
    private static function trata(Exception $ex): void
    {
        $url = $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $query = http_build_query([
            'erro' => $ex->getMessage(),
            'url' => $url,
        ]);
        if ($ex->getMessage() == 'Não autenticado.') {
            location(SITE . 'app/entrar/index.php?' . $query);
            exit;
        }
        location(SITE . 'app/index.php?' . $query);
        exit;
    }

    /**
     * @param ...$perfisAutorizados
     * @return void
     */
    public static function filtraPerfilTrata(...$perfisAutorizados): void
    {
        try {
            self::filtraPerfil(...$perfisAutorizados);
        } catch (Exception $ex) {
            self::trata($ex);
        }
    }

    /**
     * @param ...$perfisAutorizados
     * @return void
     * @throws Exception
     */
    public static function filtraPerfil(...$perfisAutorizados): void
    {
        self::filtraLogado();
        if (self::isGaido()) {
            return;
        }
        $perfil = self::$usuario->getPerfil();
        $nomePerfil = Usuario::perfil($perfil);
        foreach ($perfisAutorizados as $p) {
            if ($p == $perfil || $p == $nomePerfil) {
                return;
            }
        }
        throw new Exception('Não autorizado.', 2);
    }

    public static function filtraContaTrata(int $codConta): void
    {
        try {
            self::filtraConta($codConta);
        } catch (Exception $e) {
            self::trata($e);
        }
    }

    /**
     * @param int $codConta
     * @return void
     * @throws Exception
     */
    public static function filtraConta(int $codConta): void
    {
        if ($codConta && self::$perfil != Usuario::PERFIL_MASTER && $codConta != self::$codConta) {
            throw new Exception('Sem permissão à conta.');
        }
    }

    /**
     * @param int|null $codUsuario
     */
    public static function filtraUsuarioTrata(?int $codUsuario): void
    {
        try {
            self::filtraUsuario($codUsuario);
        } catch (Exception $e) {
            self::trata($e);
        }
    }

    /**
     * @param int|null $codUsuario
     * @throws Exception
     */
    public static function filtraUsuario(?int $codUsuario): void
    {
        Aut::filtraLogado();
        if (Aut::$codigo != $codUsuario && Aut::$codigo != 1) {
            throw new Exception('usuário sem permissão');
        }
    }

    /**
     * @return void
     */
    public static function filtraGaidoTrata(): void
    {
        try {
            self::filtraGaido();
        } catch (Exception $ex) {
            self::trata($ex);
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public static function filtraGaido(): void
    {
        if (self::$codigo != 1 && self::$codPersonificador != 1) {
            throw new Exception('Requer alta autorização.');
        }
    }

    /**
     * @return bool
     */
    public static function isGaido(): bool
    {
        return self::$codigo == 1;
    }

    /**
     * @return void
     * @throws Exception
     */
    public static function filtraAssinatura(): void
    {
        if (self::$assinatura == null) {
            throw new Exception('Requer assinatura.');
        }
        $status = self::$assinatura->status;
        if ($status != Assinatura::STATUS_ATIVA) {
            throw new Exception("Assinatura '$status'");
        }
    }

    public static function filtraAssinaturaTrata(): void
    {
        try {
            self::filtraAssinatura();
        } catch (Throwable) {
            header('Location: ' . SITE . 'app/assinatura/assine.php');
            exit;
        }
    }

    /**
     * @return string|null
     * @throws Exception
     */
    public static function nomePerfil(): ?string
    {
        if (self::$usuario) {
            return strtolower(Usuario::perfil(self::$usuario->getPerfil()));
        }
        return null;
    }

    public static function setUsuario(Usuario $usuario = null): void
    {
        self::$usuario = $usuario;
    }

    /**
     * @param $codUsuario
     * @return void
     * @throws Exception
     */
    public static function personifica($codUsuario): void
    {
        if (Sistema::$adminPersonifica) {
            Aut::filtraPerfil(Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN);
        } else {
            Aut::filtraPerfil(Usuario::PERFIL_MASTER);
        }
        if ($codUsuario == 1) {
            throw new Exception('Não é possível personificar este usuário.');
        }
        if ($codUsuario == Aut::$codigo) {
            throw new Exception('Não é possível personificar a si mesmo.');
        }
        $usuario = new Usuario($codUsuario);
        self::$codPersonificador = self::$codPersonificador ?: self::$codigo;
        self::$usuario = $usuario;
        self::valida($codUsuario);
        self::salva();
    }

    /**
     * @param array $conf
     * @return void
     * @throws Exception
     */
    public static function salvaConf(array $conf): void
    {
        self::$usuario->alteraConf($conf);
        Aut::salva();
    }

    public static function conf(): array
    {
        return self::$usuario->getConf();
    }

    /**
     * @param string|null $email
     * @param string|null $celular
     * @return string
     * @throws Exception
     */
    public static function new(?string $email, ?string $celular): string
    {
        $token = token();
        $c = My::con();
        if ($email) {
            $com0 = $c->prepare('SELECT EXISTS(SELECT * FROM usuario WHERE email = ?) existe');
            $com0->bind_param('s', $email);
            $com0->execute();
            $r0 = $com0->get_result();
            $l0 = $r0->fetch_assoc();
            if (!$l0['existe']) {
                throw new Exception('e-mail não cadastrado');
            }
        }
        $sql = <<< SQL
            insert into aut
            (token, criacao, email, celular)
            values
            (?, now(), ?, ?)
        SQL;
        $celular = Formatos::telefoneBd($celular);
        $com = $c->prepare($sql);
        $com->bind_param('sss', $token, $email, $celular);
        $com->execute();
        return $token;
    }

    /**
     * @param string $token
     * @param bool $usar
     * @return Usuario
     * @throws Exception
     */
    public static function token(string $token, bool $usar): Usuario
    {
        $c = My::con();
        $query = <<< QUERY
            select email from aut
            where token = ? AND
                  (uso IS NULL OR TIMESTAMPDIFF(SECOND , criacao, now()) <= ?) 
        QUERY;
        $com = $c->prepare($query);
        $et = self::EXPIRACAO_TOKEN;
        $com->bind_param('si', $token, $et);
        $com->execute();
        $r = $com->get_result();
        $l = $r->fetch_assoc();
        if (!$l) {
            throw new Exception('Token já utilizado. Utilize outro.');
        }
        if ($usar) {
            $com = $c->prepare('update aut set uso = NOW() where token = ?');
            $com->bind_param('s', $token);
            $com->execute();
        }
        return Usuario::porEmail($l['email']);
    }

    public static function tokenUse(?string $token): bool
    {
        if (!$token) {
            return false;
        }
        try {
            $usuario = self::token($token, true);
            gmail(
                'internauta',
                'luisfernandogaido@gmail.com',
                'token use ' . Sistema::$app,
                $usuario->getNome(),
                false,
            );
            self::valida($usuario->getCodigo(), true);
            return false;
        } catch (Throwable $e) {
            error_log($e);
            return true;
        }
    }

    /**
     * Dados um perfil e uma conta de empresa, cria e loga automaticamente um usuário com base na sessão caso o usuário
     * não esteja logado. Ideal para jogar um usuário imediatamente para o banco de dados mesmo que ele não tenha criado
     * uma conta ainda, aprimorando a experiência e a coleta de informação desde o primeiro contato do usuário com o
     * sistema.
     *
     * @param int $codConta
     * @param string $perfil
     * @return void
     * @throws Exception
     */
    public static function registraProvisorio(int $codConta, string $perfil): void
    {
        if (self::logado()) {
            return;
        }

        $uasBlocked = [
            'WhatsApp',
            'facebookexternalhit',
        ];
        foreach ($uasBlocked as $ua) {
            if (str_contains($_SERVER['HTTP_USER_AGENT'], $ua)) {
                return;
            }
        }
        $uniqid = uniqid();
        $usuario = new Usuario(0);
        $usuario->setCodConta($codConta);
        $usuario->setSessionId(session_id());
        $usuario->setNome($uniqid);
        $usuario->setEmail("$uniqid@$uniqid");
        $usuario->setUsuario($uniqid);
        $usuario->setSenha($uniqid);
        $usuario->setPerfil($perfil);
        $usuario->setStatus(Usuario::STATUS_PROVISORIO);
        $usuario->setApelido($uniqid);
        $usuario->salva();
        Aut::login($uniqid);
    }

    public static function provisorio(): bool
    {
        return self::$usuario->provisorio() ?? false;
    }

    public static function nomeReal(): ?string
    {
        return self::$usuario->getNomeReal() ?? null;
    }

    public static function emailReal(): ?string
    {
        return self::$usuario->getEmailReal() ?? null;
    }
}