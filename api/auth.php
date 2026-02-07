<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db_connect.php';

function respond(array $payload, int $statusCode = 200): void
{
    http_response_code($statusCode);
    echo json_encode($payload);
    exit;
}

function ensureUsersTable(mysqli $conn): void
{
    $createSql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    if (!$conn->query($createSql)) {
        respond(['error' => 'Unable to prepare user storage', 'details' => $conn->error], 500);
    }
}

ensureUsersTable($conn);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['error' => 'Method not allowed'], 405);
}

$body = json_decode(file_get_contents('php://input'), true);
if (!is_array($body)) {
    respond(['error' => 'Invalid payload'], 400);
}

$action = $body['action'] ?? '';
$data = $body['data'] ?? [];

if (!in_array($action, ['signup', 'login'], true)) {
    respond(['error' => 'Invalid action'], 400);
}

function sanitize(string $value): string
{
    return trim(filter_var($value, FILTER_SANITIZE_FULL_SPECIAL_CHARS));
}

if ($action === 'signup') {
    $name = sanitize($data['name'] ?? '');
    $email = strtolower(trim($data['email'] ?? ''));
    $password = $data['password'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        respond(['error' => 'All fields are required'], 400);
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        respond(['error' => 'Please enter a valid email address'], 400);
    }

    if (strlen($password) < 8) {
        respond(['error' => 'Password must be at least 8 characters'], 400);
    }

    $checkStmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $checkStmt->bind_param('s', $email);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        $checkStmt->close();
        respond(['error' => 'Account already exists for that email'], 409);
    }
    $checkStmt->close();

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $insertStmt = $conn->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
    if (!$insertStmt) {
        respond(['error' => 'Failed to prepare insert statement', 'details' => $conn->error], 500);
    }
    $insertStmt->bind_param('sss', $name, $email, $hash);

    if (!$insertStmt->execute()) {
        $errorMsg = $conn->errno === 1062 ? 'Account already exists for that email' : 'Failed to create account';
        $insertStmt->close();
        respond(['error' => $errorMsg, 'details' => $conn->error], $conn->errno === 1062 ? 409 : 500);
    }

    $userId = $insertStmt->insert_id;
    $insertStmt->close();

    respond([
        'status' => 'ok',
        'user' => ['id' => $userId, 'name' => $name, 'email' => $email]
    ], 201);
}

if ($action === 'login') {
    $email = strtolower(trim($data['email'] ?? ''));
    $password = $data['password'] ?? '';

    if ($email === '' || $password === '') {
        respond(['error' => 'All fields are required'], 400);
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        respond(['error' => 'Please enter a valid email address'], 400);
    }

    $fetchStmt = $conn->prepare('SELECT id, name, email, password_hash FROM users WHERE email = ? LIMIT 1');
    if (!$fetchStmt) {
        respond(['error' => 'Failed to prepare lookup statement', 'details' => $conn->error], 500);
    }
    $fetchStmt->bind_param('s', $email);
    $fetchStmt->execute();
    $result = $fetchStmt->get_result();
    $user = $result->fetch_assoc();
    $fetchStmt->close();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        respond(['error' => 'Invalid email or password'], 401);
    }

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];

    respond([
        'status' => 'ok',
        'user' => [
            'id' => (int)$user['id'],
            'name' => $user['name'],
            'email' => $user['email']
        ]
    ]);
}

respond(['error' => 'Unhandled action'], 400);
