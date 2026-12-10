<?php
require_once '../config/db.php';
requireAuth('member');

$action = $_POST['action'] ?? '';
$user_id = $_SESSION['user_id'];

if ($action === 'extend_membership') {
    $days_to_add = (int)$_POST['days_to_add'];
    $amount_paid = (float)$_POST['amount_paid'];
    $payment_method = htmlspecialchars($_POST['payment_method']);
    $txn_ref = 'TXN-EXT-' . strtoupper(substr(md5(time()), 0, 8));
    
    // Get current subscription end date
    $stmt = $pdo->prepare("SELECT end_date, program_id FROM member_subscriptions WHERE user_id = ? ORDER BY id DESC LIMIT 1");
    $stmt->execute([$user_id]);
    $current_sub = $stmt->fetch();
    
    if (!$current_sub) {
        jsonResponse("error", "No active subscription found to extend.");
    }
    
    // Calculate new end date (extend from current end date, or today if expired)
    $base_date = strtotime($current_sub['end_date']) > time() ? $current_sub['end_date'] : date('Y-m-d');
    $new_end_date = date('Y-m-d', strtotime("$base_date +$days_to_add days"));
    
    try {
        $pdo->beginTransaction();
        
        // Insert new subscription record (or update existing, inserting is cleaner for ledger)
        $stmt = $pdo->prepare("INSERT INTO member_subscriptions (user_id, program_id, duration_days, start_date, end_date, total_amount, payment_method, transaction_ref, qr_token, payment_status) 
                               SELECT user_id, program_id, ?, ?, ?, ?, ?, CONCAT(qr_token, '_ext'), 'paid' 
                               FROM member_subscriptions WHERE user_id = ? ORDER BY id DESC LIMIT 1");
        $stmt->execute([$days_to_add, $base_date, $new_end_date, $amount_paid, $payment_method, $user_id]);
        
        // Ensure user status is active
        $pdo->prepare("UPDATE users SET status = 'active' WHERE id = ?")->execute([$user_id]);
        
        $pdo->commit();
        jsonResponse("success", "Membership extended successfully! New end date: $new_end_date", ["new_end_date" => $new_end_date]);
    } catch (Exception $e) {
        $pdo->rollBack();
        jsonResponse("error", "Failed to extend membership: " . $e->getMessage());
    }
}

jsonResponse("error", "Invalid action requested.");
?>