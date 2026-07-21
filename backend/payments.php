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
    $payment_id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);

    // Check if payment ID is provided
    if ($payment_id) {
        // SQL query to select payment by ID
        $stmt = $pdo->prepare('SELECT * FROM payments WHERE id = :id');
        $stmt->bindParam(':id', $payment_id);
        $stmt->execute();

        // Fetch payment data
        $payment = $stmt->fetch(PDO::FETCH_ASSOC);

        // Check if payment exists
        if ($payment) {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($payment);
        } else {
            http_response_code(404);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Payment not found']);
        }
    } else {
        // SQL query to select all payments
        $stmt = $pdo->prepare('SELECT * FROM payments');
        $stmt->execute();

        // Fetch all payments
        $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($payments);
    }
}

// Handle POST requests
if ($method == 'POST') {
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Get input data
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $amount = filter_var($input['amount'], FILTER_SANITIZE_NUMBER_FLOAT);
    $description = filter_var($input['description'], FILTER_SANITIZE_STRING);

    // Check if input is valid
    if (!$amount || !$description) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }

    // SQL query to insert payment
    $stmt = $pdo->prepare('INSERT INTO payments (amount, description) VALUES (:amount, :description)');
    $stmt->bindParam(':amount', $amount);
    $stmt->bindParam(':description', $description);
    $stmt->execute();

    // Get inserted payment ID
    $payment_id = $pdo->lastInsertId();

    // SQL query to select inserted payment
    $stmt = $pdo->prepare('SELECT * FROM payments WHERE id = :id');
    $stmt->bindParam(':id', $payment_id);
    $stmt->execute();

    // Fetch inserted payment data
    $payment = $stmt->fetch(PDO::FETCH_ASSOC);

    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode($payment);
}

// Handle PUT requests
if ($method == 'PUT') {
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Get input data
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $payment_id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);
    $amount = filter_var($input['amount'], FILTER_SANITIZE_NUMBER_FLOAT);
    $description = filter_var($input['description'], FILTER_SANITIZE_STRING);

    // Check if input is valid
    if (!$payment_id || !$amount || !$description) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }

    // SQL query to update payment
    $stmt = $pdo->prepare('UPDATE payments SET amount = :amount, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $payment_id);
    $stmt->bindParam(':amount', $amount);
    $stmt->bindParam(':description', $description);
    $stmt->execute();

    // SQL query to select updated payment
    $stmt = $pdo->prepare('SELECT * FROM payments WHERE id = :id');
    $stmt->bindParam(':id', $payment_id);
    $stmt->execute();

    // Fetch updated payment data
    $payment = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if payment exists
    if ($payment) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($payment);
    } else {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Payment not found']);
    }
}

// Handle DELETE requests
if ($method == 'DELETE') {
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Get input data
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $payment_id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);

    // Check if input is valid
    if (!$payment_id) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }

    // SQL query to delete payment
    $stmt = $pdo->prepare('DELETE FROM payments WHERE id = :id');
    $stmt->bindParam(':id', $payment_id);
    $stmt->execute();

    // Check if payment was deleted
    if ($stmt->rowCount() > 0) {
        http_response_code(204);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Payment deleted successfully']);
    } else {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Payment not found']);
    }
}