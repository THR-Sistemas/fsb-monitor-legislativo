<?php
namespace modelo;

use app\client\AgenteFederalClient;
use bd\Formatos;
use bd\My;
use DateTime;
use Exception;
use function array_fill;
use function array_filter;
use function array_map;
use function array_merge;
use function array_values;
use function count;
use function dd;
use function domFilesApp;
use function explode;
use function func_get_args;
use function implode;
use function in_array;
use function max;
use function preg_match;
use function preg_replace;
use function str_contains;
use function strip_tags;
use function substr;
use const SITE;
use Throwable;

class Proposicao
{

    const REGIMES = [
        'ordinario' => 'Ordinário',
        'especial' => 'Especial',
        'prioridade' => 'Prioridade',
        'urgencia' => 'Urgência',
    ];

    const FORMAS_TRAMITACAO = [
        'conclusivo_comissoes' => 'Conclusivo/Terminativo das Comissões',
        'apreciacao_plenario' => 'Sujeito à Apreciação em Plenário',
    ];

    const STATI = [
        'tramitacao' => 'Em tramitação',
        'arquivado' => 'Arquivado',
        'norma' => 'Transf. norma',
    ];

    const DOMINIOS_SENSOR = [
        'aplicnt.camara.rj.gov.br' => 'RJ - Rio de Janeiro',
        'www3.alerj.rj.gov.br' => 'RJ',
    ];

    private int $codigo;
    private int $codConta;
    private string $poder;
    private string $uf;
    private ?string $municipio;
    private string $tipo;
    private int $numero;
    private int $ano;
    private string $ementa;
    private string $data;
    private string $dataDiario;
    private string $regime;
    private string $formaTramitacao;
    private string $status;
    private bool $acompanhada;
    private string $integra;
    private ?string $explicacao;
    private ?string $link;
    private string $indice;
    private string $criacao;
    private string $alteracao;
    private ?string $ultimaNovidade;

