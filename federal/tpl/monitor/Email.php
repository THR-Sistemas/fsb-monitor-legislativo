<?php

namespace tpl\monitor;

use function implode;
use function ob_clean;
use function ob_get_clean;
use function ob_start;
use const RAIZ;

class Email
{
    const TEMA_TURQUESA = 'turquesa';
    const TEMA_AZUL = 'azul';
    const TEMA_VERDE = 'verde';
    public string $tema;
    public string $main;
    public string $titulo = '';
    public string $site = 'https://federal.gaido.dev/';
    public string $img = 'https://federal.gaido.dev/tpl/monitor/email/img/';
    public string $corForteTema;
    public string $corFracaTema;
    const CORES_TEMAS = [
        'turquesa' => [
            'forte' => '#12978b',
            'fraca' => '#ddefed',
        ],
        'azul' => [
            'forte' => '#346094',
            'fraca' => '#e0e7ef',
        ],
        'verde' => [
            'forte' => '#95d600',
            'fraca' => '#eaf6cd',
        ],
    ];

    /**
     * @param string $tema
     */
    public function __construct(string $tema)
    {
        $this->tema = $tema;
        $this->corForteTema = self::CORES_TEMAS[$tema]['forte'];
        $this->corFracaTema = self::CORES_TEMAS[$tema]['fraca'];
    }

    public function iniMain()
    {
        ob_start();
    }

    public function fimMain()
    {
        $this->main = ob_get_clean();
    }

    public function renderiza()
    {
        ob_clean();
        include RAIZ . 'tpl/monitor/email.html.php';
    }
}