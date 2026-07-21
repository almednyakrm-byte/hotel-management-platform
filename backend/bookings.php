<?php
// Import database connection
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
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    
    // SQL query structure: Select all bookings or a single booking by id
    if ($id) {
        $stmt = $pdo->prepare('SELECT * FROM bookings WHERE id = :id');
        $stmt->bindParam(':id', $id);
    } else {
        $stmt = $pdo->prepare('SELECT * FROM bookings');
    }
    
    // Execute query
    $stmt->execute();
    
    // Output processing: Return bookings in JSON format
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($bookings);
}

// Handle POST requests
elseif ($method == 'POST') {
    // Validate and sanitize input
    $input = json_decode(file_get_contents('php://input'), true);
    $user_id = filter_var($input['user_id'] ?? null, FILTER_VALIDATE_INT);
    $room_id = filter_var($input['room_id'] ?? null, FILTER_VALIDATE_INT);
    $start_date = filter_var($input['start_date'] ?? null, FILTER_SANITIZE_STRING);
    $end_date = filter_var($input['end_date'] ?? null, FILTER_SANITIZE_STRING);
    
    // Check if user is authorized to create bookings
    if ($_SESSION['user_role'] != 'admin' && $user_id != $_SESSION['user_id']) {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    
    // SQL query structure: Insert new booking
    $stmt = $pdo->prepare('INSERT INTO bookings (user_id, room_id, start_date, end_date) VALUES (:user_id, :room_id, :start_date, :end_date)');
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':room_id', $room_id);
    $stmt->bindParam(':start_date', $start_date);
    $stmt->bindParam(':end_date', $end_date);
    
    // Execute query
    if ($stmt->execute()) {
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Booking created successfully']);
    } else {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Failed to create booking']);
    }
}

// Handle PUT requests
elseif ($method == 'PUT') {
    // Validate and sanitize input
    $input = json_decode(file_get_contents('php://input'), true);
    $id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
    $user_id = filter_var($input['user_id'] ?? null, FILTER_VALIDATE_INT);
    $room_id = filter_var($input['room_id'] ?? null, FILTER_VALIDATE_INT);
    $start_date = filter_var($input['start_date'] ?? null, FILTER_SANITIZE_STRING);
    $end_date = filter_var($input['end_date'] ?? null, FILTER_SANITIZE_STRING);
    
    // Check if user is authorized to update bookings
    if ($_SESSION['user_role'] != 'admin' && $user_id != $_SESSION['user_id']) {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    
    // SQL query structure: Update existing booking
    $stmt = $pdo->prepare('UPDATE bookings SET user_id = :user_id, room_id = :room_id, start_date = :start_date, end_date = :end_date WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':room_id', $room_id);
    $stmt->bindParam(':start_date', $start_date);
    $stmt->bindParam(':end_date', $end_date);
    
    // Execute query
    if ($stmt->execute()) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Booking updated successfully']);
    } else {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Failed to update booking']);
    }
}

// Handle DELETE requests
elseif ($method == 'DELETE') {
    // Validate and sanitize input
    $input = json_decode(file_get_contents('php://input'), true);
    $id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
    
    // Check if user is authorized to delete bookings
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    
    // SQL query structure: Delete existing booking
    $stmt = $pdo->prepare('DELETE FROM bookings WHERE id = :id');
    $stmt->bindParam(':id', $id);
    
    // Execute query
    if ($stmt->execute()) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Booking deleted successfully']);
    } else {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Failed to delete booking']);
    }
}

// Handle invalid request methods
else {
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Method not allowed']);
}