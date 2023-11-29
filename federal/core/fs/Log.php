<?php

namespace fs;

use Exception;
use Sistema;
use function conf;
use function date;
use function fclose;
use function fopen;
use function fwrite;
use function json_encode;

class Log
{
    private string $fileName;

    /**
     * @var resource
     */
    private $f;

    /**
     * @param string $prefix
     * @throws Exception
     */
    public function __construct(string $prefix = '')
    {
        $dir = $_SERVER['DIR_LOG'] ?? conf('log')[SERVIDOR] ?? null;
        if (!$dir) {
            throw new Exception('dir log não configurado para ' . SERVIDOR);
        }
        $date = date('Y-m-d');
        $app = Sistema::$app;
        $this->fileName = "$dir/$app-$date.jsonl";
        if ($prefix) {
            $this->fileName = "$dir/$prefix-$app-$date.jsonl";
        }
        $this->open();
    }

    public function __destruct()
    {
        $this->close();
    }

    public function open()
    {
        $this->f = fopen($this->fileName, 'a');
    }

    public function write(array $jsonLine): void
    {
        $data = json_encode($jsonLine) . "\n";
        fwrite($this->f, $data);
    }

    public function close()
    {
        if (!$this->f) {
            return;
        }
        fclose($this->f);
        $this->f = null;
    }
}