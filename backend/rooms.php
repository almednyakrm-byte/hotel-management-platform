<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Initialize database connection
$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Handle GET requests
if ($method == 'GET') {
    // Validate and sanitize input
    $roomId = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);

    // Check if user is admin for specific room operations
    if (isset($roomId) && $_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // SQL query structure: Select all rooms or specific room by id
    if (isset($roomId)) {
        $stmt = $pdo->prepare('SELECT * FROM rooms WHERE id = :id');
        $stmt->bindParam(':id', $roomId);
    } else {
        $stmt = $pdo->prepare('SELECT * FROM rooms');
    }

    // Execute query and process output
    $stmt->execute();
    $rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($rooms);
}

// Handle POST requests
elseif ($method == 'POST') {
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Read input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $name = filter_var($data['name'], FILTER_SANITIZE_STRING);
    $capacity = filter_var($data['capacity'], FILTER_SANITIZE_NUMBER_INT);

    // SQL query structure: Insert new room
    $stmt = $pdo->prepare('INSERT INTO rooms (name, capacity) VALUES (:name, :capacity)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':capacity', $capacity);

    // Execute query and process output
    if ($stmt->execute()) {
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Room created successfully']);
    } else {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Failed to create room']);
    }
}

// Handle PUT requests
elseif ($method == 'PUT') {
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Read input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $roomId = filter_var($data['id'], FILTER_SANITIZE_NUMBER_INT);
    $name = filter_var($data['name'], FILTER_SANITIZE_STRING);
    $capacity = filter_var($data['capacity'], FILTER_SANITIZE_NUMBER_INT);

    // SQL query structure: Update existing room
    $stmt = $pdo->prepare('UPDATE rooms SET name = :name, capacity = :capacity WHERE id = :id');
    $stmt->bindParam(':id', $roomId);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':capacity', $capacity);

    // Execute query and process output
    if ($stmt->execute()) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Room updated successfully']);
    } else {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Failed to update room']);
    }
}

// Handle DELETE requests
elseif ($method == 'DELETE') {
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Read input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $roomId = filter_var($data['id'], FILTER_SANITIZE_NUMBER_INT);

    // SQL query structure: Delete existing room
    $stmt = $pdo->prepare('DELETE FROM rooms WHERE id = :id');
    $stmt->bindParam(':id', $roomId);

    // Execute query and process output
    if ($stmt->execute()) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Room deleted successfully']);
    } else {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Failed to delete room']);
    }
}

// Handle invalid request methods
else {
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Method not allowed']);
}