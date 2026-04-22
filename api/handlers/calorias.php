<?php

/**
 * Handler para el endpoint POST /api/calorias
 *
 * Recibe la TMB y el nivel de actividad física del usuario,
 * valida los datos y devuelve las calorías diarias totales (TDEE).
 *
 * @package API\Handlers
 */

require_once __DIR__ . '/../utils/response.php';
require_once __DIR__ . '/../utils/validator.php';

/**
 * Multiplicadores de actividad física según la escala Harris-Benedict.
 */
const MULTIPLICADORES_ACTIVIDAD = [
    'sedentario'  => 1.2,
    'ligero'      => 1.375,
    'moderado'    => 1.55,
    'activo'      => 1.725,
    'muy_activo'  => 1.9,
];

/**
 * Calcula las calorías diarias totales (TDEE) a partir de la TMB y el nivel de actividad.
 *
 * @param float  $tmb       Tasa Metabólica Basal en kcal/día.
 * @param string $actividad Nivel de actividad: sedentario, ligero, moderado, activo, muy_activo.
 * @return float Calorías diarias totales en kcal.
 */
function calcularCalorias(float $tmb, string $actividad): float
{
    return $tmb * MULTIPLICADORES_ACTIVIDAD[$actividad];
}

// --- Parseo del cuerpo de la petición ---
$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data)) {
    errorResponse('El cuerpo de la petición no es un JSON válido.', 400);
}

// --- Validación de campos obligatorios ---
$missing = requireFields($data, ['tmb', 'actividad']);
if ($missing !== null) {
    errorResponse($missing['error'], 422);
}

// --- Validación de TMB ---
if (!isPositiveNumber($data['tmb'])) {
    errorResponse("El campo 'tmb' debe ser un número mayor que 0.", 422);
}

// --- Validación del nivel de actividad ---
$actividadError = validateEnum($data['actividad'], array_keys(MULTIPLICADORES_ACTIVIDAD));
if ($actividadError !== null) {
    errorResponse($actividadError['error'], 422);
}

// --- Cálculo y respuesta ---
$calorias = calcularCalorias((float) $data['tmb'], (string) $data['actividad']);

jsonResponse(['calorias' => round($calorias, 2)]);
