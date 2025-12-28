<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: http://localhost');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'User.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(array('success' => false, 'message' => 'Method not allowed'));
    exit();
}

try {
    // Parse and validate input
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (!$data) {
        throw new Exception('Invalid request data');
    }

    $name = isset($data['name']) ? trim($data['name']) : '';
    $email = isset($data['email']) ? trim($data['email']) : '';
    $password = isset($data['password']) ? $data['password'] : '';
    $isAdmin = isset($data['isAdmin']) ? (bool)$data['isAdmin'] : false;
    $secretCode = isset($data['secretCode']) ? trim($data['secretCode']) : '';

    // Admin secret code validation
    $ADMIN_SECRET_CODE = '12345678';
    if ($isAdmin && $secretCode !== $ADMIN_SECRET_CODE) {
        throw new Exception('Invalid admin secret code');
    }

    $user = new User();
    $result = $user->register($name, $email, $password, $isAdmin);

    // Start session and set user data
    session_start();
    $_SESSION['user_id'] = $result['id'];
    $_SESSION['user_name'] = $result['name'];
    $_SESSION['user_email'] = $result['email'];
    $_SESSION['user_role'] = $result['role'];
    $_SESSION['user'] = $result;
    $_SESSION['last_activity'] = time();

    echo json_encode(array(
        'success' => true,
        'message' => 'Registration successful',
        'user' => $result
    ));

} catch (Exception $e) {
    http_response_code(400);
    $response = array(
        'success' => false,
        'message' => $e->getMessage()
    );
    echo json_encode($response);
}