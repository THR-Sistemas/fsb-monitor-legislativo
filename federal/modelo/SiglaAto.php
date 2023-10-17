<?php

namespace modelo;

use bd\Formatos;
use bd\My;
use Exception;
use function implode;

class SiglaAto
{
    public int $codigo;
    public int $codConta;
    public string $nome;
    public string $sigla;
    public string $uf;
    public ?string $municipio;

    /**
     * @param int $codigo
     * @throws Exception
     */
    public function __construct(int $codigo)
    {
        if ($codigo) {
            $c = My::con();
            $query = <<< CONSTROI
                select cod_conta, nome, sigla, uf, municipio
                from sigla_ato
                where codigo = $codigo
            CONSTROI;
            $r = $c->query($query);
            $l = $r->fetch_assoc();
            if (!$l) {
                throw new Exception('sigla de ato não encontrada');
            }
            $this->codConta = $l['cod_conta'];
            $this->nome = $l['nome'];
            $this->sigla = $l['sigla'];
            $this->uf = $l['uf'];
            $this->municipio = $l['municipio'];
        }
        $this->codigo = $codigo;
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
                UPDATE sigla_ato SET
                nome = ?,
                sigla = ?,
                uf = ?,
                municipio = ?,
                indice = ?
                WHERE codigo = ?
            ALTERA;
            $com = $c->prepare($query);
            $com->bind_param(
                'sssssi',
                $this->nome,
                $this->sigla,
                $this->uf,
                $this->municipio,
                $indice,
                $this->codigo
            );
            $com->execute();
        } else {
            $query = <<< INSERE
                INSERT INTO sigla_ato
                (cod_conta, nome, sigla, uf, municipio, indice)
                VALUES
                (?, ?, ?, ?, ?, ?)
            INSERE;
            $com = $c->prepare($query);
            $com->bind_param(
                'isssss',
                $this->codConta,
                $this->nome,
                $this->sigla,
                $this->uf,
                $this->municipio,
                $indice,
            );
            $com->execute();
            $this->codigo = $com->insert_id;
        }
    }

    public function exclui()
    {
        $c = My::con();
        $c->query("DELETE FROM sigla_ato WHERE codigo = $this->codigo");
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
        if ($search) {
            $search = Formatos::ft($search);
            $query = <<< LISTA1
                SELECT codigo, nome, sigla, uf, municipio
                FROM sigla_ato
                WHERE cod_conta = ? AND
                      MATCH(indice) AGAINST (? IN BOOLEAN MODE)
                ORDER BY uf, municipio
            LISTA1;
            $com = $c->prepare($query);
            $com->bind_param('is', $codConta, $search);
        } else {
            $query = <<< LISTA2
                SELECT codigo, nome, sigla, uf, municipio
                FROM sigla_ato
                WHERE cod_conta = ?
                ORDER BY uf, municipio
            LISTA2;
            $com = $c->prepare($query);
            $com->bind_param('i', $codConta);
        }
        $com->execute();
        $r = $com->get_result();
        $sas = [];
        while ($l = $r->fetch_assoc()) {
            $sas[] = $l;
        }
        return $sas;
    }
}