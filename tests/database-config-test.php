<?php

/**
 * Pruebas unitarias básicas para la configuración de conexión a PostgreSQL.
 */

declare(strict_types=1);

require_once __DIR__ . '/../php/config/database.php';

/**
 * Valida una condición esperada y detiene la ejecución si falla.
 *
 * @param bool $condition Resultado booleano esperado.
 * @param string $message Descripción del caso de prueba.
 * @return void
 */
function assertConfigTrue(bool $condition, string $message): void {
    if (!$condition) {
        fwrite(STDERR, 'FALLO: ' . $message . PHP_EOL);
        exit(1);
    }
}

$defaultConfig = getDatabaseConfig([]);
assertConfigTrue($defaultConfig['host'] !== '', 'El host por defecto no debe estar vacío');
assertConfigTrue($defaultConfig['port'] === '5432', 'El puerto por defecto debe ser 5432');
assertConfigTrue($defaultConfig['password'] === '', 'No debe existir contraseña hardcodeada');

$customConfig = getDatabaseConfig([
    'DB_HOST' => ' db.mercanex.local ',
    'DB_PORT' => '5433',
    'DB_NAME' => 'mercanex_prod',
    'DB_USER' => 'mercanex_app',
    'DB_PASSWORD' => 'secreto_test',
]);
assertConfigTrue($customConfig['host'] === 'db.mercanex.local', 'Debe limpiar espacios en variables');
assertConfigTrue($customConfig['dbname'] === 'mercanex_prod', 'Debe respetar el nombre de BD');

$dsn = buildPostgresDsn($customConfig);
assertConfigTrue(
    $dsn === 'pgsql:host=db.mercanex.local;port=5433;dbname=mercanex_prod',
    'Debe construir correctamente el DSN de PostgreSQL'
);

echo 'Todas las pruebas de configuración de base de datos pasaron correctamente.' . PHP_EOL;
