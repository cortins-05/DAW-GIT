<?php

/**
 * Handler para el endpoint POST /api/plan
 *
 * Endpoint completo que recibe todos los datos del usuario en una sola petición
 * y devuelve la TMB, las calorías diarias totales y la distribución de macronutrientes.
 *
 * Es equivalente a encadenar los tres endpoints (tmb → calorias → macros) de forma automática.
 *
 * @package API\Handlers
 */

require_once __DIR__ . '/../utils/response.php';
require_once __DIR__ . '/../utils/validator.php';

/**
 * Calcula la TMB usando la fórmula Mifflin-St Jeor.
 *
 * @param float  $peso   Peso en kilogramos.
 * @param float  $altura Altura en centímetros.
 * @param int    $edad   Edad en años.
 * @param string $sexo   'hombre' o 'mujer'.
 * @return float TMB en kcal/día.
 */
function planCalcTMB(float $peso, float $altura, int $edad, string $sexo): float
{
    $base = 10 * $peso + 6.25 * $altura - 5 * $edad;
    return $sexo === 'hombre' ? $base + 5 : $base - 161;
}

/**
 * Calcula las calorías diarias totales (TDEE).
 *
 * @param float  $tmb       TMB en kcal/día.
 * @param string $actividad Nivel de actividad físcia.
 * @return float TDEE en kcal/día.
 */
function planCalcCalorias(float $tmb, string $actividad): float
{
    $multiplicadores = [
        'sedentario' => 1.2,
        'ligero'     => 1.375,
        'moderado'   => 1.55,
        'activo'     => 1.725,
        'muy_activo' => 1.9,
    ];

    return $tmb * $multiplicadores[$actividad];
}

/**
 * Calcula la distribución de macronutrientes.
 *
 * @param float $peso     Peso en kilogramos.
 * @param float $calorias Calorías diarias totales en kcal.
 * @return array{proteinas: float, grasas: float, carbohidratos: float}
 */
function planCalcMacros(float $peso, float $calorias): array
{
    $proteinas     = $peso * 2;
    $grasas        = ($calorias * 0.25) / 9;
    $calRestantes  = $calorias - ($proteinas * 4) - ($grasas * 9);
    $carbohidratos = $calRestantes / 4;

    return [
        'proteinas'     => round($proteinas, 2),
        'grasas'        => round($grasas, 2),
        'carbohidratos' => round(max($carbohidratos, 0), 2),
    ];
}

// --- Parseo del cuerpo de la petición ---
$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data)) {
    errorResponse('El cuerpo de la petición no es un JSON válido.', 400);
}

// --- Validación de campos obligatorios ---
$missing = requireFields($data, ['peso', 'altura', 'edad', 'sexo', 'actividad']);
if ($missing !== null) {
    errorResponse($missing['error'], 422);
}

// --- Validación de valores numéricos positivos ---
foreach (['peso', 'altura', 'edad'] as $campo) {
    if (!isPositiveNumber($data[$campo])) {
        errorResponse("El campo '{$campo}' debe ser un número mayor que 0.", 422);
    }
}

// --- Validación de sexo ---
$sexoError = validateEnum($data['sexo'], ['hombre', 'mujer']);
if ($sexoError !== null) {
    errorResponse($sexoError['error'], 422);
}

// --- Validación de actividad ---
$actividadError = validateEnum($data['actividad'], ['sedentario', 'ligero', 'moderado', 'activo', 'muy_activo']);
if ($actividadError !== null) {
    errorResponse($actividadError['error'], 422);
}

// --- Cálculo encadenado ---
$tmb      = planCalcTMB((float) $data['peso'], (float) $data['altura'], (int) $data['edad'], (string) $data['sexo']);
$calorias = planCalcCalorias($tmb, (string) $data['actividad']);
$macros   = planCalcMacros((float) $data['peso'], $calorias);

// --- Respuesta completa ---
jsonResponse([
    'tmb'      => round($tmb, 2),
    'calorias' => round($calorias, 2),
    'macros'   => $macros,
]);
