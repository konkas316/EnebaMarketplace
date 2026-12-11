<?php

header("Content-Type: application/json");

require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../config/database.php';

$data = json_decode(file_get_contents("php://input"), true);

$token = $data["token"] ?? "";
$newPassword = $data["password"] ?? "";

if (!$token || !preg_match('/^[a-f0-9]{64}$/', $token)) {
    http_response_code(400);
    echo json_encode(["message" => "Invalid or expired reset link"]);
    exit;
}

if (strlen($newPassword) < 8) {
    http_response_code(400);
    echo json_encode(["message" => "Password must be at least 8 characters long"]);
    exit;
}

try {
    $tokenHash = hash("sha256", $token);

    $connection->beginTransaction();

    // Find a valid, unused token and lock it during the reset.
    $stmt = $connection->prepare(
        "SELECT id, user_id
         FROM password_reset_tokens
         WHERE token_hash = :token_hash
           AND used_at IS NULL
           AND expires_at > NOW()
         FOR UPDATE"
    );
    $stmt->execute([":token_hash" => $tokenHash]);
    $resetToken = $stmt->fetch();

    if (!$resetToken) {
        $connection->rollBack();
        http_response_code(400);
        echo json_encode(["message" => "Invalid or expired reset link"]);
        exit;
    }

    $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);

    $stmt = $connection->prepare(
        "UPDATE users SET password_hash = :password_hash WHERE id = :user_id"
    );
    $stmt->execute([
        ":password_hash" => $passwordHash,
        ":user_id" => $resetToken["user_id"]
    ]);

    $stmt = $connection->prepare(
        "UPDATE password_reset_tokens SET used_at = NOW() WHERE id = :id"
    );
    $stmt->execute([":id" => $resetToken["id"]]);

    // Invalidate any other outstanding reset links for this user.
    $stmt = $connection->prepare(
        "UPDATE password_reset_tokens
         SET used_at = NOW()
         WHERE user_id = :user_id
           AND used_at IS NULL"
    );
    $stmt->execute([":user_id" => $resetToken["user_id"]]);

    $connection->commit();

    echo json_encode(["message" => "Password reset successfully"]);

} catch (Throwable $e) {
    if ($connection->inTransaction()) {
        $connection->rollBack();
    }

    error_log("Password reset error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["message" => "Unable to reset password right now"]);
}
