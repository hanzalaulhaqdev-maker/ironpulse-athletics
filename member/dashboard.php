<?php 
require_once '../config/db.php'; 
requireAuth('member');
$uid = $_SESSION['user_id'];

// Fetch member data with safe NULL handling for trainer
$stmt = $pdo->prepare("SELECT u.*, s.qr_token, s.end_date, s.start_date, p.name as program_name, t.full_name as trainer_name 
                       FROM users u 
                       LEFT JOIN member_subscriptions s ON u.id = s.user_id 
                       LEFT JOIN training_programs p ON s.program_id = p.id 
                       LEFT JOIN trainers t ON s.trainer_id = t.id 
                       WHERE u.id = ?");
$stmt->execute([$uid]);
$member = $stmt->fetch();

$daysLeft = floor((strtotime($member['end_date']) - time()) / (60 * 60 * 24));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Member Dashboard - IRONPULSE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
</head>
<body class="bg-obsidian"> <!-- FIXED: Changed from bg-light to bg-obsidian -->
    
    <!-- DARK NAVBAR -->
    <nav class="navbar navbar-dark glass-nav fixed-top">
        <div class="container">
            <a class="navbar-brand brand-font text-volt fs-3" href="../index.php">IRONPULSE</a>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white d-none d-md-block small ls-1">WELCOME, <?= htmlspecialchars(strtoupper($member['full_name'])) ?></span>
                <a href="../logout.php" class="btn btn-outline-light btn-sm px-3 ls-1">LOGOUT</a>
            </div>
        </div>
    </nav>

    <div class="container py-5 mt-5">
        <div class="row g-4">
            
            <!-- LEFT COLUMN: VIP PASS -->
            <div class="col-lg-5">
                <div class="vip-pass p-5 text-center h-100 d-flex flex-column justify-content-center">
                    <h3 class="brand-font text-volt mb-1 fs-2">IRONPULSE</h3>
                    <p class="text-secondary small mb-4 ls-1 text-uppercase">Digital VIP Membership Pass</p>
                    
                    <div id="qrcode" class="d-flex justify-content-center mb-4 bg-white p-3 rounded-0 d-inline-block mx-auto shadow-lg"></div>
                    
                    <h4 class="mb-1 brand-font fs-4"><?= htmlspecialchars($member['full_name']) ?></h4>
                    <p class="text-volt fw-bold mb-4 ls-1"><?= htmlspecialchars($member['member_code']) ?></p>
                    
                    <div class="text-start bg-charcoal border border-secondary p-3 rounded-0 mb-4 small w-100">
                        <div class="d-flex justify-content-between mb-2 border-bottom border-secondary pb-2">
                            <span class="text-light-muted">PROGRAM</span> 
                            <span class="text-white fw-bold"><?= htmlspecialchars($member['program_name'] ?? 'NONE') ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 border-bottom border-secondary pb-2">
                            <span class="text-light-muted">TRAINER</span> 
                            <span class="text-white fw-bold"><?= htmlspecialchars($member['trainer_name'] ?? 'NOT ASSIGNED') ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-light-muted">VALID UNTIL</span> 
                            <span class="text-white fw-bold"><?= date('M d, Y', strtotime($member['end_date'])) ?></span>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 mt-auto">
                        <a href="../scanner.php" class="btn btn-volt py-3 ls-1 fw-bold">TEST SCAN AT TURNSTILE</a>
                        <button class="btn btn-outline-light py-2 ls-1" onclick="window.print()"><i class="bi bi-printer me-2"></i>PRINT PASS</button>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: STATS & HISTORY -->
            <div class="col-lg-7">
                
                <!-- MEMBERSHIP HEALTH CARD -->
                <div class="card border-0 shadow-sm mb-4 bg-charcoal border-secondary rounded-0">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="brand-font mb-0 fs-4">MEMBERSHIP HEALTH</h5>
                            <span class="badge <?= $daysLeft < 5 ? 'bg-danger' : 'bg-volt text-obsidian' ?> ls-1 px-3 py-2">
                                <?= $daysLeft > 0 ? "$daysLeft DAYS LEFT" : "EXPIRED" ?>
                            </span>
                        </div>
                        
                        <div class="progress mb-3 rounded-0" style="height: 8px; background: rgba(255,255,255,0.1);">
                            <div class="progress-bar <?= $daysLeft < 5 ? 'bg-danger' : 'bg-volt' ?>" 
                                 role="progressbar" 
                                 style="width: <?= max(0, min(100, ($daysLeft/30)*100)) ?>%"></div>
                        </div>
                        
                        <?php if($daysLeft < 5 && $daysLeft >= 0): ?>
                            <div class="alert alert-warning border-0 rounded-0 bg-charcoal text-warning small mb-0">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>Your membership expires soon. <a href="../membership.php" class="alert-link text-warning fw-bold">RENEW NOW</a>
                            </div>
                        <?php elseif($daysLeft < 0): ?>
                            <div class="alert alert-danger border-0 rounded-0 bg-charcoal text-danger small mb-0">
                                <i class="bi bi-x-circle-fill me-2"></i>Your membership has expired. <a href="../membership.php" class="alert-link text-danger fw-bold">REACTIVATE ACCOUNT</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- RECENT ATTENDANCE CARD -->
                <div class="card border-0 shadow-sm bg-charcoal border-secondary rounded-0">
                    <div class="card-body p-4">
                        <h5 class="brand-font mb-4 fs-4">RECENT ATTENDANCE</h5>
                        <div class="table-responsive">
                            <table class="table table-borderless text-white align-middle mb-0">
                                <thead>
                                    <tr class="border-bottom border-secondary">
                                        <th class="pb-3 ps-0 brand-font small ls-1 text-light-muted">DATE</th>
                                        <th class="pb-3 brand-font small ls-1 text-light-muted">STATUS</th>
                                        <th class="pb-3 brand-font small ls-1 text-light-muted text-end">DURATION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $logs = $pdo->prepare("SELECT check_in_time, check_out_time, verification_status FROM attendance_logs WHERE user_id = ? ORDER BY check_in_time DESC LIMIT 5");
                                    $logs->execute([$uid]);
                                    $hasLogs = false;
                                    
                                    while($log = $logs->fetch()):
                                        $hasLogs = true;
                                        $statusClass = $log['verification_status'] === 'VERIFIED_OK' ? 'badge-verified' : 'badge-denied';
                                        $duration = $log['check_out_time'] 
                                            ? round((strtotime($log['check_out_time']) - strtotime($log['check_in_time']))/60) . ' MINS' 
                                            : '<span class="text-volt blink">IN PROGRESS...</span>';
                                    ?>
                                    <tr class="border-bottom border-secondary">
                                        <td class="py-3 ps-0 fw-bold"><?= date('M d, H:i', strtotime($log['check_in_time'])) ?></td>
                                        <td class="py-3"><span class="badge <?= $statusClass ?> ls-1"><?= str_replace('_', ' ', $log['verification_status']) ?></span></td>
                                        <td class="py-3 text-end small text-light-muted"><?= $duration ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                    
                                    <?php if(!$hasLogs): ?>
                                    <tr>
                                        <td colspan="3" class="py-5 text-center text-light-muted">
                                            <i class="bi bi-calendar-x display-6 d-block mb-2"></i>
                                            No attendance records yet. Visit the gym to start tracking!
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script>
        // Generate QR Code safely
        const qrToken = "<?= addslashes($member['qr_token'] ?? '') ?>";
        if(qrToken) {
            new QRCode(document.getElementById("qrcode"), { 
                text: qrToken, 
                width: 150, 
                height: 150,
                colorDark : "#0A0B0E",
                colorLight : "#ffffff",
                correctLevel : QRCode.CorrectLevel.H
            });
        }
    </script>
    
    <style>
        .ls-1 { letter-spacing: 0.1em; }
        .blink { animation: blinker 1.5s linear infinite; }
        @keyframes blinker { 50% { opacity: 0; } }
        
        /* Force dark table overrides */
        .table { --bs-table-bg: transparent !important; --bs-table-color: #F8F9FA !important; }
    </style>
</body>
</html>
