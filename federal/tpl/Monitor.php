<?php
namespace tpl;

use Sistema;
use Throwable;
use function error_log;
use function implode;
use function ob_get_clean;
use function ob_start;
use const RAIZ;
use const SERVIDOR;

class Monitor
{
    public string $css;
    public string $js;
    public string $main;
    public ?string $titulo = null;
    public ?string $pixel = null;
    public bool $mainFull = false;
    public bool $grafismoLateral = false;

    public function iniCss()
    {
        ob_start();
    }

    public function fimCss()
    {
        $this->css = ob_get_clean();
    }

    public function iniJs()
    {
        ob_start();
    }

    public function fimJs()
    {
        $this->js = ob_get_clean();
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
        $classesMain = [];
        $classesBody = [];
        if (!$this->mainFull) {
            $classesMain[] = 'largura-maxima';
        }
        if ($this->grafismoLateral) {
            $classesBody[] = 'grafismo-lateral';
        }
        $strClassesMain = implode(' ', $classesMain);
        $strClassesBody = implode(' ', $classesBody);
        include RAIZ . 'tpl/monitor/monitor.html.php';
    }

    /**
     * @return string|null
     */
    public function getTitulo(): ?string
    {
        if (!$this->titulo) {
            return Sistema::$nome;
        }
        return $this->titulo . ' -  ' . Sistema::$nome;
    }

    /**
     * @param string|null $titulo
     */
    public function setTitulo(?string $titulo): void
    {
        $this->titulo = $titulo;
    }

    public function pixelEnable()
    {
        $this->pixel = conf('pixel')[SERVIDOR] ?? null;
    }

    public static function erro(Throwable $e)
    {
        error_log($e);
        include RAIZ . 'tpl/monitor/erro.html.php';
    }
}
