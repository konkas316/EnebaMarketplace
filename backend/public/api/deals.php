<?php

header("Content-Type: application/json");

require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../config/database.php';

try {
    $sql = "
        SELECT
            deals.id,
            deals.title,
            deals.slug,
            deals.price
        FROM (
            SELECT DISTINCT ON (LOWER(TRIM(p.title)))
                p.id,
                p.title,
                p.slug,
                MIN(o.price) AS price
            FROM products p
            INNER JOIN offers o ON p.id = o.product_id
            WHERE o.stock > 0
            GROUP BY p.id, p.title, p.slug
            ORDER BY
                LOWER(TRIM(p.title)),
                MIN(o.price) ASC,
                p.id ASC
        ) AS deals
        ORDER BY deals.price ASC
        LIMIT 3
    ";

    $stmt = $connection->query($sql);
    echo json_encode($stmt->fetchAll());

} catch (PDOException $e) {
    error_log("Deals error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["error" => "Could not load deals"]);
}
