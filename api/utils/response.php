<?php

/**
 * Utilidades para generar respuestas HTTP en formato JSON.
 *
 * Centraliza la escritura de cabeceras y la serialización
 * de datos para mantener uniformidad en toda la API.
 *
 * @package API\Utils
 */

/**
 * Envía una respuesta JSON con el código de estado HTTP indicado
 * y finaliza la ejecución del script.
 *
 * @param array $data   Datos a serializar como JSON.
 * @param int   $status Código de estado HTTP (por defecto 200).
 * @return void
 */
function jsonResponse(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/**
 * Envía una respuesta de error en formato JSON y finaliza la ejecución.
 *
 * El cuerpo de la respuesta siempre tiene la forma:
 * { "error": "mensaje descriptivo" }
 *
 * @param string $message Mensaje de error legible por el cliente.
 * @param int    $status  Código de estado HTTP de error (400, 404, 422…).
 * @return void
 */
function errorResponse(string $message, int $status): void
{
    jsonResponse(['error' => $message], $status);
}
