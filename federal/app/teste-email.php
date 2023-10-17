<?php
include '../def.php';
$nome = 'luís fernando gaido';
ob_start();
include 'teste-email.html.php';
$body = ob_get_clean();
gmail(
    'gaido',
    'luisfernandogaido@gmail.com',
    'Atualizações dos Projetos de Lei',
    $body,
    false
);
//gmail('lfgaido@hotmail.com', 'Atualizações dos Projetos de Lei', $body);
echo $body;
