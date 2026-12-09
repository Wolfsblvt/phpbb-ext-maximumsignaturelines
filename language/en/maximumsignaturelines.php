<?php

if (!defined('IN_PHPBB'))
{
    exit;
}

$lang = array_merge($lang, [
    'MAXIMUMSIGNATURELINES_HINT' => [
        1 => 'It is also limited to %d line.',
        2 => 'It is also limited to %d lines.',
    ],
    'MAXIMUMSIGNATURELINES_TOO_MANY' => 'Your signature has %1$d lines; the maximum is %2$d.',
]);
