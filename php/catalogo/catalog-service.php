<?php

/**
 * Servicio backend base para búsqueda y filtrado del catálogo de Mercanex.
 *
 * Permite filtrar publicaciones de bienes y licencias digitales por término,
 * categoría, plataforma, disponibilidad y precio máximo sin mutar la colección original.
 */

declare(strict_types=1);

/**
 * Verifica si un producto cumple con los filtros normalizados de búsqueda.
 *
 * @param array<string, mixed> $product Datos del producto digital.
 * @param string $query Término de búsqueda en minúsculas.
 * @param string $category Categoría esperada en minúsculas o cadena vacía.
 * @param string $platform Plataforma esperada en minúsculas o cadena vacía.
 * @param float|null $maxPrice Precio máximo permitido en COP o null sin límite.
 * @return bool
 */
function matchesCatalogFilters(
    array $product,
    string $query,
    string $category,
    string $platform,
    ?float $maxPrice
): bool {
    // Excluye publicaciones inactivas o agotadas para no mostrar claves sin inventario.
    $isAvailable = (bool) ($product['active'] ?? true) && ((int) ($product['stock'] ?? 0) > 0);
    if (!$isAvailable) {
        return false;
    }

    if ($category !== '' && strtolower((string) ($product['category'] ?? '')) !== $category) {
        return false;
    }

    if ($platform !== '' && strtolower((string) ($product['platform'] ?? '')) !== $platform) {
        return false;
    }

    if ($maxPrice !== null && (float) ($product['price'] ?? 0) > $maxPrice) {
        return false;
    }

    if ($query === '') {
        return true;
    }

    $title = strtolower((string) ($product['title'] ?? ''));
    $description = strtolower((string) ($product['description'] ?? ''));

    return str_contains($title, $query) || str_contains($description, $query);
}

/**
 * Filtra una lista de productos digitales del catálogo según criterios de búsqueda.
 *
 * @param array<int, array<string, mixed>> $products Lista de productos disponibles.
 * @param array<string, mixed> $filters Filtros opcionales: query, category, platform, maxPrice.
 * @return array<int, array<string, mixed>>
 * @throws InvalidArgumentException Si el precio máximo es negativo.
 */
function filterCatalogProducts(array $products, array $filters = []): array {
    $query = strtolower(trim((string) ($filters['query'] ?? '')));
    $category = strtolower(trim((string) ($filters['category'] ?? '')));
    $platform = strtolower(trim((string) ($filters['platform'] ?? '')));

    $rawMaxPrice = $filters['maxPrice'] ?? null;
    $maxPrice = ($rawMaxPrice === null || $rawMaxPrice === '') ? null : (float) $rawMaxPrice;

    if ($maxPrice !== null && $maxPrice < 0) {
        throw new InvalidArgumentException('El precio máximo no puede ser negativo.');
    }

    return array_values(array_filter(
        $products,
        static function (array $product) use ($query, $category, $platform, $maxPrice): bool {
            return matchesCatalogFilters($product, $query, $category, $platform, $maxPrice);
        }
    ));
}
