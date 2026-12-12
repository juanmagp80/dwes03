<?php

function calcularHashJGP(string $datos): string
{
    return hash('sha256', COOKIE_SALT_JGP . $datos);
}
function enviarCookiesUltimasFechasBuscadasJGP(array $fechas): bool
{
    if (count($fechas) > MAX_ULTIMAS_FECHAS_BUSCADAS) {
        return false;
    }

    $datosSerializados = serialize($fechas);
    $hash = calcularHashJGP($datosSerializados);
    $expiracion = time() + 3600;
    $cookieFechasEnviada = setcookie(
        'fechas_ultimas_busquedas',
        $datosSerializados,
        $expiracion,
        '/'
    );
    $cookieHashEnviada = setcookie(
        'hash_fechas_ultimas_busquedas',
        $hash,
        $expiracion,
        '/'
    );

    return $cookieFechasEnviada && $cookieHashEnviada;
}

function obtenerUltimasFechasBuscadasJGP(): array|int {}
function forzarEliminacionUltimasFechasBuscadasJGP() {}
