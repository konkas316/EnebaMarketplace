<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../config/auth.php';
requireTrustedOrigin();
require_once __DIR__ . '/../../config/database.php';

$userId = requireAuthenticatedUserId();

try {
    $stmt = $connection->prepare(
        'SELECT
            o.id AS order_id,
            o.created_at,
            o.total_amount,
            o.status,
            oi.product_title,
            oi.seller_name,
            oi.purchase_price,
            oi.digital_key
         FROM orders o
         INNER JOIN order_items oi ON o.id = oi.order_id
         WHERE o.user_id = :user_id
         ORDER BY o.created_at DESC, o.id DESC'
    );
    $stmt->execute([':user_id' => $userId]);
    $rows = $stmt->fetchAll();

    $orders = [];
    foreach ($rows as $row) {
        $orderId = (int)$row['order_id'];

        if (!isset($orders[$orderId])) {
            $orders[$orderId] = [
                'id' => $orderId,
                'created_at' => $row['created_at'],
                'total' => (float)$row['total_amount'],
                'status' => $row['status'],
                'items' => [],
            ];
        }

        $orders[$orderId]['items'][] = [
            'title' => $row['product_title'],
            'seller' => $row['seller_name'],
            'price' => (float)$row['purchase_price'],
            'key' => $row['digital_key'],
        ];
    }

    echo json_encode(['orders' => array_values($orders)]);
} catch (PDOException $e) {
    error_log('Order history error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['message' => 'Could not load order history']);
}
