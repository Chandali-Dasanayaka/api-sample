<?php
// api/users.php

// Required headers for REST API
// Allow access from any origin
header("Access-Control-Allow-Origin: *");
// Set content type to JSON
header("Content-Type: application/json; charset=UTF-8");
// Define allowed methods
header("Access-Control-Allow-Methods: GET");

require_once '../config/database.php';

// We only want to handle GET requests for this simple endpoint
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    
    // Query to get all users
    $sql = "SELECT id, name, email, created_at FROM users ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    
    // Fetch all records
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Set a 200 OK HTTP response code
    http_response_code(200);
    
    // Return JSON response using json_encode
    echo json_encode([
        "status" => "success",
        "count" => count($users),
        "data" => $users
    ]);
    
} else {
    // If not a GET request, return a 405 Method Not Allowed error
    http_response_code(405);
    echo json_encode([
        "status" => "error",
        "message" => "Method not allowed. Use GET."
    ]);
}
?>
