<?php
use templates\GaidoDev;

include '../../def.php';
try {
    include 'share.html.php';
} catch (Throwable $e) {
    GaidoDev::erro($e);
}