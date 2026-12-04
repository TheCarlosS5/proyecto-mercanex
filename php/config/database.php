<?php

/**
 * Configuración base y conexión PDO hacia PostgreSQL para Mercanex.
 *
 * Lee los parámetros desde variables de entorno para evitar credenciales
 * expuestas dentro del repositorio.
 */

declare(strict_types=1);

const DEFAULT_DB_HOST = '127.0.0.1';
const DEFAULT_DB_PORT = '5432';
const DEFAULT_DB_NAME = 'mercanex';
const DEFAULT_DB_USER = 'postgres';

/**
 * Obtiene la configuración de conexión a la base de datos desde el entorno.
 *
 * @param array<string, string> $envOverrides Valores opcionales para pruebas.
 * @return array{host: string, port: string, dbname: string, user: string, password: string}
 */
function getDatabaseConfig(array $envOverrides = []): array {
    $readEnv = static function (string $key, string $default) use ($envOverrides): string {
        if (array_key_exists($key, $envOverrides)) {
            return trim($envOverrides[$key]);
        }

        $value = getenv($key);
        if ($value === false || trim($value) === '') {
            return $default;
        }

        return trim($value);
    };

    return [
        'host' => $readEnv('DB_HOST', DEFAULT_DB_HOST),
        'port' => $readEnv('DB_PORT', DEFAULT_DB_PORT),
        'dbname' => $readEnv('DB_NAME', DEFAULT_DB_NAME),
        'user' => $readEnv('DB_USER', DEFAULT_DB_USER),
        'password' => $readEnv('DB_PASSWORD', ''),
    ];
}

/**
 * Construye el DSN de conexión PDO para PostgreSQL.
 *
 * @param array{host: string, port: string, dbname: string, user: string, password: string} $config
 * @return string
 */
function buildPostgresDsn(array $config): string {
    return sprintf(
        'pgsql:host=%s;port=%s;dbname=%s',
        $config['host'],
        $config['port'],
        $config['dbname']
    );
}

/**
 * Crea una instancia PDO configurada con manejo estricto de errores.
 *
 * @param array<string, string> $envOverrides Valores opcionales para pruebas.
 * @return PDO
 */
function createDatabaseConnection(array $envOverrides = []): PDO {
    $config = getDatabaseConfig($envOverrides);
    $dsn = buildPostgresDsn($config);

    // Se activan excepciones y fetch asociativo para evitar fallos silenciosos en consultas.
    return new PDO($dsn, $config['user'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
