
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
            MIN(o.price) AS price
        FROM products p
        INNER JOIN offers o ON p.id = o.product_id
        WHERE o.stock > 0
        GROUP BY p.id, p.title, p.slug
        ORDER BY p.id
        LIMIT 3
    ";

    $stmt = $connection->query($sql);

    echo json_encode($stmt->fetchAll());

} catch (PDOException $e) {
    error_log("Best sellers error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["error" => "Could not load best sellers"]);
}
