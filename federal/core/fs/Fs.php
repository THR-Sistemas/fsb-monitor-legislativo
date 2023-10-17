<?php
namespace fs;

class Fs
{
    public static function fileName(string $fileName): string
    {
        $search = [
            '\\',
            '/',
            ':',
            '*',
            '"',
            '<',
            '>',
            '|',
        ];
        $replace = [
            ''
        ];
        return strtolower(str_replace($search, $replace, $fileName));
    }
}