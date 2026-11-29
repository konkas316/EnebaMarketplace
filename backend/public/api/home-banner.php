
<?php

header("Content-Type: application/json");

require_once __DIR__ . '/../../config/cors.php';

echo json_encode([
    "title" => "Discover Your Next Game",
    "subtitle" => "Great games at great prices.",
    "button" => "Explore Store"
]);