    /**
     * Proposicao constructor.
     * @param int $codigo
     * @throws Exception
     */
    public function __construct(int $codigo)
    {
        if ($codigo) {
            $c = My::con();
            $query = <<< SELECIONA_UM
                select cod_conta, poder, uf, municipio, tipo, numero, ano, ementa, `data`, data_diario,
                       regime, forma_tramitacao, `status`, acompanhada, integra, explicacao, link, criacao, alteracao,                       
                       ultima_novidade
                from proposicao
                where codigo = $codigo
            SELECIONA_UM;
            $r = $c->query($query);
            $l = $r->fetch_assoc();
            if (!$l) {
                throw new Exception('proposiçao não cadastrada');
            }
            $this->codConta = $l['cod_conta'];
            $this->poder = $l['poder'];
            $this->uf = $l['uf'];
            $this->municipio = $l['municipio'];
            $this->tipo = $l['tipo'];
            $this->numero = $l['numero'];
            $this->ano = $l['ano'];
            $this->ementa = $l['ementa'];
            $this->data = $l['data'];
            $this->dataDiario = $l['data_diario'];
            $this->regime = $l['regime'];
            $this->formaTramitacao = $l['forma_tramitacao'];
            $this->status = $l['status'];
            $this->acompanhada = $l['acompanhada'] == 1;
            $this->integra = $l['integra'];
            $this->explicacao = $l['explicacao'];
            $this->link = $l['link'];
            $this->criacao = $l['criacao'];
            $this->ultimaNovidade = $l['ultima_novidade'];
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
     * @return string|null
     */
    public function getMunicipio(): ?string
    {
        return $this->municipio;
    }

    /**
     * @param string|null $municipio
     */
    public function setMunicipio(?string $municipio): void
    {
        if (!$municipio) {
            $municipio = null;
        }
        $this->municipio = $municipio;
    }

    /**
     * @return string
     */
    public function getTipo(): string
    {
        return $this->tipo;
    }

    /**
     * @param string $tipo
     */
    public function setTipo(string $tipo): void
    {
        $this->tipo = $tipo;
    }

    /**
     * @return int
     */
    public function getNumero(): int
    {
        return $this->numero;
    }

    /**
     * @param int $numero
     */
    public function setNumero(int $numero): void
    {
        $this->numero = $numero;
    }

    /**
     * @return int
     */
    public function getAno(): int
    {
        return $this->ano;
    }

    /**
     * @param int $ano
     */
    public function setAno(int $ano): void
    {
        $this->ano = $ano;
    }

    /**
     * @return string
     */
    public function getEmenta(): string
    {
        return $this->ementa;
    }

    /**
     * @param string $ementa
     */
    public function setEmenta(string $ementa): void
    {
        $this->ementa = $ementa;
    }

    /**
     * @return string
     */
    public function getData(): string
    {
        return $this->data;
    }

    /**
     * @param string $data
     */
    public function setData(string $data): void
    {
        $this->data = substr($data, 0, 10);
    }

    /**
     * @return string
     */
    public function getDataDiario(): string
    {
        return $this->dataDiario;
    }

    /**
     * @param string $dataDiario
     */
    public function setDataDiario(string $dataDiario): void
    {
        $this->dataDiario = substr($dataDiario, 0, 10);
    }

    /**
     * @return string
     */
    public function getRegime(): string
    {
        return $this->regime;
    }

    /**
     * @param string $regime
     */
    public function setRegime(string $regime): void
    {
        $this->regime = $regime;
        if (in_array($regime, self::REGIMES)) {
            return;
        }
        if ($regime == '.') {
            $this->regime = 'ordinario';
            return;
        }
        if (str_contains($regime, 'Ordinária')) {
            $this->regime = 'ordinario';
            return;
        }
        if (str_contains($regime, 'Prioridade')) {
            $this->regime = 'prioridade';
            return;
        }
        if (str_contains($regime, 'Urgência')) {
            $this->regime = 'urgencia';
            return;
        }
        if (str_contains($regime, 'Especial')) {
            $this->regime = 'especial';
            return;
        }
        $this->regime = 'ordinario';
    }

    /**
     * @return string
     */
    public function getFormaTramitacao(): string
    {
        return $this->formaTramitacao;
    }

    /**
     * @param string $formaTramitacao
     */
    public function setFormaTramitacao(string $formaTramitacao): void
    {
        $this->formaTramitacao = $formaTramitacao;
    }

    /**
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }

    /**
     * @param string $status
     */
    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    /**
     * @return bool
     */
    public function isAcompanhada(): bool
    {
        return $this->acompanhada;
    }

    /**
     * @param bool $acompanhada
     */
    public function setAcompanhada(bool $acompanhada): void
    {
        $this->acompanhada = $acompanhada;
    }

    /**
     * @return string
     */
    public function getIntegra(): string
    {
        return $this->integra;
    }

    /**
     * @param string $integra
     */
    public function setIntegra(string $integra): void
    {
        $this->integra = $integra;
    }

    public function montaIntegra(string $integra): void
    {
        $nomeTipo = Tipo::nomeBySigla($this->codConta, $this->tipo) ?? $this->tipo;
        $texto = "$nomeTipo nº $this->numero/$this->ano";
        //language=html
        $this->integra = "<a href=\"$integra\">$texto</a>";
    }

    /**
     * @return string|null
     */
    public function getExplicacao(): ?string
    {
        return $this->explicacao;
    }

    /**
     * @param string|null $explicacao
     */
    public function setExplicacao(?string $explicacao): void
    {
        if ($explicacao == '') {
            $explicacao = null;
        }
        $this->explicacao = $explicacao;
    }

    /**
     * @return string|null
     */
    public function getLink(): ?string
    {
        return $this->link;
    }

    /**
     * @param string|null $link
     * @param string|null $uf
     * @param int|null $codigo
     * @return void
     */
    public function setLink(?string $link, ?string $uf, ?int $codigo): void
    {
        if (!$link) {
            $this->link = null;
            return;
        }
        if ($uf == 'SF' && $codigo) {
            $this->link = "https://www25.senado.leg.br/web/atividade/materias/-/materia/$codigo";
            return;
        }
        if ($uf == 'CD' && $codigo) {
            $this->link = "https://www.camara.leg.br/proposicoesWeb/fichadetramitacao?idProposicao=$codigo";
            return;
        }
        $this->link = $link;
    }

    /**
     * @return string
     */
    public function getIndice(): string
    {
        return $this->indice;
    }

    /**
     * @param string $indice
     */
    public function setIndice(string $indice): void
    {
        $this->indice = $indice;
    }

    /**
     * @return string
     */
    public function getCriacao(): string
    {
        return $this->criacao;
    }

    /**
     * @param string $criacao
     */
    public function setCriacao(string $criacao): void
    {
        $this->criacao = $criacao;
    }

    /**
     * @return string
     */
    public function getAlteracao(): string
    {
        return $this->alteracao;
    }

    /**
     * @param string $alteracao
     */
    public function setAlteracao(string $alteracao): void
    {
        $this->alteracao = $alteracao;
    }

    /**
     * @return string|null
     */
    public function getUltimaNovidade(): ?string
    {
        return $this->ultimaNovidade;
    }

    /**
     * @param string|null $ultimaNovidade
     */
    public function setUltimaNovidade(?string $ultimaNovidade): void
    {
        $this->ultimaNovidade = $ultimaNovidade;
    }

    /**
     * @param array|null $autores
     * @param array|null $setores
     * @param array|null $segmentos
     * @param array|null $assuntos
     * @throws Exception
     */
    public function salva(?array $autores, ?array $setores, ?array $segmentos, ?array $assuntos)
    {
        $c = My::con();
        $acompanhada = $this->acompanhada ? 1 : 0;
        if ($this->codigo) {
            $query = <<< ALTERA
                update proposicao set
                poder = ?,
                uf = ?,
                municipio = ?,
                tipo = ?,
                numero = ?,
                ano = ?,
                ementa = ?,
                `data` = ?,
                data_diario = ?,
                regime = ?,
                forma_tramitacao = ?,
                `status` = ?,
                acompanhada = ?,
                integra = ?,
                explicacao = ?,
                link = ?,
                alteracao = NOW()                                      
                where codigo = ?
            ALTERA;
            $com = $c->prepare($query);
            $com->bind_param(
                'ssssiissssssisssi',
                $this->poder,
                $this->uf,
                $this->municipio,
                $this->tipo,
                $this->numero,
                $this->ano,
                $this->ementa,
                $this->data,
                $this->dataDiario,
                $this->regime,
                $this->formaTramitacao,
                $this->status,
                $acompanhada,
                $this->integra,
                $this->explicacao,
                $this->link,
                $this->codigo
            );
            $com->execute();
        } else {
            $query = <<< INSERE
                INSERT INTO proposicao
                (
                 cod_conta, poder, uf, municipio, tipo,
                 numero, ano, ementa, `data`, data_diario, regime,
                 forma_tramitacao, `status`, acompanhada, integra, explicacao, link,
                 indice, criacao, alteracao
                )
                VALUES
                (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'indice', NOW(), NOW())
            INSERE;
            $com = $c->prepare($query);
            $com->bind_param(
                'issssiissssssisss',
                $this->codConta,
                $this->poder,
                $this->uf,
                $this->municipio,
                $this->tipo,
                $this->numero,
                $this->ano,
                $this->ementa,
                $this->data,
                $this->dataDiario,
                $this->regime,
                $this->formaTramitacao,
                $this->status,
                $acompanhada,
                $this->integra,
                $this->explicacao,
                $this->link,
            );
            $com->execute();
            $this->codigo = $com->insert_id;
        }
        if ($autores !== null) {
            $this->salvaAutores($autores);
        }
        if ($setores !== null) {
            $this->salvaSetores($setores);
        }
        if ($segmentos !== null) {
            $this->salvaSegmentos($segmentos);
        }
        if ($assuntos !== null) {
            $this->salvaAssuntos($assuntos);
        }
        $this->indexa();
        $this->insereSensor();
    }

    /**
     * @throws Exception
     */
    public function notifica()
    {
        $c = My::con();
        $c->query("UPDATE proposicao SET notificacao = NOW() WHERE codigo = $this->codigo");
    }

    /**
     * @param array $autores
     * @throws Exception
     */
    private function salvaAutores(array $autores): void
    {
        $c = My::con();
        $c->query("DELETE FROM proposicao_autor WHERE cod_proposicao = $this->codigo");
        $com = $c->prepare("INSERT INTO proposicao_autor (cod_proposicao, cod_autor) VALUES (?, ?)");
        foreach ($autores as $codAutor) {
            $com->bind_param('ii', $this->codigo, $codAutor);
            $com->execute();
        }
    }

    /**
     * @param array $setores
     * @throws Exception
     */
    public function salvaSetores(array $setores)
    {
        $c = My::con();
        $c->query("DELETE FROM proposicao_setor WHERE cod_proposicao = $this->codigo");
        $com = $c->prepare("insert into proposicao_setor (cod_proposicao, setor) values (?, ?)");
        foreach ($setores as $setor) {
            $com->bind_param('is', $this->codigo, $setor);
            $com->execute();
        }
    }

    /**
     * @param array $segmentos
     * @throws Exception
     */
    public function salvaSegmentos(array $segmentos)
    {
        $c = My::con();
        $c->query("DELETE FROM proposicao_segmento WHERE cod_proposicao = $this->codigo");
        $com = $c->prepare("insert into proposicao_segmento (cod_proposicao, cod_segmento) values (?, ?)");
        foreach ($segmentos as $segmento) {
            $com->bind_param('is', $this->codigo, $segmento);
            $com->execute();
        }
    }

    /**
     * @param array $assuntos
     * @throws Exception
     */
    public function salvaAssuntos(array $assuntos)
    {
        $c = My::con();
        $c->query("DELETE FROM proposicao_assunto WHERE cod_proposicao = $this->codigo");
        $com = $c->prepare("insert into proposicao_assunto (cod_proposicao, cod_assunto) values (?, ?)");
        foreach ($assuntos as $assunto) {
            $com->bind_param('is', $this->codigo, $assunto);
            $com->execute();
        }
    }

    /**
     * @return array
     * @throws Exception
     */
    public function autores(): array
    {
        $c = My::con();
        $query = <<< AUTORES
            SELECT a.codigo, a.nome, a.partido, a.uf
            FROM proposicao_autor pa
            INNER JOIN autor a ON pa.cod_autor = a.codigo
            WHERE pa.cod_proposicao = $this->codigo
        AUTORES;
        $r = $c->query($query);
        $autores = [];
        while ($l = $r->fetch_assoc()) {
            $autores[] = $l;
        }
        return $autores;
    }

    /**
     * @return array
     * @throws Exception
     */
    public function setores(): array
    {
        $c = My::con();
        $query = <<< SETORES
            SELECT setor
            FROM proposicao_setor
            WHERE cod_proposicao = $this->codigo
        SETORES;
        $r = $c->query($query);
        $setores = [];
        while ($l = $r->fetch_assoc()) {
            $setores[] = $l['setor'];
        }
        return $setores;
    }

    /**
     * @return array
     * @throws Exception
     */
    public function segmentos(): array
    {
        $c = My::con();
        $query = <<< SEGMENTOS
            SELECT s.codigo, s.nome, ps.cod_proposicao IS NOT NULL sel
            FROM segmento s
            LEFT JOIN proposicao_segmento ps ON s.codigo = ps.cod_segmento AND ps.cod_proposicao = $this->codigo
        SEGMENTOS;
        $r = $c->query($query);
        $segmentos = [];
        while ($l = $r->fetch_assoc()) {
            $segmentos[] = $l;
        }
        return $segmentos;
    }

    /**
     * @return array
     * @throws Exception
     */
    public function assuntos(): array
    {
        $c = My::con();
        $query = <<< ASSUNTOS
            SELECT a.codigo, a.nome, pa.cod_proposicao IS NOT NULL sel
            FROM assunto a
            LEFT JOIN proposicao_assunto pa ON a.codigo = pa.cod_assunto AND pa.cod_proposicao = $this->codigo
        ASSUNTOS;
        $r = $c->query($query);
        $assuntos = [];
        while ($l = $r->fetch_assoc()) {
            $assuntos[] = $l;
        }
        return $assuntos;
    }

    /**
     * @throws Exception
     */
    public function indexa()
    {
        if (!$this->codigo) {
            return;
        }
        $c = My::con();
        $termos = [
            $this->tipo,
            $this->numero,
            $this->ano,
            'num_ano' . $this->numero . '_' . $this->ano,
            $this->poder,
            $this->uf,
            $this->municipio,
            $this->ementa,
            $this->explicacao,
        ];
        foreach ($this->autores() as $autor) {
            $termos[] = $autor['nome'];
        }
        foreach ($this->clientes() as $cliente) {
            if ($cliente['associado'] == 0) {
                continue;
            }
            $termos[] = $cliente['usuario'];
        }
        $indice = implode(' ', $termos);
        $com = $c->prepare("UPDATE proposicao SET indice = ? WHERE codigo = ?");
        $com->bind_param('si', $indice, $this->codigo);
        $com->execute();
    }

    /**
     * @throws Exception
     */
    public function exclui()
    {
        $c = My::con();
        $c->query("DELETE FROM proposicao WHERE codigo = $this->codigo");
    }

    /**
     * @return array
     * @throws Exception
     */
    public function tramitacoes(): array
    {
        return Tramitacao::lista($this->codigo);
    }

    /**
     * @return array
     * @throws Exception
     */
    public function despacho(): array
    {
        $c = My::con();
        $whereMunicipio = "TRUE";
        if ($this->municipio) {
            $whereMunicipio = "c.municipio = ?";
        }
        $query = <<< COMISSOES_FUTURAS
            SELECT c.codigo, c.sigla, c.nome, IFNULL(cf.ordem, 255) ordem, IF(cf.ordem IS NULL, 0, 1) checked
            FROM comissao c
            LEFT JOIN comissao_futura cf ON c.codigo = cf.cod_comissao AND cf.cod_proposicao = ?
            WHERE c.uf = ? AND $whereMunicipio
            ORDER BY ordem, c.sigla
        COMISSOES_FUTURAS;
        $com = $c->prepare($query);
        if ($this->municipio) {
            $com->bind_param('iss', $this->codigo, $this->uf, $this->municipio);
        } else {
            $com->bind_param('is', $this->codigo, $this->uf);
        }
        $com->execute();
        $r = $com->get_result();
        $comissoes = [];
        while ($l = $r->fetch_assoc()) {
            $comissoes[] = $l;
        }
        return $comissoes;
    }

    /**
     * @return array
     * @throws Exception
     */
    public function comissoesFuturas(): array
    {
        $visitadas = [];
        foreach ($this->tramitacoes() as $t) {
            if ($t['cod_comissao']) {
                $visitadas[$t['cod_comissao']] = true;
            }
        }
        $cfs = [];
        foreach ($this->despacho() as $d) {
            if ($d['checked'] && !isset($visitadas[$d['codigo']])) {
                $cfs[] = $d;
            }
        }
        return $cfs;
    }

    /**
     * @param array $cods
     * @throws Exception
     */
    public function salvaComissoesFuturas(array $cods)
    {
        $c = My::con();
        $c->query("DELETE FROM comissao_futura WHERE cod_proposicao = $this->codigo");
        $query = <<< SALVA_COMISSAO_FUTURA
            INSERT INTO comissao_futura
            (cod_proposicao, cod_comissao, ordem)
            VALUES
            (?, ?, ?)
        SALVA_COMISSAO_FUTURA;
        $com = $c->prepare($query);
        foreach ($cods as $i => $cod) {
            $com->bind_param('iii', $this->codigo, $cod, $i);
            $com->execute();
        }
    }

    /**
     * @param int $codConta
     * @param string|null $texto
     * @return array
     * @throws Exception
     */
    public function pesquisarApensar(int $codConta, ?string $texto): array
    {
        $cods = array_map(function ($a) {
            return $a['codigo'];
        }, $this->apensadas());
        return array_values(array_filter(self::lista($codConta, $texto, null, null, null), function ($p) use ($cods) {
            if ($p['codigo'] == $this->codigo) {
                return false;
            }
            if (in_array($p['codigo'], $cods)) {
                return false;
            }
            return true;
        }));
    }

    /**
     * @param int $codB
     * @throws Exception
     */
    public function insereApensando(int $codB)
    {
        $c = My::con();
        $query = <<< INSERE_APENSADO
            INSERT INTO proposicao_apensada
            (cod_a, cod_b, criacao)
            VALUES
            ($this->codigo, $codB, NOW())
        INSERE_APENSADO;
        $c->query($query);
    }

    /**
     * @param int $cod
     * @throws Exception
     */
    public function removeApensado(int $cod)
    {
        $c = My::con();
        $query = <<< REMOVE_APENSADO
            DELETE FROM proposicao_apensada
            WHERE   cod_a = $this->codigo AND cod_b = $cod OR
                    cod_a = $cod AND cod_b = $this->codigo
        REMOVE_APENSADO;
        $c->query($query);
    }

    /**
     * @return array
     * @throws Exception
     */
    public function apensadas(): array
    {
        $c = My::con();
        $query = <<< APENSADAS
            SELECT p.codigo, p.tipo, p.numero, p.ano, p.municipio, p.uf, p.ementa                       
            FROM proposicao p
            INNER JOIN (
                SELECT cod_b codigo
                FROM proposicao_apensada
                WHERE cod_a = $this->codigo
            
                UNION 
            
                SELECT cod_a codigo
                FROM proposicao_apensada
                WHERE cod_b = $this->codigo
            ) A ON p.codigo = A.codigo
        APENSADAS;
        $r = $c->query($query);
        $apensadas = [];
        while ($l = $r->fetch_assoc()) {
            if ($l['municipio']) {
                $l['localidade'] = "{$l['uf']} - {$l['municipio']}";
                $l['string'] = "{$l['tipo']} {$l['numero']}/{$l['ano']} {$l['uf']} - {$l['municipio']}";
            } else {
                $l['localidade'] = "{$l['uf']}";
                $l['string'] = "{$l['tipo']} {$l['numero']}/{$l['ano']} {$l['uf']}";
            }
            $apensadas[] = $l;
        }
        return $apensadas;
    }

    /**
     * @return array
     * @throws Exception
     */
    public function clientes(): array
    {
        $c = My::con();
        $query = <<< CLIENTES
            SELECT u.codigo, u.usuario, u.email, A.tempo_real IS NOT NULL associado, A.tempo_real,
                   A.criacao, IF(A.data IS NOT NULL, 'cliente', 'admin') associador
            FROM usuario u
            LEFT JOIN (
                SELECT u.codigo, pc.tempo_real, pc.data, pc.criacao
                FROM proposicao_cliente pc
                INNER JOIN usuario u ON pc.cod_cliente = u.codigo
                WHERE pc.cod_proposicao = $this->codigo
            ) A ON u.codigo = A.codigo
            WHERE u.perfil = 'cliente'
            ORDER BY associado DESC, u.usuario
        CLIENTES;
        $r = $c->query($query);
        $clientes = [];
        while ($l = $r->fetch_assoc()) {
            $l['tempo_real'] = $l['tempo_real'] == 1 ? 1 : 0;
            $clientes[] = $l;
        }
        return $clientes;
    }

    public function cliente(int $codigo): array
    {
        $clientes = $this->clientes();
        foreach ($clientes as $cliente) {
            if ($cliente['codigo'] == $codigo) {
                return $cliente;
            }
        }
        return [
            'codigo' => $codigo,
            'usuario' => null,
            'associado' => 0,
            'tempo_real' => 0,
        ];
    }

    /**
     * @param int $codCliente
     * @param int $tempoReal
     * @throws Exception
     */
    public function salvaTempoReal(int $codCliente, int $tempoReal)
    {
        $c = My::con();
        $query = <<< SALVA_TEMPO_REAL
            UPDATE proposicao_cliente SET tempo_real = $tempoReal
            WHERE cod_proposicao = $this->codigo AND cod_cliente = $codCliente
        SALVA_TEMPO_REAL;
        $c->query($query);
    }

    /**
     * @param int $codigo
     * @throws Exception
     */
    public function filtraCliente(int $codigo)
    {
        foreach ($this->clientes() as $cliente) {
            if ($cliente['codigo'] == $codigo) {
                return;
            }
        }
        throw new Exception('sem autorização para esta proposição');
    }

    /**
     * @param int $codCliente
     * @param bool $associar
     * @param bool $tempoReal
     * @param bool $proprioCliente
     * @return void
     * @throws Exception
     */
    public function associaDissociaCliente(int $codCliente, bool $associar, bool $tempoReal, bool $proprioCliente)
    {
        $c = My::con();
        if ($associar) {
            $tempoReal = $tempoReal ? 1 : 0;
            if ($proprioCliente) {
                $c->query(
                    "REPLACE INTO proposicao_cliente VALUES ($this->codigo, $codCliente, $tempoReal, NOW(), NOW())"
                );
            } else {
                $c->query(
                    "REPLACE INTO proposicao_cliente VALUES ($this->codigo, $codCliente, $tempoReal, NULL, NOW())"
                );
            }
        } else {
            $c->query(
                "DELETE FROM proposicao_cliente WHERE cod_proposicao = $this->codigo AND cod_cliente = $codCliente"
            );
        }
        $this->indexa();
    }

    /**
     * @param int $codCliente
     * @param string $tema
     * @throws Exception
     */
    public function addTema(int $codCliente, string $tema)
    {
        if (str_contains($tema, ';')) {
            throw new Exception('tema não pode conter ";"');
        }
        $tema = Tema::getOrCreate($codCliente, $tema);
        $c = My::con();
        $c->query("INSERT IGNORE INTO proposicao_tema VALUES ($this->codigo, $tema->codigo)");
    }

    public function temas(int $codCliente): array
    {
        $c = My::con();
        $query = <<< TEMAS
            SELECT t.codigo, t.tema, t.criacao
            FROM tema t
            INNER JOIN proposicao_tema pt ON t.codigo = pt.cod_tema
            WHERE t.cod_cliente = $codCliente AND
                  pt.cod_proposicao = $this->codigo
            ORDER BY t.tema
        TEMAS;
        $r = $c->query($query);
        $temas = [];
        while ($l = $r->fetch_assoc()) {
            $temas[] = $l;
        }
        return $temas;
    }

    /**
     * @param int $codTema
     * @throws Exception
     */
    public function removeTema(int $codTema)
    {
        $c = My::con();
        $c->query("DELETE FROM proposicao_tema WHERE cod_proposicao = $this->codigo AND cod_tema = $codTema");
    }

    /**
     * @throws Exception
     */
    public function salvaAlteracaoAgora()
    {
        $c = My::con();
        $c->query("UPDATE proposicao SET alteracao = NOW() WHERE codigo = $this->codigo");
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        if ($this->municipio) {
            return "$this->tipo $this->numero/$this->ano $this->uf - $this->municipio";
        }
        return "$this->tipo $this->numero/$this->ano $this->uf";
    }

    public function identificacao(): string
    {
        if ($this->municipio) {
            return "$this->tipo $this->numero/$this->ano $this->uf - $this->municipio";
        }
        return "$this->tipo $this->numero/$this->ano $this->uf";
    }

    /**
     * @return void
     * @throws Exception
     */
    public function insereSensor(): void
    {
        $abrangencia = null;
        foreach (self::DOMINIOS_SENSOR as $k => $v) {
            if ($this->link !== null && str_contains($this->link, $k)) {
                $abrangencia = $v;
                break;
            }
        }
        if (!$abrangencia) {
            return;
        }
        $cliente = new AgenteFederalClient();
        try {
            $cliente->proposicaoInsere($this->numero, $this->ano, $abrangencia, $this->tipo, $this->link, 1);
        } catch (Throwable $e) {

        }
    }

    /**
     * @param int $codConta
     * @param string|null $texto
     * @param string|null $uf
     * @param string|null $municipio
     * @param string|null $status
     * @return array
     * @throws Exception
     */
    public static function lista(int $codConta, ?string $texto, ?string $uf, ?string $municipio, ?string $status): array
    {
        $c = My::con();
        $texto = preg_replace('/(\d+)\/(\d+)/', "num_ano$1_$2", $texto);
        $texto = Formatos::ft($texto);
        if ($texto) {
            $query = <<< LISTA2
                SELECT codigo, tipo, numero, ano, municipio, uf, ementa,
                       EXISTS (SELECT * FROM proposicao_cliente WHERE cod_proposicao = p.codigo) tem_clientes,
                       (SELECT MAX(data_tramitacao) FROM tramitacao WHERE cod_proposicao = p.codigo) ultima_tramitacao,
                       notificacao, p.status
                FROM proposicao p
                WHERE cod_conta = ? AND
                      MATCH(indice) AGAINST (? IN BOOLEAN MODE )
                ORDER BY alteracao DESC
                LIMIT 1000
            LISTA2;
            $com = $c->prepare($query);
            $com->bind_param('is', $codConta, $texto);
        } else {
            $query = <<< LISTA2
                SELECT codigo, tipo, numero, ano, municipio, uf, ementa,
                       EXISTS (SELECT * FROM proposicao_cliente WHERE cod_proposicao = p.codigo) tem_clientes,
                       (SELECT MAX(data_tramitacao) FROM tramitacao WHERE cod_proposicao = p.codigo) ultima_tramitacao,
                       notificacao, p.status
                FROM proposicao p
                WHERE cod_conta = ?
                ORDER BY alteracao DESC                
            LISTA2;
            $com = $c->prepare($query);
            $com->bind_param('i', $codConta);
        }
        $com->execute();
        $r = $com->get_result();
        $proposicoes = [];
        while ($l = $r->fetch_assoc()) {
            $dt = new DateTime($l['ultima_tramitacao'] ?: 'now');
            $l['dias'] = (new DateTime())->diff($dt)->format('%a');
            if (!$texto && !$uf && !$municipio && !$status) {
                if ($l['tem_clientes'] == 1 || $l['dias'] > 7) {
                    continue;
                }
            }
            $proposicoes[] = $l;
        }
        if ($uf) {
            $proposicoes = array_values(array_filter($proposicoes, function ($p) use ($uf) {
                return $uf == $p['uf'];
            }));
        }
        if ($municipio) {
            if ($municipio == 'Estadual' || $municipio == 'Federal') {
                $proposicoes = array_values(array_filter($proposicoes, function ($p) {
                    return $p['municipio'] === null;
                }));
            } else {
                $proposicoes = array_values(array_filter($proposicoes, function ($p) use ($municipio) {
                    return $municipio == $p['municipio'];
                }));
            }
        }
        if ($status) {
            $proposicoes = array_values(array_filter($proposicoes, function ($p) use ($status) {
                return $status == $p['status'];
            }));
        }
        return $proposicoes;
    }

    /**
     * @param int $codCliente
     * @return array
     * @throws Exception
     */
    public static function ufs(int $codCliente): array
    {
        $c = My::con();
        if ($codCliente != 0) {
            $query = <<< UFS
                select p.uf, count(*) count
                from proposicao_cliente pc
                inner join proposicao p on pc.cod_proposicao = p.codigo
                where pc.cod_cliente = $codCliente
                group by p.uf
                order by p.uf
            UFS;
        } else {
            $query = <<< UFS
                select p.uf, count(*) count
                from proposicao p
                group by p.uf
                order by p.uf
            UFS;
        }
        $r = $c->query($query);
        $ufs = [];
        while ($l = $r->fetch_assoc()) {
            $ufs[] = $l;
        }
        return $ufs;
    }

    /**
     * @param int $codCliente
     * @param string|null $uf
     * @return array
     * @throws Exception
     */
    public static function municipios(int $codCliente, ?string $uf): array
    {
        if (!$uf) {
            return [];
        }
        $c = My::con();
        if ($codCliente != 0) {
            $query = <<< UFS
                SELECT p.municipio, COUNT(*) count
                FROM proposicao_cliente pc
                INNER JOIN proposicao p ON pc.cod_proposicao = p.codigo
                WHERE pc.cod_cliente = ? AND
                      p.uf = ?
                GROUP BY p.municipio
                ORDER BY p.municipio
            UFS;
            $com = $c->prepare($query);
            $com->bind_param('is', $codCliente, $uf);
        } else {
            $query = <<< UFS
                SELECT p.municipio, COUNT(*) count
                FROM proposicao p
                WHERE p.uf = ?
                GROUP BY p.municipio
                ORDER BY p.municipio
            UFS;
            $com = $c->prepare($query);
            $com->bind_param('s', $uf);
        }
        $com->execute();
        $r = $com->get_result();
        $municipios = [];
        while ($l = $r->fetch_assoc()) {
            if (!$l['municipio']) {
                if (in_array($uf, ['UN', 'CD', 'SF'])) {
                    $l['municipio'] = 'Federal';
                } else {
                    $l['municipio'] = 'Estadual';
                }
            }
            $municipios[] = $l;
        }
        return $municipios;
    }

    /**
     * @param int $codCliente
     * @return array
     * @throws Exception
     */
    public static function muns(int $codCliente): array
    {
        $c = My::con();
        $query = <<< UFS
            SELECT p.municipio, p.uf, COUNT(*) count
            FROM proposicao_cliente pc
            INNER JOIN proposicao p ON pc.cod_proposicao = p.codigo
            WHERE pc.cod_cliente = $codCliente
            GROUP BY p.municipio, p.uf
            ORDER BY p.uf, p.municipio
        UFS;
        $r = $c->query($query);
        $muns = [];
        while ($l = $r->fetch_assoc()) {
            if (!$l['municipio']) {
                if (in_array($l['uf'], ['UN', 'CD', 'SF'])) {
                    $l['municipio'] = 'Federal';
                } else {
                    $l['municipio'] = 'Estadual';
                }
            }
            $muns[] = $l;
        }
        return $muns;
    }

    /**
     * @param int $codCliente
     * @return array
     * @throws Exception
     */
    public static function allTemas(int $codCliente): array
    {
        $c = My::con();
        $query = <<< ALL_TEMAS
            select t.codigo, t.tema, count(*) count
            from tema t
            inner join proposicao_tema pt on t.codigo = pt.cod_tema
            inner join proposicao p on pt.cod_proposicao = p.codigo
            inner join proposicao_cliente pc on p.codigo = pc.cod_proposicao
            where pc.cod_cliente = $codCliente and t.cod_cliente = $codCliente
            group by t.codigo, t.tema
            order by t.tema
        ALL_TEMAS;
        $r = $c->query($query);
        $temas = [];
        while ($l = $r->fetch_assoc()) {
            $temas[] = $l;
        }
        $temas[] = [
            'codigo' => 0,
            'tema' => 'Sem',
            'count' => 0,
        ];
        return $temas;
    }

    /**
     * @param int $codCliente
     * @return array
     * @throws Exception
     */
    public static function allStati(int $codCliente): array
    {
        $c = My::con();
        if ($codCliente != 0) {
            $query = <<< ALL_STATI
                SELECT p.status, COUNT(*) f
                FROM proposicao p
                INNER JOIN proposicao_cliente pc ON p.codigo = pc.cod_proposicao
                WHERE pc.cod_cliente = $codCliente
                GROUP BY p.status
                ORDER BY f 
            ALL_STATI;
        } else {
            $query = <<< ALL_STATI
                SELECT p.status, COUNT(*) f
                FROM proposicao p
                GROUP BY p.status
                ORDER BY f 
            ALL_STATI;
        }
        $r = $c->query($query);
        $stati = [];
        while ($l = $r->fetch_assoc()) {
            $stati[] = $l;
        }
        return $stati;
    }

    /**
     * @param int $codCliente
     * @param string $search
     * @param array $temas
     * @param string $uf
     * @param string $municipio
     * @return array
     * @throws Exception
     */
    public static function find(
        int $codCliente,
        string $search,
        string $status,
        array $temas,
        string $uf,
        string $municipio,
        bool $tudo,
        int $horas
    ): array {
        $c = My::con();
        if (!$search && !$status && !$temas && !$uf && !$municipio && !$tudo) {
            $query = <<< FIND_RECENTES
                SELECT p.codigo, p.tipo, p.numero, p.ano, p.uf, p.municipio, B.temas, p.ementa, p.alteracao,
                       p.notificacao, A.ultima_tramitacao, p.status,
                       p.criacao > SUBDATE(NOW(), INTERVAL $horas HOUR) novidade,
                       c.impacto, c.descricao_impacto, c.stakeholders, c.cenario, c.observacoes, c.atuacao,
                       c.nota_tecnica, c.arquivo, p.explicacao, p.regime, p.forma_tramitacao
                FROM proposicao p
                LEFT JOIN proposicao_cliente pc ON p.codigo = pc.cod_proposicao
                LEFT JOIN (
                    SELECT p.codigo, p.alteracao, MAX(t.data_tramitacao) ultima_tramitacao
                    FROM proposicao p
                    LEFT JOIN tramitacao t ON p.codigo = t.cod_proposicao
                    INNER JOIN proposicao_cliente pc ON p.codigo = pc.cod_proposicao
                    GROUP BY p.codigo, p.alteracao
                ) A ON p.codigo = A.codigo
                LEFT JOIN (
                    SELECT p.codigo, GROUP_CONCAT(t.tema SEPARATOR '|') temas
                    FROM proposicao p
                    INNER JOIN proposicao_cliente pc ON p.codigo = pc.cod_proposicao
                    LEFT JOIN proposicao_tema pt ON p.codigo = pt.cod_proposicao
                    LEFT JOIN tema t ON pt.cod_tema = t.codigo                     
                    WHERE t.cod_cliente = $codCliente AND pc.cod_cliente = $codCliente
                    GROUP BY p.codigo
                ) B ON p.codigo = B.codigo
                LEFT JOIN proposicao_customizacao c on p.codigo = c.cod_proposicao AND c.cod_cliente = $codCliente
                WHERE pc.cod_cliente = $codCliente AND
                      p.notificacao > SUBDATE(NOW(), INTERVAL $horas HOUR)
                ORDER BY p.notificacao DESC
            FIND_RECENTES;
            $r = $c->query($query);
            $proposicoes = [];
            while ($l = $r->fetch_assoc()) {
                if ($l['temas'] === null) {
                    $l['temas'] = [];
                } else {
                    $l['temas'] = explode('|', $l['temas']);
                }
                $p = new Proposicao($l['codigo']);
                $l['tramitacoes'] = $p->tramitacoes();
                $l['autores'] = $p->autores();
                $l['despacho'] = $p->despacho();
                $l['comissoes_futuras'] = $p->comissoesFuturas();
                if ($l['arquivo']) {
                    $l['arquivo'] = domFilesApp() . ProposicaoCustomizacao::DIR . '/' . $l['arquivo'];
                }
                $l['apensadas'] = $p->apensadas();
                $proposicoes[] = $l;
            }
            return $proposicoes;
        }
        if (!$search && !$status && !$temas && !$uf && !$municipio) {
            $query = <<< FIND_TUDO
                SELECT p.codigo, p.tipo, p.numero, p.ano, p.uf, p.municipio, B.temas, p.ementa, p.alteracao,
                       p.notificacao, A.ultima_tramitacao, p.status,
                       p.criacao > SUBDATE(NOW(), INTERVAL $horas HOUR) novidade,
                       c.impacto, c.descricao_impacto, c.stakeholders, c.cenario, c.observacoes, c.atuacao,
                       c.nota_tecnica, c.arquivo, p.explicacao, p.regime, p.forma_tramitacao
                FROM proposicao p
                INNER JOIN proposicao_cliente pc ON p.codigo = pc.cod_proposicao
                LEFT JOIN (
                    SELECT p.codigo, p.alteracao, MAX(t.data_tramitacao) ultima_tramitacao
                    FROM proposicao p
                    LEFT JOIN tramitacao t ON p.codigo = t.cod_proposicao
                    INNER JOIN proposicao_cliente pc ON p.codigo = pc.cod_proposicao
                    GROUP BY p.codigo, p.alteracao
                ) A ON p.codigo = A.codigo
                LEFT JOIN (
                    SELECT p.codigo, GROUP_CONCAT(t.tema SEPARATOR '|') temas
                    FROM proposicao p
                    INNER JOIN proposicao_cliente pc ON p.codigo = pc.cod_proposicao
                    LEFT JOIN proposicao_tema pt ON p.codigo = pt.cod_proposicao
                    LEFT JOIN tema t ON pt.cod_tema = t.codigo
                    WHERE t.cod_cliente = $codCliente AND pc.cod_cliente = $codCliente
                    GROUP BY p.codigo
                ) B ON p.codigo = B.codigo
                LEFT JOIN proposicao_customizacao c on p.codigo = c.cod_proposicao AND c.cod_cliente = $codCliente
                WHERE pc.cod_cliente = $codCliente
                ORDER BY p.notificacao DESC
            FIND_TUDO;
            $r = $c->query($query);
            $proposicoes = [];
            while ($l = $r->fetch_assoc()) {
                if ($l['temas'] === null) {
                    $l['temas'] = [];
                } else {
                    $l['temas'] = explode('|', $l['temas']);
                }
                $p = new Proposicao($l['codigo']);
                $l['tramitacoes'] = $p->tramitacoes();
                $l['autores'] = $p->autores();
                $l['despacho'] = $p->despacho();
                $l['comissoes_futuras'] = $p->comissoesFuturas();
                if ($l['arquivo']) {
                    $l['arquivo'] = domFilesApp() . ProposicaoCustomizacao::DIR . '/' . $l['arquivo'];
                }
                $l['apensadas'] = $p->apensadas();
                $proposicoes[] = $l;
            }
            return $proposicoes;
        }
        $match = "TRUE";
        $search = preg_replace('/(\d+)\/(\d+)/', "num_ano$1_$2", $search);
        $search = Formatos::ft($search);
        if ($search) {
            $match = "MATCH (p.indice) AGAINST (? IN BOOLEAN MODE)";
        }
        $query = <<< FIND
            SELECT p.codigo, p.tipo, p.numero, p.ano, p.uf, p.municipio, B.temas, p.ementa, p.alteracao,
                   p.notificacao, A.ultima_tramitacao, p.status,
                   p.criacao > SUBDATE(NOW(), INTERVAL $horas HOUR) novidade,
                   c.impacto, c.descricao_impacto, c.stakeholders, c.cenario, c.observacoes, c.atuacao,
                   c.nota_tecnica, c.arquivo, p.explicacao, p.regime, p.forma_tramitacao
            FROM proposicao p
            INNER JOIN proposicao_cliente pc ON p.codigo = pc.cod_proposicao
            LEFT JOIN (
                SELECT p.codigo, p.alteracao, MAX(t.data_tramitacao) ultima_tramitacao
                FROM proposicao p
                LEFT JOIN tramitacao t ON p.codigo = t.cod_proposicao
                INNER JOIN proposicao_cliente pc ON p.codigo = pc.cod_proposicao
                GROUP BY p.codigo, p.alteracao
            ) A ON p.codigo = A.codigo
            LEFT JOIN (
                SELECT p.codigo, GROUP_CONCAT(t.tema SEPARATOR '|') temas
                FROM proposicao p
                INNER JOIN proposicao_cliente pc ON p.codigo = pc.cod_proposicao
                LEFT JOIN proposicao_tema pt ON p.codigo = pt.cod_proposicao
                LEFT JOIN tema t ON pt.cod_tema = t.codigo
                WHERE t.cod_cliente = $codCliente AND pc.cod_cliente = $codCliente
                GROUP BY p.codigo
            ) B ON p.codigo = B.codigo
            LEFT JOIN proposicao_customizacao c on p.codigo = c.cod_proposicao AND c.cod_cliente = $codCliente
            WHERE pc.cod_cliente = $codCliente AND $match                            
            ORDER BY A.alteracao DESC
        FIND;
        $com = $c->prepare($query);
        if ($search) {
            $com->bind_param('s', $search);
        }
        $com->execute();
        $r = $com->get_result();
        $proposicoes = [];
        while ($l = $r->fetch_assoc()) {
            if ($l['temas'] === null) {
                $l['temas'] = [];
            } else {
                $l['temas'] = explode('|', $l['temas']);
            }
            $p = new Proposicao($l['codigo']);
            $l['tramitacoes'] = $p->tramitacoes();
            $l['autores'] = $p->autores();
            $l['despacho'] = $p->despacho();
            $l['comissoes_futuras'] = $p->comissoesFuturas();
            if ($l['arquivo']) {
                $l['arquivo'] = domFilesApp() . ProposicaoCustomizacao::DIR . '/' . $l['arquivo'];
            }
            $l['apensadas'] = $p->apensadas();
            $proposicoes[] = $l;
        }
        if ($temas) {
            $proposicoes = array_values(array_filter($proposicoes, function ($p) use ($temas) {
                if (!$p['temas']) {
                    return false;
                }
                foreach ($temas as $t) {
                    if (in_array($t, $p['temas'])) {
                        return true;
                    }
                }
                return false;
            }));
        }
        if ($uf) {
            $proposicoes = array_values(array_filter($proposicoes, function ($p) use ($uf) {
                return $uf == $p['uf'];
            }));
        }
        if ($municipio) {
            if ($municipio == 'Estadual' || $municipio == 'Federal') {
                $proposicoes = array_values(array_filter($proposicoes, function ($p) {
                    return $p['municipio'] === null;
                }));
            } else {
                $proposicoes = array_values(array_filter($proposicoes, function ($p) use ($municipio) {
                    return $municipio == $p['municipio'];
                }));
            }
        }
        if ($status) {
            $proposicoes = array_values(array_filter($proposicoes, function ($p) use ($status) {
                return $status == $p['status'];
            }));
        }
        return $proposicoes;
    }

    /**
     * @param int $codConta
     * @return array
     * @throws Exception
     */
    public static function keys(int $codConta): array
    {
        $c = My::con();
        $r = $c->query("SELECT codigo, uf, municipio, tipo, numero, ano FROM proposicao WHERE cod_conta = $codConta");
        $keys = [];
        while ($l = $r->fetch_assoc()) {
            $key = "{$l['uf']}-{$l['municipio']}-{$l['tipo']}-{$l['numero']}-{$l['ano']}";
            $keys[$key] = $l['codigo'];
        }
        return $keys;
    }

    /**
     * @param int $codConta
     * @param array $projetos
     * @return array
     * @throws Exception
     */
    private static function projetosArranja(int $codConta, array $projetos): array
    {
        $keys = self::keys($codConta);
        $ret = [
            'atualizacoes' => [],
            'novos' => [],
        ];
        foreach ($projetos as &$p) {
            $key = "{$p['uf']}-{$p['municipio']}-{$p['tipo']}-{$p['numero']}-{$p['ano']}";
            $keyAlt = "UN-{$p['municipio']}-{$p['tipo']}-{$p['numero']}-{$p['ano']}";
            if (isset($keys[$key])) {
                $p['cod_proposicao'] = $keys[$key];
            } elseif (isset($keys[$keyAlt])) {
                $p['cod_proposicao'] = $keys[$keyAlt];
            } else {
                $p['cod_proposicao'] = null;
                $ret['novos'][] = $p;
            }
            if (isset($keys[$key]) || isset($keys[$keyAlt])) {
                $ultimaTramitacao = new DateTime('1900-01-01');
                $tramitacoes = Tramitacao::lista($p['cod_proposicao']);
                if (count($tramitacoes) > 0) {
                    $ultimaTramitacao = max(
                        new DateTime(substr($tramitacoes[0]['data_tramitacao'], 0, 10)),
                        new DateTime(substr($tramitacoes[0]['data_movimento'], 0, 10))
                    );
                }
                $p['movimento'] = array_values(array_filter($p['movimento'], function ($m) use ($ultimaTramitacao) {
                    $data = max(
                        new DateTime(substr($m['data_tramitacao'], 0, 10)),
                        new DateTime(substr($m['data_movimento'], 0, 10))
                    );
                    return $data > $ultimaTramitacao;
                }));
                if (count($p['movimento']) > 0) {
                    $ret['atualizacoes'][] = $p;
                }
            }
        }
        unset($p);
        return $ret;
    }

    /**
     * Retorna projetos coletados da API AgenteFederal com data criação ou última tramitação igual ou mais recente
     * que a data informada.
     * Sempre retorna um projeto que não existe no banco de dados.
     * Caso o projeto já exista no banco de dados, retorna apenas caso haja tramitação coletada mais recente que a
     * mais recente encontrada no banco. Neste caso, retorna o projeto, mas somente os movimentos mais recentes
     * que os encontrados no banco.
     *
     * @param int $codConta
     * @param string $data
     * @return array
     * @throws Exception
     */
    public static function novidades(int $codConta, string $data, bool $descartados): array
    {
        $client = new AgenteFederalClient();
        $projetos = $client->novidades($data, $descartados);
        return self::projetosArranja($codConta, $projetos);
    }

    /**
     * @param int $codConta
     * @param string $search
     * @param string $data
     * @param bool $descartados
     * @return array|array[]
     * @throws Exception
     */
    public static function search(int $codConta, string $search, string $data, bool $descartados): array
    {
        $client = new AgenteFederalClient();
        $projetos = $client->projetosSearch($search, $data, $descartados);
        if ($projetos === null) {
            throw new Exception('proposição search: muitos registros');
        }
        return self::projetosArranja($codConta, $projetos);
    }

    /**
     * @param int $codCliente
     * @param int $codProposicao
     * @return array
     * @throws Exception
     */
    public static function atualizacoesProjetosLei(?int $codCliente, ?int $codProposicao): array
    {
        $c = My::con();
        $perfil = Usuario::PERFIL_CLIENTE;
        $r = $c->query("SELECT codigo, usuario, email FROM usuario WHERE perfil = '$perfil' AND status = 2");
        $usuarios = [];
        while ($l = $r->fetch_assoc()) {
            if ($codCliente != null && $l['codigo'] != $codCliente) {
                continue;
            }
            $proposicoesPorUf = [];
            $proposicoes = self::find($l['codigo'], '', '', [], '', '', false, 24);
            foreach ($proposicoes as $p) {
                if ($codProposicao != null && $p['codigo'] != $codProposicao) {
                    continue;
                }
                $p['identificacao'] = "{$p['tipo']} {$p['numero']}/{$p['ano']} {$p['uf']} - {$p['municipio']}";
                if (!$p['municipio']) {
                    $p['identificacao'] = "{$p['tipo']} {$p['numero']}/{$p['ano']} {$p['uf']}";
                }
                $p['endpoint'] = SITE . '/app/minhas-proposicoes/proposicao.php?codigo=' . $p['codigo'];
                $proposicoesPorUf[$p['uf']][] = $p;
            }
            $usuario = [
                'codigo' => $l['codigo'],
                'usuario' => $l['usuario'],
                'email' => $l['email'],
                'proposicoes' => $proposicoesPorUf,
            ];
            if (!$proposicoes) {
                continue;
            }
            $usuarios[] = $usuario;
        }
        return $usuarios;
    }

    /**
     * @throws Exception
     */
    public static function atualizaInteressantes()
    {
        $c = My::con();
        $query = <<< ATUALIZA_INTERESSANTES
            SELECT uf, municipio, tipo, numero, ano
            FROM proposicao
            WHERE   uf = 'RJ' AND municipio IS NULL OR
                    uf = 'CD' AND municipio IS NULL OR
                    uf = 'SF' AND municipio IS NULL
        ATUALIZA_INTERESSANTES;
        $r = $c->query($query);
        $idfs = [];
        while ($l = $r->fetch_assoc()) {
            $idfs[] = $l;
        }
        $client = new AgenteFederalClient();
        $client->projetosSetInteressantes($idfs);
    }

    /**
     * @param int $codCliente
     * @return int
     * @throws Exception
     */
    public static function countCliente(int $codCliente): int
    {
        $c = My::con();
        $query = <<< COUNT_CLIENTE
            SELECT COUNT(*) n
            FROM proposicao_cliente
            WHERE cod_cliente = $codCliente
        COUNT_CLIENTE;
        $r = $c->query($query);
        $l = $r->fetch_assoc();
        return $l['n'];
    }

    /**
     * @param int $codConta
     * @return array
     * @throws Exception
     */
    public static function countClientes(int $codConta): array
    {
        $c = My::con();
        $query = <<< COUNT_CLIENTES
            SELECT u.codigo, u.nome, COUNT(*) n
            FROM proposicao_cliente pc
            INNER JOIN usuario u ON pc.cod_cliente = u.codigo
            WHERE u.cod_conta = $codConta
            GROUP BY u.codigo, u.nome
            HAVING n > 0
            ORDER BY u.nome
        COUNT_CLIENTES;
        $r = $c->query($query);
        $clientes = [];
        while ($l = $r->fetch_assoc()) {
            $clientes[] = $l;
        }
        return $clientes;
    }

    /**
     * @param int $codClienteDestino
     * @param int $codClienteOrigem
     * @return void
     * @throws Exception
     */
    public static function importaCliente(int $codClienteDestino, int $codClienteOrigem): void
    {
        $c = My::con();
        $r = $c->query("SELECT cod_proposicao FROM proposicao_cliente WHERE cod_cliente = $codClienteOrigem");
        $codProposicoes = [];
        while ($l = $r->fetch_assoc()) {
            $codProposicoes[] = $l['cod_proposicao'];
        }
        $query = <<< COPIA
            INSERT INTO proposicao_cliente
            (cod_proposicao, cod_cliente, tempo_real, criacao)
            VALUES
            (?, ?, 0, now())
        COPIA;
        $com = $c->prepare($query);
        foreach ($codProposicoes as $codProposicao) {
            $com->bind_param('ii', $codProposicao, $codClienteDestino);
            $com->execute();
        }
    }

    /**
     * @param int $codCliente código do cliente. Único campo obrigatório.
     * @param int|null $impacto se nulo, é ignorado. Entre -3 e 3 filtra proposições com esse número no impacto.
     * Se menor que -3 ou maior que 3, filtra proposições com impacto nulo (não informado).
     * @param string|null $search
     * @param string|null $status
     * @param array|null $temas
     * @param string|null $uf
     * @param string|null $municipio
     * @return array
     * @throws Exception
     */

    /**
     * @param int $codCliente código do cliente. Único campo obrigatório.
     * @param bool $excel
     * @param int|null $impacto se nulo, é ignorado. Entre -3 e 3 filtra proposições com esse número no impacto.
     * Se menor que -3 ou maior que 3, filtra proposições com impacto nulo (não informado).
     * @param string|null $search
     * @param string|null $status
     * @param array|null $temas
     * @param string|null $uf
     * @param string|null $municipio
     * @return array
     * @throws Exception
     */
    public static function load(
        int $codCliente,
        bool $excel,
        ?int $impacto,
        ?string $search,
        ?string $status,
        ?array $temas,
        ?string $uf,
        ?string $municipio
    ): array {
        $c = My::con();
        $arrWhere = [
            "pc.cod_cliente = ?"
        ];
        $params = [
            $codCliente,
            $codCliente,
            $codCliente,
            $codCliente,
        ];
        $joinTemas = "";
        if ($impacto !== null && ($impacto < -3 || $impacto > 3)) {
            $arrWhere[] = "c.impacto IS NULL";
        } elseif ($impacto !== null) {
            $arrWhere[] = "c.impacto = ?";
            $params[] = $impacto;
        }
        if ($search !== null) {
            $search = Formatos::ft($search);
            $arrWhere[] = "MATCH(p.indice) AGAINST(? IN BOOLEAN MODE)";
            $params[] = $search;
        }
        if ($status !== null) {
            $arrWhere[] = "p.status = ?";
            $params[] = $status;
        }
        if ($temas != null && !in_array(0, $temas)) {
            $joinTemas = "INNER JOIN proposicao_tema pt ON p.codigo = pt.cod_proposicao";
            $arrWhere[] = "pt.cod_tema IN (" . Formatos::questions(count($temas)) . ")";
            $params = array_merge($params, $temas);
        }
        if ($uf != null) {
            $arrWhere[] = "p.uf = ?";
            $params[] = $uf;
        }
        if ($municipio == 'Federal' || $municipio == 'Estadual') {
            $arrWhere[] = "p.municipio IS NULL";
        } elseif ($municipio != null) {
            $arrWhere[] = "p.municipio = ?";
            $params[] = $municipio;
        }
        $where = implode(" AND ", $arrWhere);
        $query = <<< LOAD
            SELECT	p.codigo, p.tipo, p.numero, p.ano, p.uf, p.municipio, B.temas, p.ementa, p.alteracao,
                    p.notificacao, A.ultima_tramitacao, p.status,
                    p.criacao > SUBDATE(NOW(), INTERVAL 48 HOUR) novidade,
                    c.impacto, c.descricao_impacto, c.stakeholders, c.cenario, c.observacoes, c.atuacao,
                    c.nota_tecnica, c.arquivo, p.explicacao, p.regime, p.forma_tramitacao
            FROM proposicao p
            INNER JOIN proposicao_cliente pc ON p.codigo = pc.cod_proposicao            
            LEFT JOIN (
                SELECT p.codigo, p.alteracao, MAX(t.data_tramitacao) ultima_tramitacao
                FROM proposicao p
                LEFT JOIN tramitacao t ON p.codigo = t.cod_proposicao
                INNER JOIN proposicao_cliente pc ON p.codigo = pc.cod_proposicao
                GROUP BY p.codigo, p.alteracao	
            ) A ON p.codigo = A.codigo
            LEFT JOIN (
                SELECT p.codigo, GROUP_CONCAT(t.tema SEPARATOR '|') temas
                FROM proposicao p
                INNER JOIN proposicao_cliente pc ON p.codigo = pc.cod_proposicao
                LEFT JOIN proposicao_tema pt ON p.codigo = pt.cod_proposicao
                LEFT JOIN tema t ON pt.cod_tema = t.codigo
                WHERE  t.cod_cliente = ? AND pc.cod_cliente = ?
                GROUP BY p.codigo
            ) B ON p.codigo = B.codigo
            LEFT JOIN proposicao_customizacao c ON p.codigo = c.cod_proposicao AND c.cod_cliente = ?
            $joinTemas
            WHERE $where
            ORDER BY p.notificacao DESC
        LOAD;
        $com = $c->prepare($query);
        $com->execute($params);
        $r = $com->get_result();
        $proposicoes = [];
        if ($excel) {
            while ($l = $r->fetch_assoc()) {
                if ($l['temas'] === null) {
                    $l['temas'] = [];
                } else {
                    $l['temas'] = explode('|', $l['temas']);
                }
                $p = new Proposicao($l['codigo']);
                $l['tramitacoes'] = $p->tramitacoes();
                $l['autores'] = $p->autores();
                $l['despacho'] = $p->despacho();
                $l['comissoes_futuras'] = $p->comissoesFuturas();
                if ($l['arquivo']) {
                    $l['arquivo'] = domFilesApp() . ProposicaoCustomizacao::DIR . '/' . $l['arquivo'];
                }
                $l['apensadas'] = $p->apensadas();
                $proposicoes[] = $l;
            }
        } else {
            while ($l = $r->fetch_assoc()) {
                $l['status_h'] = Proposicao::STATI[$l['status']];
                $proposicoes[] = $l;
            }
        }
        if (in_array(0, $temas)) {
            $aux = [];
            foreach ($proposicoes as $p) {
                if ($p['temas']) {
                    continue;
                }
                $aux[] = $p;
            }
            $proposicoes = $aux;
        }
        return $proposicoes;
    }

    /**
     * @return array
     * @throws Exception
     */
    public static function tudo(): array
    {
        $c = My::con();
        $query = <<< TUDO
            select uf, municipio, tipo, numero, ano, `status`, ementa
            from proposicao
            order by uf, municipio, tipo, numero, ano, `status`
        TUDO;
        $proposicoes = [];
        $r = $c->query($query);
        while ($l = $r->fetch_assoc()) {
            $l['ementa'] = strip_tags($l['ementa'] ?: '');
            $proposicoes[] = $l;
        }
        return $proposicoes;
    }
}
