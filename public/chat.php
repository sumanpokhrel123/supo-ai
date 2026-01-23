<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Set headers for CORS
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Only accept POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        "status" => "error",
        "message" => "Only POST requests are allowed."
    ]);
    exit;
}

// Get the raw POST data
$input = json_decode(file_get_contents("php://input"), true);

// Check if message exists
if (!isset($input['message']) || empty(trim($input['message']))) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Please send a message."
    ]);
    exit;
}

$userMessage = trim($input['message']);

// ApiFreeLLM API URL
$apiUrl = "https://apifreellm.com/api/v1/chat";

// Your API key from environment variable (Render)
$apiKey = getenv("API_KEY");

// If API key is missing
if (!$apiKey) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "API_KEY is missing in environment variables."
    ]);
    exit;
}

// Initialize cURL
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer " . $apiKey
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    "message" => $userMessage
]));
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

// Execute request
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);

curl_close($ch);

// Check for cURL errors
if ($curlError) {
    echo json_encode([
        "status" => "error",
        "message" => "Network error: " . $curlError
    ]);
    exit;
}

// Return response from ApiFreeLLM
if ($httpCode == 200) {
    // Try to decode the response
    $decodedResponse = json_decode($response, true);
    
    if ($decodedResponse === null) {
        // If not JSON, return as plain text
        echo json_encode([
            "status" => "success",
            "response" => $response
        ]);
    } else {
        // Add status to response
        $decodedResponse['status'] = 'success';
        echo json_encode($decodedResponse);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "API error: HTTP " . $httpCode,
        "response" => $response
    ]);
}
?>
