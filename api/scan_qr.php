<?php
require_once '../config/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qr_token = htmlspecialchars($_POST['qr_token']);
    $stmt = $pdo->prepare("SELECT u.id, u.member_code, u.full_name, u.status as user_status, s.end_date FROM users u JOIN member_subscriptions s ON u.id = s.user_id WHERE s.qr_token = ? AND s.payment_status = 'paid'");
    $stmt->execute([$qr_token]);
    $member = $stmt->fetch();
    
    if (!$member) jsonResponse("error", "Invalid or unpaid QR token.", null);
    if ($member['user_status'] === 'frozen' || $member['user_status'] === 'expired' || strtotime($member['end_date']) < time()) {
        jsonResponse("error", "DENIED_EXPIRED", ["full_name" => $member['full_name'], "member_code" => $member['member_code'], "note" => "Subscription expired or account frozen."]);
    }
    
    $stmt = $pdo->prepare("SELECT id, check_in_time FROM attendance_logs WHERE user_id = ? AND status = 'inside' ORDER BY id DESC LIMIT 1");
    $stmt->execute([$member['id']]);
    $active_log = $stmt->fetch();
    
    if ($active_log) {
        $mins_inside = (time() - strtotime($active_log['check_in_time'])) / 60;
        if ($mins_inside < 10) {
            jsonResponse("error", "PASSBACK_ALERT", ["full_name" => $member['full_name'], "member_code" => $member['member_code'], "note" => "Duplicate scan within 10 minutes."]);
        } else if ($mins_inside > 240) {
            $pdo->prepare("UPDATE attendance_logs SET check_out_time = NOW(), status = 'completed', verification_status = 'OVERSTAY_FLAGGED', verification_note = 'Auto-closed after 4+ hours' WHERE id = ?")->execute([$active_log['id']]);
            jsonResponse("success", "VERIFIED_OK (Checkout after Overstay)", ["full_name" => $member['full_name'], "member_code" => $member['member_code'], "note" => "Checked out. Session flagged for overstay (>4 hrs)."]);
        } else {
            $pdo->prepare("UPDATE attendance_logs SET check_out_time = NOW(), status = 'completed' WHERE id = ?")->execute([$active_log['id']]);
            jsonResponse("success", "VERIFIED_OK (Checkout)", ["full_name" => $member['full_name'], "member_code" => $member['member_code'], "note" => "Checked out successfully."]);
        }
    } else {
        $pdo->prepare("INSERT INTO attendance_logs (user_id, member_code, check_in_time, check_in_method, verification_status, verification_note, status) VALUES (?, ?, NOW(), 'QR_Scan', 'VERIFIED_OK', 'Valid entry', 'inside')")->execute([$member['id'], $member['member_code']]);
        jsonResponse("success", "VERIFIED_OK", ["full_name" => $member['full_name'], "member_code" => $member['member_code'], "note" => "Checked in successfully."]);
    }
}
?>