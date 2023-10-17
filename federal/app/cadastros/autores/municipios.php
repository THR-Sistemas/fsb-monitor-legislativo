<?php
use modelo\Autor;

include '../../../def.php';
try {
    Aut::filtraLogado();
    $ret = Autor::municipios(Aut::$codConta, $_GET['search']);
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);