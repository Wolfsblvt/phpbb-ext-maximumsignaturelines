<?php

if (!defined('IN_PHPBB'))
{
    exit;
}

$lang = array_merge($lang, [
    'MAXIMUMSIGNATURELINES_HINT' => [
        1 => 'Außerdem ist sie auf %d Zeile begrenzt.',
        2 => 'Außerdem ist sie auf %d Zeilen begrenzt.',
    ],
    'MAXIMUMSIGNATURELINES_TOO_MANY' => 'Deine Signatur hat %1$d Zeilen; erlaubt sind höchstens %2$d.',
]);
