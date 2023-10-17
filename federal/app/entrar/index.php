<?php
include '../../def.php';
if (Aut::logado()) {
    header('Location: ../index.php');
}
include "index.html.php";
