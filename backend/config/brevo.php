<?php

require_once __DIR__ . '/env.php';

function sendBrevoEmail($toEmail, $toName, $subject, $htmlContent)
{
    $apiKey = getenv('BREVO_API_KEY');
    $senderEmail = getenv('BREVO_SENDER_EMAIL');
    $senderName = getenv('BREVO_SENDER_NAME');

    if (!$apiKey || !$senderEmail || !$senderName) {
        error_log("Brevo configuration is incomplete.");
        return false;
    }

    $payload = [
        "sender" => [
            "name" => $senderName,
            "email" => $senderEmail
        ],
        "to" => [
            [
                "email" => $toEmail,
                "name" => $toName
            ]
        ],
        "subject" => $subject,
        "htmlContent" => $htmlContent
    ];

    $ch = curl_init("https://api.brevo.com/v3/smtp/email");

    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "accept: application/json",
            "api-key: " . $apiKey,
            "content-type: application/json"
        ],
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_TIMEOUT => 20
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if ($response === false) {
        error_log("Brevo connection error: " . curl_error($ch));
        curl_close($ch);
        return false;
    }

    curl_close($ch);

    if ($httpCode < 200 || $httpCode >= 300) {
        error_log("Brevo API returned HTTP " . $httpCode);
        return false;
    }

    return true;
}