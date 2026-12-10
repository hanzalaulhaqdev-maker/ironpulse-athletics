<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Turnstile QR Scanner - IRONPULSE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
</head>
<body class="bg-obsidian text-white min-vh-100 d-flex flex-column">
    <nav class="navbar navbar-dark bg-obsidian border-bottom border-secondary">
        <div class="container">
            <a class="navbar-brand brand-font text-volt" href="index.php">IRONPULSE <span class="text-white">TURNSTILE</span></a>
            <a href="login.php" class="btn btn-outline-light btn-sm">Staff Login</a>
        </div>
    </nav>
    <div class="container flex-grow-1 d-flex align-items-center justify-content-center py-5">
        <div class="row w-100">
            <div class="col-md-6 mb-4">
                <div class="card bg-dark border-secondary p-3 h-100">
                    <h4 class="brand-font mb-3">Live Webcam Scanner</h4>
                    <div id="reader" class="rounded overflow-hidden bg-black"></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card bg-dark border-secondary p-4 h-100">
                    <h4 class="brand-font mb-3">Manual / Demo Scan</h4>
                    <div class="mb-3">
                        <label class="form-label">QR Token or Member Code</label>
                        <input type="text" id="scanInput" class="form-control bg-dark text-white border-secondary" placeholder="e.g., qr_84920_1">
                    </div>
                    <button id="simulateScan" class="btn btn-volt w-100 mb-3">VERIFY & LOG ENTRY</button>
                    <div id="scannerResult"></div>
                    <hr class="border-secondary">
                    <h6 class="text-secondary mb-2">Quick Test Passes</h6>
                    <div class="d-flex gap-2 flex-wrap">
                        <button class="btn btn-sm btn-outline-light" onclick="$('#scanInput').val('qr_84920_1')">Active (IP-84920)</button>
                        <button class="btn btn-sm btn-outline-danger" onclick="$('#scanInput').val('qr_84922_1')">Expired (IP-84922)</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="assets/js/app.js"></script>
    <script>
        const html5QrCode = new Html5Qrcode("reader");
        html5QrCode.start({ facingMode: "environment" }, { fps: 10, qrbox: { width: 250, height: 250 } },
            (decodedText) => {
                $('#scanInput').val(decodedText);
                $('#simulateScan').click();
                html5QrCode.pause();
            },
            (errorMessage) => {}
        ).catch(err => {
            $('#reader').html('<p class="text-center text-secondary p-5">Camera access denied. Use manual input.</p>');
        });
    </script>
</body>
</html>