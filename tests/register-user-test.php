<?php

/**
 * Pruebas unitarias básicas para la validación de registro de usuarios.
 */

declare(strict_types=1);

require_once __DIR__ . '/../php/usuarios/register-user.php';

/**
 * Ejecuta una aserción simple y falla con salida distinta de cero si no se cumple.
 *
 * @param bool $condition Condición esperada como verdadera.
 * @param string $message Descripción del caso evaluado.
 * @return void
 */
function assertTrue(bool $condition, string $message): void {
    if (!$condition) {
        fwrite(STDERR, 'FALLO: ' . $message . PHP_EOL);
        exit(1);
    }
}

$validResult = validateRegistrationInput([
    'fullName' => '  Camilo Tamayo  ',
    'email' => '  Camilo@Mercanex.com ',
    'password' => 'ClaveSegura123',
]);
assertTrue($validResult['valid'] === true, 'Debe aceptar un registro con datos válidos');
assertTrue($validResult['errors'] === [], 'No debe reportar errores con datos válidos');
assertTrue($validResult['normalized']['email'] === 'camilo@mercanex.com', 'Debe normalizar el correo');

$invalidResult = validateRegistrationInput([
    'fullName' => 'Ca',
    'email' => 'correo-invalido',
    'password' => '1234',
]);
assertTrue($invalidResult['valid'] === false, 'Debe rechazar un registro con datos inválidos');
assertTrue(isset($invalidResult['errors']['fullName']), 'Debe validar longitud mínima de nombre');
assertTrue(isset($invalidResult['errors']['email']), 'Debe validar formato de correo');
assertTrue(isset($invalidResult['errors']['password']), 'Debe validar longitud mínima de contraseña');

$emptyResult = validateRegistrationInput([]);
assertTrue($emptyResult['valid'] === false, 'Debe rechazar una entrada vacía');
assertTrue(count($emptyResult['errors']) === 3, 'Debe reportar los tres campos obligatorios');

echo 'Todas las pruebas de registro pasaron correctamente.' . PHP_EOL;
