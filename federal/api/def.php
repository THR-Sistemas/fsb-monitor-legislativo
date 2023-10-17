<?php
include __DIR__ . '/../def.php';
include RAIZ . 'api/funcoes.php';
spl_autoload_register('autoloadApi');
try {
    \api\Api::loga();
} catch (\Throwable$e) {
    printJson(['erro' => true, 'mensagem' => $e->getMessage()]);
    exit;
}

