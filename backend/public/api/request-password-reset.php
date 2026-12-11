<?php

header("Content-Type: application/json");

require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/brevo.php';

$data = json_decode(file_get_contents("php://input"), true);

$email = trim($data["email"] ?? "");

if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(["message" => "Please enter a valid email address"]);
    exit;
}

try {
    // Always return the same response to avoid revealing registered emails.
    $genericMessage = "If an account exists for this email, a password reset link will be sent.";

    $stmt = $connection->prepare(
        "SELECT id, username, email FROM users WHERE email = :email"
    );
    $stmt->execute([":email" => $email]);
    $user = $stmt->fetch();

    if ($user) {
        // Invalidate previous unused reset tokens.
        $stmt = $connection->prepare(
            "UPDATE password_reset_tokens
             SET used_at = NOW()
             WHERE user_id = :user_id AND used_at IS NULL"
        );
        $stmt->execute([":user_id" => $user["id"]]);

        // Generate a secure token; store only its hash.
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash("sha256", $token);

        $stmt = $connection->prepare(
            "INSERT INTO password_reset_tokens
             (user_id, token_hash, expires_at)
             VALUES (:user_id, :token_hash, NOW() + INTERVAL '30 minutes')"
        );
        $stmt->execute([
            ":user_id" => $user["id"],
            ":token_hash" => $tokenHash
        ]);

        $frontendUrl = rtrim(getenv("FRONTEND_URL"), "/");
        $resetLink = $frontendUrl . "/reset-password?token=" . urlencode($token);

        $htmlContent = "
            <h2>Password reset request</h2>
            <p>Hello " . htmlspecialchars($user["username"], ENT_QUOTES, "UTF-8") . ",</p>
            <p>Click the link below to reset your password:</p>
            <p><a href=\"" . htmlspecialchars($resetLink, ENT_QUOTES, "UTF-8") . "\">Reset password</a></p>
            <p>This link expires in 30 minutes.</p>
            <p>If you did not request this, you can ignore this email.</p>
        ";

        if (!sendBrevoEmail(
            $user["email"],
            $user["username"],
            "Password reset - Eneba Marketplace",
            $htmlContent
        )) {
            error_log("Password reset email could not be sent.");
        }
    }

    echo json_encode(["message" => $genericMessage]);

} catch (Throwable $e) {
    error_log("Password reset request error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["message" => "Unable to process your request right now."]);
}
