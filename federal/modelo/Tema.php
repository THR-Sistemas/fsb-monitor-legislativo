<?php
namespace modelo;

use bd\My;
use DateTime;
use DateTimeZone;
use Exception;

class Tema
{
    public int $codigo;
    public int $codCliente;
    public string $tema;
    public string $criacao;

    /**
     * Tema constructor.
     * @param int $codigo
     */
    public function __construct(int $codigo)
    {
        $this->codigo = $codigo;
    }

    /**
     * @param int $codCliente
     * @param string $tema
     * @return Tema
     * @throws Exception
     */
    public static function getOrCreate(int $codCliente, string $tema): Tema
    {
        $c = My::con();
        $query = <<< GET
            SELECT codigo, cod_cliente, tema, criacao
            FROM tema
            WHERE cod_cliente = ? AND
                  tema = ?
        GET;
        $com = $c->prepare($query);
        $com->bind_param('is', $codCliente, $tema);
        $com->execute();
        $r = $com->get_result();
        $l = $r->fetch_assoc();
        if ($l) {
            $t = new Tema(0);
            $t->codigo = $l['codigo'];
            $t->codCliente = $l['cod_cliente'];
            $t->tema = $l['tema'];
            $t->criacao = $l['criacao'];
            return $t;
        }
        $now = (new DateTime('now', new DateTimeZone('America/Sao_Paulo')))->format('Y-m-d H:i:s');
        $query = <<< CREATE
            INSERT INTO tema
            (cod_cliente, tema, criacao)
            VALUES
            (?, ?, ?)                        
        CREATE;
        $com = $c->prepare($query);
        $com->bind_param('iss', $codCliente, $tema, $now);
        $com->execute();
        $id = $com->insert_id;
        $t = new Tema(0);
        $t->codigo = $id;
        $t->codCliente = $codCliente;
        $t->tema = $tema;
        $t->criacao = $now;
        return $t;
    }

    /**
     * @param array $cods
     * @return array
     * @throws Exception
     */
    public static function TemasPorCods(array $cods): array
    {
        $c = My::con();
        $r = $c->query("SELECT codigo, tema FROM tema");
        $m = [];
        while ($l = $r->fetch_assoc()) {
            $m[$l['codigo']] = $l['tema'];
        }
        $temas = [];
        foreach ($cods as $cod) {
            $temas[] = $m[$cod];
        }
        return $temas;
    }
}