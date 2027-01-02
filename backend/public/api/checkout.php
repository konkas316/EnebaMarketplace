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

class OfferUnavailableException extends RuntimeException
{
}

function generateKey(): string
{
    return strtoupper(bin2hex(random_bytes(2))) . '-' .
        strtoupper(bin2hex(random_bytes(2))) . '-' .
        strtoupper(bin2hex(random_bytes(2)));
}

try {
    $connection->beginTransaction();

    $totalCents = 0;
    $purchasedItems = [];
    $processedOfferIds = [];

    foreach ($items as $item) {
        if (!is_array($item)) {
            throw new InvalidArgumentException('Invalid cart item');
        }

        $offerId = filter_var(
            $item['offer_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($offerId === false || $offerId <= 0) {
            throw new InvalidArgumentException('Invalid offer ID');
        }

        if (isset($processedOfferIds[$offerId])) {
            throw new InvalidArgumentException('Duplicate offer ID');
        }

        $processedOfferIds[$offerId] = true;

        // Lock the offer row while checking its availability.
        $stmt = $connection->prepare(
            'SELECT
                o.id,
                o.price,
                o.stock,
                p.title,
                s.name AS seller
             FROM offers o
             INNER JOIN products p ON o.product_id = p.id
             INNER JOIN sellers s ON o.seller_id = s.id
             WHERE o.id = :offer_id
             FOR UPDATE'
        );

        $stmt->execute([':offer_id' => $offerId]);
        $offer = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$offer || $offer['stock'] === null || (int)$offer['stock'] <= 0) {
            throw new OfferUnavailableException(
                'Offer unavailable or out of stock'
            );
        }

        // Decrease stock only if stock is still available.
        $stmt = $connection->prepare(
            'UPDATE offers
             SET stock = stock - 1
             WHERE id = :offer_id AND stock > 0'
        );

        $stmt->execute([':offer_id' => $offerId]);

        if ($stmt->rowCount() !== 1) {
            throw new OfferUnavailableException(
                'Offer unavailable or out of stock'
            );
        }

        $price = number_format((float)$offer['price'], 2, '.', '');
        $priceCents = (int)round((float)$price * 100);

        $totalCents += $priceCents;

        $purchasedItems[] = [
            'offer_id' => (int)$offer['id'],
            'title' => $offer['title'],
            'seller' => $offer['seller'],
            'price' => $price,
            'key' => generateKey(),
        ];
    }

    $total = number_format($totalCents / 100, 2, '.', '');

    // Create the order.
    $stmt = $connection->prepare(
        'INSERT INTO orders (user_id, total_amount)
         VALUES (:user_id, :total)
         RETURNING id'
    );

    $stmt->execute([
        ':user_id' => $userId,
        ':total' => $total,
    ]);

    $orderId = (int)$stmt->fetchColumn();

    // Create the order items.
    $stmt = $connection->prepare(
        'INSERT INTO order_items
         (order_id, offer_id, product_title, seller_name, purchase_price, digital_key)
         VALUES (:order_id, :offer_id, :title, :seller, :price, :digital_key)'
    );

    foreach ($purchasedItems as $item) {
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

} catch (OfferUnavailableException $e) {
    if ($connection->inTransaction()) {
        $connection->rollBack();
    }

    http_response_code(409);
    echo json_encode(['message' => 'One or more offers are unavailable or out of stock']);

} catch (Throwable $e) {
    if ($connection->inTransaction()) {
        $connection->rollBack();
    }

    error_log('Checkout error: ' . $e->getMessage());

    http_response_code(400);
    echo json_encode(['message' => 'Could not complete the order']);
}
