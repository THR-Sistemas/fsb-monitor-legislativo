<?php
function removeCaracteresEstranhos(string $s): string
{
    $s = html_entity_decode(strip_tags($s, '<a>'));
    $search = ['</p>', '<br/>', '<br />', '</div>'];
    $replace = ['', "\n", "\n", ''];
    return str_replace($search, $replace, $s);
}