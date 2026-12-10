<?php
require_once '../config/db.php';
requireAuth('admin');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'get_kpis') {
    $active = $pdo->query("SELECT COUNT(*) FROM users WHERE role='member' AND status='active'")->fetchColumn();
    $inside = $pdo->query("SELECT COUNT(*) FROM attendance_logs WHERE status='inside'")->fetchColumn();
    $today = $pdo->query("SELECT COUNT(*) FROM attendance_logs WHERE DATE(check_in_time) = CURDATE()")->fetchColumn();
    $revenue = $pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM member_subscriptions WHERE MONTH(created_at) = MONTH(CURDATE()) AND payment_status='paid'")->fetchColumn();
    
    // Chart Data (Last 7 Days)
    $labels = []; $data = [];
    for($i=6; $i>=0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $labels[] = date('M d', strtotime($date));
        $data[] = (int)$pdo->prepare("SELECT COUNT(*) FROM attendance_logs WHERE DATE(check_in_time) = ?")->execute([$date]) ?: 0; // Simplified for brevity, use fetchColumn in prod
    }
    // Fix chart data fetch properly:
    $data = [];
    for($i=6; $i>=0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM attendance_logs WHERE DATE(check_in_time) = ?");
        $stmt->execute([$date]);
        $data[] = (int)$stmt->fetchColumn();
    }

    jsonResponse("success", "OK", ["active_members" => $active, "inside_gym" => $inside, "today_scans" => $today, "monthly_revenue" => $revenue, "chart_labels" => $labels, "chart_data" => $data]);
}

if ($action === 'get_attendance_logs') {
    $stmt = $pdo->query("SELECT l.*, u.full_name, p.name as program_name FROM attendance_logs l JOIN users u ON l.user_id = u.id LEFT JOIN member_subscriptions s ON u.id = s.user_id LEFT JOIN training_programs p ON s.program_id = p.id ORDER BY l.check_in_time DESC LIMIT 50");
    jsonResponse("success", "OK", $stmt->fetchAll());
}

if ($action === 'get_members') {
    $filter = $_POST['filter'] ?? 'all';
    $sql = "SELECT u.*, p.name as program_name, s.end_date FROM users u LEFT JOIN member_subscriptions s ON u.id = s.user_id LEFT JOIN training_programs p ON s.program_id = p.id WHERE u.role = 'member'";
    
    if ($filter === 'active') $sql .= " AND u.status = 'active' AND s.end_date >= CURDATE()";
    elseif ($filter === 'expiring') $sql .= " AND s.end_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 5 DAY)";
    elseif ($filter === 'expired') $sql .= " AND s.end_date < CURDATE()";
    elseif ($filter === 'frozen') $sql .= " AND u.status = 'frozen'";
    elseif ($filter === 'inactive') $sql .= " AND u.status = 'inactive'"; // Assuming logic sets inactive
    
    $stmt = $pdo->query($sql . " ORDER BY u.id DESC");
    jsonResponse("success", "OK", $stmt->fetchAll());
}

