<?php
// Default page metadata if not set by child page
$pageTitle = $pageTitle ?? "IRONPULSE ATHLETICS | Premium Fitness";
$pageDesc = $pageDesc ?? "Premium gym membership, smart QR passes, and expert coaching at IRONPULSE ATHLETICS. Forge your legacy today.";
$currentUrl = $_SERVER['REQUEST_URI'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDesc) ?>">
    
    <!-- Open Graph / Social Sharing -->
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDesc) ?>">
    <meta property="og:image" content="/assets/images/og-share.jpg">
    <meta property="og:type" content="website">

    <!-- CSS & Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    
    <!-- Global JS Libraries -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
</head>
<body class="d-flex flex-column min-vh-100 bg-obsidian">
    <!-- Toast Container -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 9999;"></div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark glass-nav fixed-top">
        <div class="container">
            <a class="navbar-brand brand-font text-volt fs-3" href="index.php">IRONPULSE</a>
            
            <!-- GLOBAL SEARCH TRIGGER -->
            <button class="btn btn-outline-light btn-sm rounded-0 ls-1 d-none d-lg-block me-3" id="globalSearchTrigger" style="min-width: 200px; text-align: left;">
                <i class="bi bi-search me-2"></i> Search... <kbd class="ms-auto bg-transparent border border-secondary text-light-muted small px-1">Ctrl+K</kbd>
            </button>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link <?= str_contains($currentUrl, 'about') ? 'active' : '' ?>" href="about.php">About & Trainers</a></li>
                    <li class="nav-item"><a class="nav-link <?= str_contains($currentUrl, 'ladies') ? 'active' : '' ?>" href="ladies.php">Ladies' Zone</a></li>
                    <li class="nav-item"><a class="nav-link <?= str_contains($currentUrl, 'facilities') ? 'active' : '' ?>" href="facilities.php">Facilities</a></li>
                    <li class="nav-item"><a class="nav-link <?= str_contains($currentUrl, 'membership') ? 'active' : '' ?>" href="membership.php">Membership</a></li>
                    <li class="nav-item"><a class="nav-link <?= str_contains($currentUrl, 'schedule') ? 'active' : '' ?>" href="schedule.php">Schedule</a></li>
                    <li class="nav-item"><a class="nav-link <?= str_contains($currentUrl, 'wellness') ? 'active' : '' ?>" href="wellness.php">Wellness Tools</a></li>
                    <li class="nav-item"><a class="nav-link <?= str_contains($currentUrl, 'contact') ? 'active' : '' ?>" href="contact.php">Contact</a></li>
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a href="login.php" class="btn btn-volt btn-sm px-4 rounded-0">MEMBER LOGIN</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

   <!-- Breadcrumbs (Dark Theme Version) -->
<?php 
$isHomePage = ($currentUrl === '/' || $currentUrl === '/ironpulse-athletics/' || str_ends_with($currentUrl, 'index.php'));
if (!$isHomePage): 
?>
    <div class="bg-charcoal border-bottom border-secondary py-3 mt-0" style="margin-top: 76px;">
        <div class="container">
            <?php include __DIR__ . '/breadcrumbs.php'; ?>
        </div>
    </div>
<?php endif; ?>

<!-- SEARCH MODAL -->
<div class="modal fade" id="searchModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-charcoal border-secondary rounded-0">
            <div class="modal-body p-0">
                <input type="text" id="globalSearchInput" class="form-control form-control-lg bg-obsidian border-0 text-white rounded-0 py-4 px-4 ls-1" placeholder="Search members, classes, FAQs, equipment..." autofocus>
                <div id="searchResults" class="p-3" style="max-height: 400px; overflow-y: auto;"></div>
            </div>
        </div>
    </div>
</div>

<script>
// Global Search Logic
document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        new bootstrap.Modal(document.getElementById('searchModal')).show();
        setTimeout(() => document.getElementById('globalSearchInput').focus(), 100);
    }
});

$('#globalSearchTrigger').click(() => new bootstrap.Modal(document.getElementById('searchModal')).show());

let searchTimeout;
$('#globalSearchInput').on('input', function() {
    clearTimeout(searchTimeout);
    const query = $(this).val();
    if(query.length < 2) { $('#searchResults').html(''); return; }
    
    searchTimeout = setTimeout(() => {
        $.get('api/global_search.php', { q: query }, function(res) {
            let html = '<div class="list-group list-group-flush bg-transparent">';
            if(res.status === 'success' && res.data.length > 0) {
                res.data.forEach(item => {
                    html += `<a href="${item.url}" class="list-group-item list-group-item-action bg-transparent text-white border-secondary py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge bg-secondary ls-1 small me-2">${item.type.toUpperCase()}</span>
                                <span class="fw-bold">${item.title}</span>
                            </div>
                            <small class="text-light-muted">${item.subtitle}</small>
                        </div>
                    </a>`;
                });
            } else {
                html += '<div class="text-center text-light-muted py-4">No results found.</div>';
            }
            html += '</div>';
            $('#searchResults').html(html);
        }, 'json');
    }, 300);
});
</script>