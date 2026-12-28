<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../config/auth.php';
requireTrustedOrigin();

$userId = requireAuthenticatedUserId();
require_once __DIR__ . '/../../config/database.php';

try {
    $stmt = $connection->prepare(
        'SELECT id, username, email FROM users WHERE id = :id'
    );
    $stmt->execute([':id' => $userId]);
    $user = $stmt->fetch();

    if (!$user) {
        $_SESSION = [];
        session_destroy();
        http_response_code(401);
        echo json_encode(['message' => 'Authentication required']);
        exit;
    }

    echo json_encode([
        'user' => [
            'id' => (int)$user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
        ],
    ]);
} catch (PDOException $e) {
    error_log('Session lookup error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['message' => 'Could not verify session']);
}
