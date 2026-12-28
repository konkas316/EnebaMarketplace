<?php

require_once __DIR__ . '/env.php';

$allowedOrigins = array_filter([
    rtrim(getenv('FRONTEND_URL') ?: 'https://eneba-marketplace-six.vercel.app', '/'),
    'http://localhost:5173',
]);

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

if ($origin !== '' && in_array($origin, $allowedOrigins, true)) {
    header("Access-Control-Allow-Origin: $origin");
    header('Access-Control-Allow-Credentials: true');
}

header('Vary: Origin');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code(204);
    exit;
}
