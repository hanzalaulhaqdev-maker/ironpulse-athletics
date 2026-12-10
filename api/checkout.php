<?php
header("Content-Type: application/json; charset=UTF-8");
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $full_name = htmlspecialchars(trim($_POST['full_name']));
        $email = htmlspecialchars(trim($_POST['email']));
        $phone = htmlspecialchars(trim($_POST['phone']));
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $program_id = (int)$_POST['program_id'];
        $trainer_id = !empty($_POST['trainer_id']) ? (int)$_POST['trainer_id'] : null;
        $duration_days = (int)$_POST['duration_days'];
        $total_amount = (float)$_POST['total_amount'];
        $payment_method = htmlspecialchars($_POST['payment_method']);
        
        if ($total_amount <= 0) throw new Exception("Invalid amount");

        $member_code = 'IP-' . rand(10000, 99999);
        $qr_token = bin2hex(random_bytes(16));
        $txn_ref = 'TXN-' . strtoupper(substr(md5(time()), 0, 8));
        $start_date = date('Y-m-d');
        $end_date = date('Y-m-d', strtotime("+$duration_days days"));
        
        $stmt = $pdo->prepare("SELECT daily_rate_pkr, monthly_discounted_rate_pkr FROM training_programs WHERE id = ?");
        $stmt->execute([$program_id]);
        $program = $stmt->fetch();
        if(!$program) throw new Exception("Program not found");

        $daily_equiv = $duration_days * $program['daily_rate_pkr'];
        $discount_applied = max(0, $daily_equiv - $total_amount);

        $pdo->beginTransaction();
        $stmt = $pdo->prepare("INSERT INTO users (member_code, full_name, email, phone, password_hash, role, status) VALUES (?, ?, ?, ?, ?, 'member', 'active')");
        $stmt->execute([$member_code, $full_name, $email, $phone, $password]);
        $user_id = $pdo->lastInsertId();
        
        $stmt = $pdo->prepare("INSERT INTO member_subscriptions (user_id, program_id, trainer_id, duration_days, start_date, end_date, total_amount, discount_applied, payment_method, transaction_ref, qr_token, payment_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'paid')");
        $stmt->execute([$user_id, $program_id, $trainer_id, $duration_days, $start_date, $end_date, $total_amount, $discount_applied, $payment_method, $txn_ref, $qr_token]);
        $pdo->commit();
        
        $stmt = $pdo->prepare("SELECT u.full_name, u.member_code, p.name as program_name, s.start_date, s.end_date, s.qr_token FROM users u JOIN member_subscriptions s ON u.id = s.user_id JOIN training_programs p ON s.program_id = p.id WHERE u.id = ?");
        $stmt->execute([$user_id]);
        $data = $stmt->fetch();
        
        echo json_encode(["status" => "success", "message" => "Membership created successfully!", "data" => $data]);
        exit;

    } catch (Exception $e) {
        if($pdo->inTransaction()) $pdo->rollBack();
        echo json_encode(["status" => "error", "message" => "Failed: " . $e->getMessage()]);
        exit;
    }
}
echo json_encode(["status" => "error", "message" => "Invalid request"]);
?>