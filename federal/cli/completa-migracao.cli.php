<?php
use bd\My;
use modelo\Proposicao;
use modelo\Tramitacao;

include 'def.cli.php';
include 'maluquices-calepino.php';
$c = My::con();

$r = $c->query("SELECT codigo FROM proposicao");
while ($l = $r->fetch_assoc()) {
    $p = new Proposicao($l['codigo']);
    if ($p->getMunicipio() === '') {
        $p->setMunicipio(null);
    }
    $p->setEmenta(removeCaracteresEstranhos($p->getEmenta()));
    $p->setIntegra(removeCaracteresEstranhos($p->getIntegra()));
    $p->salva(null, null, null, null);
    echo $l['codigo'] . "\n";
}

$r = $c->query("SELECT codigo FROM tramitacao");
$con = 1;
while ($l = $r->fetch_assoc()) {
    $t = new Tramitacao($l['codigo']);
    $t->setDescricao(removeCaracteresEstranhos($t->getDescricao()));
    $t->setIntegra(removeCaracteresEstranhos($t->getIntegra()));
    $t->salva(false);
    echo "$con\n";
    $con++;
}
