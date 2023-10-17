<?php
use bd\My;
use modelo\Proposicao;

include 'def.cli.php';
$c = My::con();
$r = $c->query("SELECT codigo FROM proposicao");
while ($l = $r->fetch_assoc()) {
    $p = new Proposicao($l['codigo']);
    $p->indexa();
    echo $l['codigo'] . "\n";
}
