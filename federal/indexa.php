<?php
use bd\My;
use modelo\Proposicao;

include 'def.php';
$c = My::con();
$r = $c->query("SELECT codigo FROM proposicao WHERE uf = 'PE'");
while ($l = $r->fetch_assoc()) {
    echo $l['codigo'] . '<br>';
    $p = new Proposicao($l['codigo']);
    $p->indexa();
}

