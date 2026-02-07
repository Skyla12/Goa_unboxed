<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

if (isset($_SESSION['user_id'])) {
    echo json_encode([
        'authenticated' => true,
        'user' => [
            'id' => (int)$_SESSION['user_id'],
            'name' => $_SESSION['user_name'] ?? 'Member',
            'email' => $_SESSION['user_email'] ?? ''
        ]
    ]);
    exit;
}

echo json_encode(['authenticated' => false]);
