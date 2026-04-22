<?php

/**
 * Utilidades de validación de datos de entrada.
 *
 * Proporciona funciones reutilizables para verificar la presencia
 * y corrección de los campos recibidos en las peticiones.
 *
 * @package API\Utils
 */

/**
 * Comprueba que todos los campos requeridos están presentes y no vacíos.
 *
 * @param array    $data   Array asociativo con los datos de entrada.
 * @param string[] $fields Lista de nombres de campo que deben existir.
 * @return array|null Array con clave 'error' si falta algún campo; null si todo es correcto.
 */
function requireFields(array $data, array $fields): ?array
{
    foreach ($fields as $field) {
        if (!array_key_exists($field, $data) || $data[$field] === null || $data[$field] === '') {
            return ['error' => "El campo '{$field}' es obligatorio."];
        }
    }

    return null;
}

/**
 * Verifica que un valor es numérico y estrictamente mayor que cero.
 *
 * Acepta enteros, flotantes y strings numéricos (p. ej. "70.5").
 *
 * @param mixed $value Valor a comprobar.
 * @return bool True si es un número positivo, false en caso contrario.
 */
function isPositiveNumber(mixed $value): bool
{
    return is_numeric($value) && (float) $value > 0;
}

/**
 * Verifica que un valor pertenece a un conjunto de opciones permitidas.
 *
 * La comparación es estricta (tipo y valor deben coincidir).
 *
 * @param mixed    $value   Valor a comprobar.
 * @param string[] $allowed Lista de valores válidos.
 * @return array|null Array con clave 'error' si el valor no es válido; null si es correcto.
 */
function validateEnum(mixed $value, array $allowed): ?array
{
    if (!in_array($value, $allowed, true)) {
        $options = implode(', ', $allowed);
        return ['error' => "El valor '{$value}' no es válido. Opciones permitidas: {$options}."];
    }

    return null;
}
