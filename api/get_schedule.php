<?php
header("Content-Type: application/json; charset=UTF-8");
require_once '../config/db.php'; // No auth required for public schedule

try {
    $stmt = $pdo->query("SELECT c.*, t.full_name as trainer_name FROM classes_schedule c JOIN trainers t ON c.trainer_id = t.id ORDER BY FIELD(c.day_of_week, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')");
    $data = $stmt->fetchAll();
    echo json_encode(["status" => "success", "data" => $data]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "Failed to load schedule"]);
}
?>