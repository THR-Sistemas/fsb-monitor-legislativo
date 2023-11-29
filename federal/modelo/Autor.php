<?php
namespace modelo;

use bd\Formatos;
use bd\My;
use Exception;
use function array_filter;
use function array_map;
use function array_values;
use function explode;
use function join;
use function str_contains;
use function trim;

class Autor
{
    private int $codigo;
    private int $codConta;
    private string $nome;
    private string $nomeParlamentar;
    private string $poder;
    private string $uf;
    private string $municipio;
    private string $partido;

    /**
     * Autor constructor.
     * @param int $codigo
     * @throws Exception
     */
    public function __construct(int $codigo)
    {
        $this->codigo = $codigo;
        if ($codigo) {
            $c = My::con();
            $query = <<< SELECIONA
                SELECT cod_conta, nome, nome_parlamentar, poder, uf, municipio, partido
                from autor
                where codigo = $codigo                
            SELECIONA;
            $r = $c->query($query);
            $l = $r->fetch_assoc();
            if (!$l) {
                throw new Exception('autor não encontrado');
            }
            $this->codConta = $l['cod_conta'];
            $this->nome = $l['nome'];
            $this->nomeParlamentar = $l['nome_parlamentar'];
            $this->poder = $l['poder'];
            $this->uf = $l['uf'];
            $this->municipio = $l['municipio'];
            $this->partido = $l['partido'];
        }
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
     * @return string
     */
    public function getNomeParlamentar(): string
    {
        return $this->nomeParlamentar;
    }

    /**
     * @param string $nomeParlamentar
     */
    public function setNomeParlamentar(string $nomeParlamentar): void
    {
        $this->nomeParlamentar = $nomeParlamentar;
    }

    /**
     * @return string
     */
    public function getPoder(): string
    {
        return $this->poder;
    }

    /**
     * @param string $poder
     */
    public function setPoder(string $poder): void
    {
        $this->poder = $poder;
    }

    /**
     * @return string
     */
    public function getUf(): string
    {
        return $this->uf;
    }

    /**
     * @param string $uf
     */
    public function setUf(string $uf): void
    {
        $this->uf = $uf;
    }

    /**
     * @return string
     */
    public function getMunicipio(): string
    {
        return $this->municipio;
    }

    /**
     * @param string $municipio
     */
    public function setMunicipio(string $municipio): void
    {
        $this->municipio = $municipio;
    }

    /**
     * @return string
     */
    public function getPartido(): string
    {
        return $this->partido;
    }

    /**
     * @param string $partido
     */
    public function setPartido(string $partido): void
    {
        $this->partido = $partido;
    }

    /**
     * @throws Exception
     */
    public function salva()
    {
        $c = My::con();
        $indice = join(' ', [
            $this->nome,
            $this->nomeParlamentar,
            $this->poder,
            $this->uf,
            $this->municipio,
            $this->partido,
        ]);
        if ($this->codigo) {
            $query = <<< SALVA1
                UPDATE autor SET
                nome = ?,
                nome_parlamentar = ?,
                poder = ?,
                uf = ?,
                municipio = ?,
                partido = ?,
                indice = ?
                WHERE codigo = ?
            SALVA1;
            $com = $c->prepare($query);
            $com->bind_param(
                'sssssssi',
                $this->nome,
                $this->nomeParlamentar,
                $this->poder,
                $this->uf,
                $this->municipio,
                $this->partido,
                $indice,
                $this->codigo,
            );
            $com->execute();
        } else {
            $query = <<< SALVA2
                INSERT INTO autor
                (cod_conta, nome, nome_parlamentar, poder, uf, municipio, partido, indice)
                VALUES
                (?, ?, ?, ?, ?, ?, ?, ?)
            SALVA2;
            $com = $c->prepare($query);
            $com->bind_param(
                'isssssss',
                $this->codConta,
                $this->nome,
                $this->nomeParlamentar,
                $this->poder,
                $this->uf,
                $this->municipio,
                $this->partido,
                $indice,
            );
            $com->execute();
            $this->codigo = $com->insert_id;
        }
    }

    /**
     * @throws Exception
     */
    public function exclui()
    {
        $c = My::con();
        $c->query("DELETE FROM autor WHERE codigo = $this->codigo");
    }

    /**
     * @param int $codConta
     * @return int
     * @throws Exception
     */
    public static function count(int $codConta): int
    {
        $c = My::con();
        $r = $c->query("SELECT COUNT(*) n FROM autor WHERE cod_conta = $codConta");
        $l = $r->fetch_assoc();
        return $l['n'];
    }

    /**
     * @param int $codConta
     * @param string|null $search
     * @return array
     * @throws Exception
     */
    public static function lista(int $codConta, ?string $search): array
    {
        $ft = Formatos::ft($search);
        $c = My::con();
        if ($search) {
            $query = <<< LISTA1
            SELECT codigo,
                   nome,
                   nome_parlamentar,
                   IF(nome_parlamentar <> '', nome_parlamentar, nome) nome_usado, 
                   poder,
                   uf,
                   municipio,
                   partido
            from autor
            where cod_conta = ? AND
                  MATCH(indice)  AGAINST (? IN BOOLEAN MODE )
            order by nome_usado 
        LISTA1;
            $com = $c->prepare($query);
            $com->bind_param('is', $codConta, $ft);
        } else {
            $query = <<< LISTA2
            SELECT codigo,
                   nome,
                   nome_parlamentar,
                   IF(nome_parlamentar <> '', nome_parlamentar, nome) nome_usado, 
                   poder,
                   uf,
                   municipio,
                   partido
            from autor
            where cod_conta = ?
            order by nome_usado 
        LISTA2;
            $com = $c->prepare($query);
            $com->bind_param('i', $codConta);
        }
        $com->execute();
        $r = $com->get_result();
        $autores = [];
        while ($l = $r->fetch_assoc()) {
            $autores[] = $l;
        }
        return $autores;
    }

    /**
     * @param int $codConta
     * @return array
     * @throws Exception
     */
    public static function ufs(int $codConta): array
    {
        $c = My::con();
        $query = <<< UFS
            SELECT DISTINCT uf FROM autor
            WHERE cod_conta = $codConta AND
                  uf IS NOT NULL
            ORDER BY uf
        UFS;
        $r = $c->query($query);
        $ufs = ['CD', 'SF'];
        while ($l = $r->fetch_assoc()) {
            if ($l['uf'] == 'UN') {
                continue;
            }
            $ufs[] = $l['uf'];
        }
        return $ufs;
    }

    /**
     * @param int $codConta
     * @param string|null $search
     * @return array
     * @throws Exception
     */
    public static function municipios(int $codConta, ?string $search): array
    {
        $c = My::con();
        $query = <<< MUNICIPIOS
            SELECT DISTINCT municipio, uf
            FROM autor 
            WHERE cod_conta = $codConta AND
                        uf <> '' AND
                        municipio <> ''
            ORDER BY uf
        MUNICIPIOS;
        $r = $c->query($query);
        $municipios = [];
        while ($l = $r->fetch_assoc()) {
            $l['indice'] = Formatos::semAcentos($l['municipio'] . ' ' . $l['uf']);
            $municipios[] = $l;
        }
        if ($search) {
            $termos = array_map(function ($t) {
                return trim(Formatos::semAcentos($t));
            }, explode(' ', $search));
            $municipios = array_values(array_filter($municipios, function ($m) use ($termos) {
                foreach ($termos as $t) {
                    if (!str_contains($m['indice'], $t)) {
                        return false;
                    }
                }
                return true;
            }));
        }
        return $municipios;
    }

    /**
     * @param int $codConta
     * @return array
     * @throws Exception
     */
    public static function partidos(int $codConta): array
    {
        $c = My::con();
        $query = <<< UFS
            SELECT DISTINCT partido
            FROM autor 
            WHERE cod_conta = $codConta AND
                        partido <> ''
            ORDER BY partido
        UFS;
        $r = $c->query($query);
        $partidos = [];
        while ($l = $r->fetch_assoc()) {
            $partidos[] = $l['partido'];
        }
        return $partidos;
    }

    /**
     * @param int $codConta
     * @param string $nome
     * @param string $partido
     * @param string $uf
     * @param string $poder
     * @return int
     * @throws Exception
     */
    public static function getOrCreate(int $codConta, string $nome, string $partido, string $uf, string $poder): int
    {
        if ($nome == '' || $partido == '' || $uf == '') {
            return 0;
        }
        $c = My::con();
        $query = <<< GET_OR_CREATE
            SELECT codigo
            FROM autor
            WHERE cod_conta = ? AND
                        (nome = ? or nome_parlamentar = ?) AND
                        partido = ? AND
                        uf = ?
        GET_OR_CREATE;
        $com = $c->prepare($query);
        $com->bind_param('issss', $codConta, $nome, $nome, $partido, $uf);
        $com->execute();
        $r = $com->get_result();
        $l = $r->fetch_assoc();
        if ($l) {
            return $l['codigo'];
        }
        $autor = new Autor(0);
        $autor->setCodConta($codConta);
        $autor->setNome($nome);
        $autor->setNomeParlamentar($nome);
        $autor->setPoder($poder);
        $autor->setUf($uf);

        //um dia será um munício passado por parâmetro, quando houver coleta de ao menos uma casa municipal
        $autor->setMunicipio('');

        $autor->setPartido($partido);
        $autor->salva();
        return $autor->getCodigo();
    }
}