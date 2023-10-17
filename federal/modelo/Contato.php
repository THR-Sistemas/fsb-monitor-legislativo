<?php

namespace modelo;

use Exception;
use bd\My;

class Contato
{
    const EMAILS_SEMPRE_RECEBEM = [
        'flavia@monitorlegislativo.com.br',
        'maria.abrao@monitorlegislativo.com.br',
        'fabianne.passinho@monitorlegislativo.com.br',
    ];

    public int $codigo;
    public int $codUsuario;
    public string $email;
    public bool $ativo;

    /**
     * @param int $codigo
     * @throws Exception
     */
    public function __construct(int $codigo)
    {
        if ($codigo) {
            $c = My::con();
            $r = $c->query("SELECT cod_usuario, email, ativo FROM contato WHERE codigo = $codigo");
            $l = $r->fetch_assoc();
            if (!$l) {
                throw new Exception('contato não encontrado');
            }
            $this->codUsuario = $l['cod_usuario'];
            $this->email = $l['email'];
            $this->ativo = $l['ativo'] == 1;
        }
        $this->codigo = $codigo;
    }

    /**
     * @return void
     * @throws Exception
     */
    public function salva()
    {
        $c = My::con();
        if ($this->codigo) {
            $query = <<< ALTERA
                UPDATE contato SET
                email = ?
                WHERE codigo = ?
            ALTERA;
            $com = $c->prepare($query);
            $com->bind_param('si', $this->email, $this->codigo);
            $com->execute();
        } else {
            $query = <<< INSERE
                INSERT INTO contato
                (cod_usuario, email)
                VALUES
                (?, ?)
            INSERE;
            $com = $c->prepare($query);
            $com->bind_param('is', $this->codUsuario, $this->email);
            $com->execute();
            $this->codigo = $com->insert_id;
        }
    }

    /**
     * @param bool $ativo
     * @return void
     * @throws Exception
     */
    public function alteraAtivo(bool $ativo)
    {
        $c = My::con();
        $a = $ativo ? 1 : 0;
        $c->query("UPDATE contato SET ativo = $a WHERE codigo = $this->codigo");
    }

    /**
     * @return void
     * @throws Exception
     */
    public function exclui()
    {
        $c = My::con();
        $c->query("DELETE FROM contato WHERE codigo = $this->codigo");
    }

    /**
     * @param int $codConta
     * @return array
     * @throws Exception
     */
    public static function usuarios(int $codConta): array
    {
        $c = My::con();
        $query = <<< USUARIOS
            SELECT	codigo, nome,
                    (
                        SELECT COUNT(*)
                        FROM contato
                        WHERE cod_usuario = u.codigo AND
                                ativo = 1
                    ) contatos_ativos
            FROM usuario u
            WHERE u.cod_conta = $codConta AND u.status = 2 AND perfil = 'cliente'
            ORDER BY u.nome
        USUARIOS;
        $usuarios = [];
        $r = $c->query($query);
        while ($l = $r->fetch_assoc()) {
            $usuarios[] = $l;
        }
        return $usuarios;
    }

    /**
     * @param int $codUsuario
     * @return array
     * @throws Exception
     */
    public static function lista(int $codUsuario): array
    {
        $c = My::con();
        $query = <<< LISTA
            SELECT codigo, email, ativo
            FROM contato
            WHERE cod_usuario = $codUsuario
            ORDER BY ativo DESC, email
        LISTA;
        $r = $c->query($query);
        $contatos = [];
        while ($l = $r->fetch_assoc()) {
            $contatos[] = $l;
        }
        return $contatos;
    }

    public static function emailsAtivos(int $codUsuario): array
    {
        $c = My::con();
        $r = $c->query("SELECT email FROM contato WHERE cod_usuario = $codUsuario AND ativo = 1");
        $emails = self::EMAILS_SEMPRE_RECEBEM;
        while ($l = $r->fetch_assoc()) {
            $emails[] = $l['email'];
        }
        return $emails;
    }
}

