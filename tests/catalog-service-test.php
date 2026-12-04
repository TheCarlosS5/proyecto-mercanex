<?php

/**
 * Pruebas unitarias básicas para el servicio de búsqueda y filtrado del catálogo.
 */

declare(strict_types=1);

require_once __DIR__ . '/../php/catalogo/catalog-service.php';

/**
 * Ejecuta una aserción simple y detiene la ejecución si falla.
 *
 * @param bool $condition Condición esperada como verdadera.
 * @param string $message Descripción del caso evaluado.
 * @return void
 */
function assertCatalogTrue(bool $condition, string $message): void {
    if (!$condition) {
        fwrite(STDERR, 'FALLO: ' . $message . PHP_EOL);
        exit(1);
    }
}

$sampleProducts = [
    [
        'id' => 1,
        'title' => 'Licencia Windows 11 Pro',
        'description' => 'Clave digital OEM activación global',
        'category' => 'Software',
        'platform' => 'Windows',
        'price' => 45000,
        'stock' => 12,
        'active' => true,
    ],
    [
        'id' => 2,
        'title' => 'Tarjeta Steam 50 USD',
        'description' => 'Saldo digital para tienda Steam',
        'category' => 'Tarjetas de regalo',
        'platform' => 'Steam',
        'price' => 210000,
        'stock' => 4,
        'active' => true,
    ],
    [
        'id' => 3,
        'title' => 'Clave Elden Ring PC',
        'description' => 'Código digital edición estándar',
        'category' => 'Videojuegos',
        'platform' => 'Steam',
        'price' => 185000,
        'stock' => 0,
        'active' => true,
    ],
    [
        'id' => 4,
        'title' => 'Suscripción Xbox Game Pass 1 Mes',
        'description' => 'Código digital pausado temporalmente',
        'category' => 'Suscripciones',
        'platform' => 'Xbox',
        'price' => 39000,
        'stock' => 7,
        'active' => false,
    ],
];

$allAvailable = filterCatalogProducts($sampleProducts);
assertCatalogTrue(count($allAvailable) === 2, 'Debe excluir productos sin stock o inactivos');

$byPlatform = filterCatalogProducts($sampleProducts, ['platform' => 'steam', 'maxPrice' => 220000]);
assertCatalogTrue(count($byPlatform) === 1, 'Debe filtrar por plataforma Steam y precio máximo');
assertCatalogTrue($byPlatform[0]['id'] === 2, 'Debe retornar la tarjeta Steam disponible');

$byQuery = filterCatalogProducts($sampleProducts, ['query' => 'windows', 'category' => 'software']);
assertCatalogTrue(count($byQuery) === 1 && $byQuery[0]['id'] === 1, 'Debe filtrar por texto y categoría');

$invalidPriceCaught = false;
try {
    filterCatalogProducts($sampleProducts, ['maxPrice' => -1000]);
} catch (InvalidArgumentException $exception) {
    $invalidPriceCaught = true;
}
assertCatalogTrue($invalidPriceCaught, 'Debe lanzar InvalidArgumentException ante precio negativo');
assertCatalogTrue(count($sampleProducts) === 4, 'No debe mutar el arreglo original de productos');

echo 'Todas las pruebas de catálogo pasaron correctamente.' . PHP_EOL;
