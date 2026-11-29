
<?php

header("Content-Type: application/json");

require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../config/database.php';

try {
    $sql = "
        SELECT
            p.id,
            p.title,
            p.slug,
            p.description,
            p.platform,
            p.genre,
            p.image_url,
            o.id AS offer_id,
            s.name AS seller,
            o.price,
            o.region,
            o.stock
        FROM products p
        LEFT JOIN offers o ON p.id = o.product_id
        LEFT JOIN sellers s ON o.seller_id = s.id
        ORDER BY p.id, o.price
    ";

    $stmt = $connection->query($sql);

    $results = $stmt->fetchAll();

    echo json_encode($results);

} catch (PDOException $e) {
    error_log("Products error: " . $e->getMessage());
    http_response_code(500);

    echo json_encode([
        "error" => "Could not load products"
    ]);
}
