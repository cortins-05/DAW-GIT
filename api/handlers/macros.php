<?php

/**
 * Handler para el endpoint POST /api/macros
 *
 * Recibe el peso y las calorías diarias del usuario, valida los datos
 * y devuelve la distribución de macronutrientes recomendada.
 *
 * @package API\Handlers
 */

require_once __DIR__ . '/../utils/response.php';
require_once __DIR__ . '/../utils/validator.php';

/**
 * Calcula la distribución de macronutrientes en gramos.
 *
 * Criterios de distribución:
 * - Proteínas: 2 g por kg de peso corporal.
 * - Grasas:    25 % de las calorías totales, dividido entre 9 kcal/g.
 * - Carbohidratos: calorías restantes (tras proteínas y grasas) divididas entre 4 kcal/g.
 *
 * @param float $peso     Peso del usuario en kilogramos.
 * @param float $calorias Calorías diarias totales en kcal.
 * @return array{proteinas: float, grasas: float, carbohidratos: float}
 */
function calcularMacros(float $peso, float $calorias): array
{
    $proteinas = $peso * 2;
    $grasas    = ($calorias * 0.25) / 9;

    $caloriasProteinas = $proteinas * 4;
    $caloriasGrasas    = $grasas * 9;
    $caloriasRestantes = $calorias - $caloriasProteinas - $caloriasGrasas;
    $carbohidratos     = $caloriasRestantes / 4;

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
$missing = requireFields($data, ['peso', 'calorias']);
if ($missing !== null) {
    errorResponse($missing['error'], 422);
}

// --- Validación de valores numéricos positivos ---
foreach (['peso', 'calorias'] as $campo) {
    if (!isPositiveNumber($data[$campo])) {
        errorResponse("El campo '{$campo}' debe ser un número mayor que 0.", 422);
    }
}

// --- Cálculo y respuesta ---
$macros = calcularMacros((float) $data['peso'], (float) $data['calorias']);

jsonResponse($macros);
