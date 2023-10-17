<?php
namespace modelo;

use bd\Formatos;
use bd\My;
use Exception;

class Municipio
{
    /**
     * @param string|null $search
     * @return array
     * @throws Exception
     */
    public static function find(?string $search): array
    {
        $c = My::con();
        if ($search) {
            $search = Formatos::ft($search);
            $query = <<< FIND1
                SELECT nome municipio, uf
                FROM municipio
                WHERE MATCH (indice) AGAINST (? IN BOOLEAN MODE)
                ORDER BY uf, nome
            FIND1;
            $com = $c->prepare($query);
            $com->bind_param('s', $search);
        } else {
            $query = <<< FIND1
                SELECT nome municipio, uf
                FROM municipio
                ORDER BY uf, nome
            FIND1;
            $com = $c->prepare($query);
        }
        $com->execute();
        $r = $com->get_result();
        $municipios = [];
        while ($l = $r->fetch_assoc()) {
            $municipios[] = $l;
        }
        $com->close();
        $r->close();
        return $municipios;
    }

    /**
     * @param string|null $uf
     * @return array
     * @throws Exception
     */
    public static function lista(?string $uf): array
    {
        $c = My::con();
        if ($uf) {
            $query = <<< LISTA1
                SELECT nome municipio, uf
                FROM municipio
                WHERE uf = ?
                ORDER BY uf, nome
            LISTA1;
            $com = $c->prepare($query);
            $com->bind_param('s', $uf);
            $com->execute();
            $r = $com->get_result();
        } else {
            $query = <<< LISTA2
                SELECT nome municipio, uf
                FROM municipio
                ORDER BY uf, nome
            LISTA2;
            $r = $c->query($query);
        }
        $municipios = [];
        while ($l = $r->fetch_assoc()) {
            $municipios[] = $l;
        }
        return $municipios;
    }
}