<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../config/auth.php';
requireTrustedOrigin();
require_once __DIR__ . '/../../config/database.php';

$userId = requireAuthenticatedUserId();
$data = json_decode(file_get_contents('php://input'), true);
$items = $data['items'] ?? [];

if (!is_array($items) || count($items) === 0) {
    http_response_code(400);
    echo json_encode(['message' => 'Cart items are required']);
    exit;
}

function generateKey(): string
{
    return strtoupper(bin2hex(random_bytes(2))) . '-' .
        strtoupper(bin2hex(random_bytes(2))) . '-' .
        strtoupper(bin2hex(random_bytes(2)));
}

try {
    $connection->beginTransaction();

    $total = 0.0;
    $purchasedItems = [];

    foreach ($items as $item) {
        $title = trim((string)($item['title'] ?? ''));
        $seller = trim((string)($item['seller'] ?? ''));

        if ($title === '' || $seller === '') {
            throw new InvalidArgumentException('Invalid cart item');
        }

        // The user identity comes only from the server-side session.
        // Offer matching and stock/price validation will be hardened in the next step.
        $stmt = $connection->prepare(
            'SELECT o.id, o.price, p.title, s.name AS seller
             FROM offers o
             INNER JOIN products p ON o.product_id = p.id
             INNER JOIN sellers s ON o.seller_id = s.id
             WHERE p.title = :title AND s.name = :seller AND o.stock > 0
             LIMIT 1'
        );
        $stmt->execute([':title' => $title, ':seller' => $seller]);
        $offer = $stmt->fetch();

        if (!$offer) {
            throw new RuntimeException('Product offer not found');
        }

        $total += (float)$offer['price'];
        $purchasedItems[] = [
            'offer_id' => (int)$offer['id'],
            'title' => $offer['title'],
            'seller' => $offer['seller'],
            'price' => (float)$offer['price'],
            'key' => generateKey(),
        ];
    }

    $stmt = $connection->prepare(
        'INSERT INTO orders (user_id, total_amount)
         VALUES (:user_id, :total) RETURNING id'
    );
    $stmt->execute([':user_id' => $userId, ':total' => $total]);
    $orderId = (int)$stmt->fetchColumn();

    foreach ($purchasedItems as $item) {
        $stmt = $connection->prepare(
            'INSERT INTO order_items
             (order_id, offer_id, product_title, seller_name, purchase_price, digital_key)
             VALUES (:order_id, :offer_id, :title, :seller, :price, :digital_key)'
        );
        $stmt->execute([
            ':order_id' => $orderId,
            ':offer_id' => $item['offer_id'],
            ':title' => $item['title'],
            ':seller' => $item['seller'],
            ':price' => $item['price'],
            ':digital_key' => $item['key'],
        ]);
    }

    $connection->commit();

    echo json_encode([
        'message' => 'Order completed successfully',
        'order_id' => $orderId,
        'items' => $purchasedItems,
        'total' => $total,
    ]);
} catch (Throwable $e) {
    if ($connection->inTransaction()) {
        $connection->rollBack();
    }

    error_log('Checkout error: ' . $e->getMessage());
    http_response_code(400);
    echo json_encode(['message' => 'Could not complete the order']);
}
