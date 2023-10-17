<?php
namespace modelo;

class Poder
{
    const EXECUTIVO = 'executivo';
    const LEGISLATIVO = 'legislativo';
    const JUDICIARIO = 'judiciario';
    const ALL = ['executivo', 'legislativo', 'judiciario'];
    const SINONIMOS = [
        'Executivo' => self::EXECUTIVO,
        'Legislativo' => self::LEGISLATIVO,
    ];
}