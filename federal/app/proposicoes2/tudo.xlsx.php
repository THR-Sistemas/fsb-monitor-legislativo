<?php
use modelo\Proposicao;

include '../../def.php';
set_time_limit(0);
excelFromArray(Proposicao::tudo(), 'todos-projetos.xlsx', true);