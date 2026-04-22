<?php

/**
 * Handler para el endpoint POST /api/tmb
 *
 * Recibe los datos del usuario, valida los campos y devuelve
 * la Tasa Metabólica Basal calculada con la fórmula Mifflin-St Jeor.
 *
 * @package API\Handlers
 */

require_once __DIR__ . '/../utils/response.php';
require_once __DIR__ . '/../utils/validator.php';

/**
 * Calcula la TMB usando la fórmula Mifflin-St Jeor.
 *
 * @param float  $peso   Peso del usuario en kilogramos.
 * @param float  $altura Altura del usuario en centímetros.
 * @param int    $edad   Edad del usuario en años.
 * @param string $sexo   Sexo del usuario: 'hombre' o 'mujer'.
 * @return float TMB calculada en kcal/día.
 */
function calcularTMB(float $peso, float $altura, int $edad, string $sexo): float
{
    $base = 10 * $peso + 6.25 * $altura - 5 * $edad;

    return $sexo === 'hombre' ? $base + 5 : $base - 161;
}

// --- Parseo del cuerpo de la petición ---
$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data)) {
    errorResponse('El cuerpo de la petición no es un JSON válido.', 400);
}

// --- Validación de campos obligatorios ---
$missing = requireFields($data, ['peso', 'altura', 'edad', 'sexo']);
if ($missing !== null) {
    errorResponse($missing['error'], 422);
}

// --- Validación de valores numéricos positivos ---
foreach (['peso', 'altura', 'edad'] as $campo) {
    if (!isPositiveNumber($data[$campo])) {
        errorResponse("El campo '{$campo}' debe ser un número mayor que 0.", 422);
    }
}

// --- Validación del campo sexo ---
$sexoError = validateEnum($data['sexo'], ['hombre', 'mujer']);
if ($sexoError !== null) {
    errorResponse($sexoError['error'], 422);
}

// --- Cálculo y respuesta ---
$tmb = calcularTMB(
    (float) $data['peso'],
    (float) $data['altura'],
    (int)   $data['edad'],
    (string) $data['sexo']
);

jsonResponse(['tmb' => round($tmb, 2)]);
