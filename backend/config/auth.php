<?php

/**
 * Starts a secure server-side session for browser requests.
 * In production, the frontend reaches this API through the Vercel same-origin
 * /api rewrite, so a SameSite=Lax HttpOnly cookie can be used safely.
 */
function startAppSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');

    session_name('eneba_session');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

function requireAuthenticatedUserId(): int
{
    startAppSession();

    $userId = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);

    if (!$userId || $userId <= 0) {
        http_response_code(401);
        echo json_encode(['message' => 'Authentication required']);
        exit;
    }

    return (int)$userId;
}


/** Reject browser requests initiated by an origin outside this application. */
function requireTrustedOrigin(): void
{
    require_once __DIR__ . '/env.php';

    $allowedOrigins = array_filter([
        rtrim(getenv('FRONTEND_URL') ?: 'https://eneba-marketplace-six.vercel.app', '/'),
        'http://localhost:5173',
    ]);
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';

    if ($origin === '' || !in_array($origin, $allowedOrigins, true)) {
        http_response_code(403);
        echo json_encode(['message' => 'Request origin is not allowed']);
        exit;
    }
}
