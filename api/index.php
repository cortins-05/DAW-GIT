<?php

/**
 * Punto de entrada de la API REST de nutrición.
 *
 * Establece las cabeceras globales, captura la URI y el método
 * HTTP de la petición entrante y delega el despacho a routes.php.
 *
 * @package API
 */

declare(strict_types=1);

// Cabecera global: todas las respuestas son JSON
header('Content-Type: application/json; charset=utf-8');

// Cargar el router (que a su vez carga utils/response.php)
require_once __DIR__ . '/routes.php';

// Obtener URI y método de la petición
$uri    = $_SERVER['REQUEST_URI']  ?? '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Despachar la petición
route($uri, $method);
