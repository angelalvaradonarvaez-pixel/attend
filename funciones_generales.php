<?php

function isStrictAlphanumeric(string $text): bool
{
    return preg_match('/^[A-Za-z0-9-]+$/', $text) === 1;

}


function valida_campo(string $text, string $tipo, string $nombre_campo, string $pronombre): string
{
    $message_error = '';
    switch ($tipo) {
        case 'alfanumerico':
            if (empty($text)) {
                $message_error = '<br> Especifique ' . strtolower($pronombre) . ' ' . $nombre_campo . '.';
            } else {
                if (!isStrictAlphanumeric($text)) {
                    $message_error = '<br> ' . $pronombre . ' ' . strtolower($nombre_campo) . ' debe ser alfanumérico,(a-z, A-Z) and digits (0-9)';
                }
            }
            break;
        case 'texto':
            if (empty($text)) {
                $message_error = '<br> Especifique ' . strtolower($pronombre) . ' ' . $nombre_campo . '.';
            }
            break;
        case 'password':
            if (empty($text)) {
                $message_error = '<br> Especifique ' . strtolower($pronombre) . ' ' . $nombre_campo . '.';
            } else {
                if (str_contains($text, ' ')) {
                    $message_error = '<br> El campo ' . strtolower($nombre_campo) . ' no debe contener espacios.';
                }
            }
            break;
        case 'seleccionado':
            if (empty($text)) {
                $message_error = '<br> '.'Especifique ' .  strtolower($pronombre) . ' ' . strtolower($nombre_campo) . '.';
            }
            break;
        case 'email':
            if (empty($text)) {
                $message_error = '<br> '.'Especifique ' .  strtolower($pronombre) . ' ' . strtolower($nombre_campo) . '.';
            } else {
                if (!filter_var($text, FILTER_VALIDATE_EMAIL)) {
                    $message_error = '<br> ' . $pronombre . ' ' . strtolower($nombre_campo) . ' tiene formato inválido.';
                }
            }
            break;



            }
    return ($message_error);
}

?>