if ($action === 'add_member') {
    $name = $_POST['full_name']; $email = $_POST['email']; $phone = $_POST['phone'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $prog_id = $_POST['program_id']; $days = $_POST['duration_days']; $method = $_POST['payment_method'];
    $code = 'IP-' . rand(10000, 99999); $token = bin2hex(random_bytes(16)); $txn = 'TXN-' . strtoupper(substr(md5(time()), 0, 8));
    $start = date('Y-m-d'); $end = date('Y-m-d', strtotime("+$days days"));
    
    $stmt = $pdo->prepare("SELECT monthly_discounted_rate_pkr, daily_rate_pkr FROM training_programs WHERE id = ?");
    $stmt->execute([$prog_id]); $prog = $stmt->fetch();
    $total = $days >= 30 ? $prog['monthly_discounted_rate_pkr'] : $days * $prog['daily_rate_pkr'];

    $pdo->beginTransaction();
    $pdo->prepare("INSERT INTO users (member_code, full_name, email, phone, password_hash, role, status) VALUES (?, ?, ?, ?, ?, 'member', 'active')")->execute([$code, $name, $email, $phone, $pass]);
    $uid = $pdo->lastInsertId();
    $pdo->prepare("INSERT INTO member_subscriptions (user_id, program_id, duration_days, start_date, end_date, total_amount, payment_method, transaction_ref, qr_token, payment_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'paid')")->execute([$uid, $prog_id, $days, $start, $end, $total, $method, $txn, $token]);
    $pdo->prepare("INSERT INTO attendance_logs (user_id, member_code, check_in_time, check_in_method, verification_status, status) VALUES (?, ?, NOW(), 'Front_Desk', 'VERIFIED_OK', 'inside')")->execute([$uid, $code]);
    $pdo->commit();
    jsonResponse("success", "Member added and checked in.");
}

if ($action === 'freeze_member') {
    $pdo->prepare("UPDATE users SET status = ? WHERE id = ?")->execute([$_POST['new_status'], $_POST['user_id']]);
    jsonResponse("success", "Status updated.");
}

if ($action === 'get_programs') {
    jsonResponse("success", "OK", $pdo->query("SELECT * FROM training_programs")->fetchAll());
}

if ($action === 'update_program') {
    $pdo->prepare("UPDATE training_programs SET daily_rate_pkr = ?, monthly_discounted_rate_pkr = ? WHERE id = ?")->execute([$_POST['daily_rate'], $_POST['monthly_rate'], $_POST['program_id']]);
    jsonResponse("success", "Rates updated.");
}

if ($action === 'get_trainers') {
    jsonResponse("success", "OK", $pdo->query("SELECT * FROM trainers")->fetchAll());
}

if ($action === 'add_trainer') {
    $pdo->prepare("INSERT INTO trainers (full_name, specialty, experience_years, rating, status) VALUES (?, ?, ?, ?, 'active')")->execute([$_POST['full_name'], $_POST['specialty'], $_POST['experience_years'], $_POST['rating']]);
    jsonResponse("success", "Trainer added.");
}

if ($action === 'get_schedule') {
    $stmt = $pdo->query("SELECT c.*, t.full_name as trainer_name FROM classes_schedule c JOIN trainers t ON c.trainer_id = t.id ORDER BY FIELD(c.day_of_week, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')");
    jsonResponse("success", "OK", $stmt->fetchAll());
}

if ($action === 'add_class') {
    $pdo->prepare("INSERT INTO classes_schedule (class_name, trainer_id, day_of_week, start_time, end_time, max_capacity) VALUES (?, ?, ?, ?, ?, ?)")->execute([$_POST['class_name'], $_POST['trainer_id'], $_POST['day_of_week'], $_POST['start_time'], $_POST['end_time'], $_POST['max_capacity']]);
    jsonResponse("success", "Class added.");
}

if ($action === 'get_revenue') {
    $sql = "SELECT s.*, u.full_name, p.name as program_name FROM member_subscriptions s JOIN users u ON s.user_id = u.id JOIN training_programs p ON s.program_id = p.id WHERE s.payment_status = 'paid'";
    if (!empty($_POST['method'])) $sql .= " AND s.payment_method = " . $pdo->quote($_POST['method']);
    $sql .= " ORDER BY s.created_at DESC LIMIT 100";
    jsonResponse("success", "OK", $pdo->query($sql)->fetchAll());
}

if ($action === 'export_csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="ironpulse_revenue.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Txn Ref', 'Member', 'Program', 'Method', 'Amount', 'Date']);
    $stmt = $pdo->query("SELECT s.transaction_ref, u.full_name, p.name, s.payment_method, s.total_amount, s.created_at FROM member_subscriptions s JOIN users u ON s.user_id = u.id JOIN training_programs p ON s.program_id = p.id");
    while($row = $stmt->fetch(PDO::FETCH_NUM)) fputcsv($out, $row);
    fclose($out); exit;
}

if ($action === 'search_members') {
    $q = '%' . $_POST['query'] . '%';
    $stmt = $pdo->prepare("SELECT id, full_name, member_code FROM users WHERE role='member' AND (full_name LIKE ? OR member_code LIKE ? OR phone LIKE ?) LIMIT 5");
    $stmt->execute([$q, $q, $q]);
    jsonResponse("success", "OK", $stmt->fetchAll());
}

if ($action === 'desk_check_in') {
    $uid = $_POST['user_id'];
    $stmt = $pdo->prepare("SELECT member_code FROM users WHERE id = ?");
    $stmt->execute([$uid]); $code = $stmt->fetchColumn();
    $pdo->prepare("INSERT INTO attendance_logs (user_id, member_code, check_in_time, check_in_method, verification_status, status) VALUES (?, ?, NOW(), 'Front_Desk', 'VERIFIED_OK', 'inside')")->execute([$uid, $code]);
    jsonResponse("success", "Checked in.");
}

if ($action === 'auto_close_overstay') {
    $stmt = $pdo->prepare("UPDATE attendance_logs SET check_out_time = NOW(), status = 'completed', verification_status = 'OVERSTAY_FLAGGED' WHERE status = 'inside' AND TIMESTAMPDIFF(MINUTE, check_in_time, NOW()) > 240");
    $stmt->execute();
    jsonResponse("success", "Closed " . $stmt->rowCount() . " sessions.");
}

if ($action === 'force_checkout') {
    $pdo->prepare("UPDATE attendance_logs SET check_out_time = NOW(), status = 'completed' WHERE id = ? AND status = 'inside'")->execute([$_POST['log_id']]);
    jsonResponse("success", "Forced checkout.");
}

if ($action === 'get_faqs') {
    try {
        $stmt = $pdo->query("SELECT * FROM faq_entries ORDER BY category, sort_order");
        jsonResponse("success", "OK", $stmt->fetchAll());
    } catch(Exception $e) {
        jsonResponse("error", "FAQ table not found. Run migration first.");
    }
}

if ($action === 'add_faq') {
    try {
        $pdo->prepare("INSERT INTO faq_entries (category, question, answer, sort_order) VALUES (?, ?, ?, ?)")
            ->execute([$_POST['category'], $_POST['question'], $_POST['answer'], (int)$_POST['sort_order']]);
        jsonResponse("success", "FAQ added successfully.");
    } catch(Exception $e) {
        jsonResponse("error", "Failed: " . $e->getMessage());
    }
}

if ($action === 'delete_faq') {
    $pdo->prepare("DELETE FROM faq_entries WHERE id = ?")->execute([(int)$_POST['id']]);
    jsonResponse("success", "FAQ deleted.");
}

jsonResponse("error", "Invalid action.");
?>