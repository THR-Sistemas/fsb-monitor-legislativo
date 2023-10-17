<?php
use templates\GaidoDev;
use modelo\Unidade;

include '../../def.php';
try {
    $unidade = new Unidade($_GET['cod-unidade']);
    Aut::filtraConta($unidade->getCodConta());
    $nome = $unidade->getNome();
    $usuarios = Unidade::funcionarios(Aut::$codConta, $_GET['cod-unidade']);
    $usuarios = array_map(function ($u) {
        $u['classe'] = $u['associado'] ? 'check checked' : 'check';
        return $u;
    }, $usuarios);
    include "usuarios.html.php";
} catch (Throwable $e) {
    GaidoDev::erro($e);
}