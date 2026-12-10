<?php
session_start();

$host = '127.0.0.1'; $db = 'ironpulse_db'; $user = 'root'; $pass = '';
$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("DB Connection Failed: " . $e->getMessage());
}

function jsonResponse($status, $message, $data = null) {
    echo json_encode(["status" => $status, "message" => $message, "data" => $data]);
    exit;
}

function requireAuth($role = null) {
    if (!isset($_SESSION['user_id'])) {
        jsonResponse("error", "Unauthorized");
    }
    if ($role && $_SESSION['role'] !== $role) {
        jsonResponse("error", "Forbidden");
    }
}
