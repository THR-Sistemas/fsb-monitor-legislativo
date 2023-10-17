<?php
namespace templates;

use Throwable;
use Sistema;
use function error_log;
use function ob_get_clean;
use function ob_start;
use const RAIZ;

class GaidoDev
{
    public string $css;
    public string $js;
    public ?string $head = null;
    public string $main;
    public ?string $footer = null;
    public ?string $titulo = null;
    public ?string $pixel = null;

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

    public function iniHead()
    {
        ob_start();
    }

    public function fimHead()
    {
        $this->head = ob_get_clean();
    }

    public function iniMain()
    {
        ob_start();
    }

    public function fimMain()
    {
        $this->main = ob_get_clean();
    }

    public function iniFooter()
    {
        ob_start();
    }

    public function fimFooter()
    {
        $this->footer = ob_get_clean();
    }

    public function renderiza()
    {
        ob_clean();
        include RAIZ . 'core/templates/gaidodev/gaidodev.html.php';
    }

    /**
     * @return string|null
     */
    public function getTitulo(): ?string
    {
        if (!$this->titulo) {
            return Sistema::$nome;
        }
        return $this->titulo;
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
        include RAIZ . 'core/templates/gaidodev/erro.html.php';
    }
}
