<?php

/**
 * Módulo de routing de la API.
 *
 * Define la función `route()` que despacha cada petición
 * al handler correspondiente según la URI y el método HTTP.
 *
 * @package API
 */

require_once __DIR__ . '/utils/response.php';

/**
 * Tabla de rutas disponibles.
 *
 * Clave: "MÉTODO /ruta"
 * Valor: ruta absoluta al handler PHP que la gestiona.
 */
const ROUTES = [
    'POST /api/tmb'      => __DIR__ . '/handlers/tmb.php',
    'POST /api/calorias' => __DIR__ . '/handlers/calorias.php',
    'POST /api/macros'   => __DIR__ . '/handlers/macros.php',
    'POST /api/plan'     => __DIR__ . '/handlers/plan.php',
];

/**
 * Despacha la petición al handler apropiado o devuelve 404.
 *
 * La URI se normaliza eliminando la query string para que las
 * peticiones con parámetros GET no rompan el enrutamiento.
 *
 * @param string $uri    URI de la petición (p. ej. /api/tmb).
 * @param string $method Método HTTP en mayúsculas (p. ej. POST).
 * @return void
 */
function route(string $uri, string $method): void
{
    // Eliminar query string si la hubiera
    $cleanUri = strtok($uri, '?');

    $key = strtoupper($method) . ' ' . $cleanUri;

    if (array_key_exists($key, ROUTES)) {
        require ROUTES[$key];
        return;
    }

    errorResponse("Ruta no encontrada: {$method} {$cleanUri}", 404);
}
