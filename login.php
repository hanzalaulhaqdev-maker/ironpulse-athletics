<?php session_start(); if(isset($_SESSION['user_id'])) { header("Location: " . ($_SESSION['role'] === 'admin' ? 'admin/dashboard.php' : 'member/dashboard.php')); exit; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - IRONPULSE ATHLETICS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-obsidian d-flex align-items-center min-vh-100">
    <!-- Toast Container -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 9999;"></div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card bg-dark text-white border-0 shadow-lg p-4">
                    <div class="text-center mb-4">
                        <h2 class="brand-font text-volt">IRONPULSE</h2>
                        <p class="text-secondary">Member & Admin Portal</p>
                    </div>
                    <form id="loginForm">
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control bg-dark text-white border-secondary" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control bg-dark text-white border-secondary" required>
                        </div>
                        <button type="submit" class="btn btn-volt w-100 py-2 mb-3" id="loginBtn">SECURE LOGIN</button>
                    </form>
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-secondary btn-sm" onclick="fillDemo('admin@ironpulse.com', 'password')">1-Click Demo: Admin</button>
                        <button class="btn btn-outline-secondary btn-sm" onclick="fillDemo('hamza@example.com', 'password')">1-Click Demo: Active Member</button>
                    </div>
                    <div class="text-center mt-4">
                        <a href="privacy.php" class="text-secondary small text-decoration-none">Privacy Policy</a> &bull; 
                        <a href="privacy.php" class="text-secondary small text-decoration-none">Terms of Service</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showToast(message, type = 'success') {
            const bg = type === 'success' ? 'bg-success' : 'bg-danger';
            const toastHtml = `<div class="toast align-items-center text-white ${bg} border-0"><div class="d-flex"><div class="toast-body">${message}</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div></div>`;
            const toastEl = document.createElement('div');
            toastEl.innerHTML = toastHtml;
            document.querySelector('.toast-container').appendChild(toastEl.firstElementChild);
            const toast = new bootstrap.Toast(toastEl.firstElementChild, { delay: 4000 });
            toast.show();
            setTimeout(() => toastEl.firstElementChild.remove(), 4500);
        }
        function fillDemo(email, pass) { $('input[name="email"]').val(email); $('input[name="password"]').val(pass); }
        
        $('#loginForm').on('submit', function(e) {
            e.preventDefault();
            const btn = $('#loginBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Authenticating...');
            $.post('api/auth.php', $(this).serialize(), function(res) {
                btn.prop('disabled', false).html('SECURE LOGIN');
                if(res.status === 'success') {
                    showToast('Login successful! Redirecting...', 'success');
                    setTimeout(() => window.location.href = res.data.role === 'admin' ? 'admin/dashboard.php' : 'member/dashboard.php', 1000);
                } else {
                    showToast(res.message || 'Invalid credentials', 'error');
                }
            }, 'json').fail(() => {
                btn.prop('disabled', false).html('SECURE LOGIN');
                showToast('Server connection failed', 'error');
            });
        });
    </script>
</body>
</html>