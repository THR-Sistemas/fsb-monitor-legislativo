<?php
namespace api;

class Api
{
    public static function loga()
    {
        $headers = apache_request_headers();
        if (!isset($headers['Usuario']) || !isset($headers['Senha'])) {
            return;
        }
        if (\Aut::logado() && $headers['Usuario'] == \Aut::usuario()->getUsuario()) {
            return;
        }
        \Aut::login($headers['Usuario'], $headers['Senha']);
    }
}