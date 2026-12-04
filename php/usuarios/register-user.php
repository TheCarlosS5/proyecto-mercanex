<?php

/**
 * Validación base para el registro de usuarios en Mercanex.
 *
 * Define las reglas iniciales de entrada para crear cuentas antes de persistir
 * información en la base de datos.
 */

declare(strict_types=1);

const MIN_NAME_LENGTH = 3;
const MIN_PASSWORD_LENGTH = 8;

/**
 * Valida los datos iniciales de registro de un usuario.
 *
 * @param array<string, mixed> $userInput Datos enviados desde el formulario de registro.
 * @return array{valid: bool, errors: array<string, string>, normalized: array<string, string>}
 */
function validateRegistrationInput(array $userInput): array {
    $errors = [];
    $fullName = trim((string) ($userInput['fullName'] ?? ''));
    $email = strtolower(trim((string) ($userInput['email'] ?? '')));
    $password = (string) ($userInput['password'] ?? '');

    if ($fullName === '' || strlen($fullName) < MIN_NAME_LENGTH) {
        $errors['fullName'] = 'El nombre debe tener al menos 3 caracteres.';
    }

    if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Ingresa un correo electrónico válido.';
    }

    // Exige longitud mínima para reducir el riesgo de cuentas vulnerables por contraseñas débiles.
    if (strlen($password) < MIN_PASSWORD_LENGTH) {
        $errors['password'] = 'La contraseña debe tener al menos 8 caracteres.';
    }

    return [
        'valid' => $errors === [],
        'errors' => $errors,
        'normalized' => [
            'fullName' => $fullName,
            'email' => $email,
        ],
    ];
}
