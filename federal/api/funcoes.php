<?php
function autoloadApi($classe)
{
    $file = RAIZ . str_replace('\\', '/', $classe) . '.php';
    if (file_exists($file)) {
        include $file;
    }
}