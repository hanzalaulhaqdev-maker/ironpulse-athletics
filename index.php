<?php 
require_once 'config/db.php';
$pageTitle = "IRONPULSE ATHLETICS | Premium Gym & Smart QR Passes";
$pageDesc = "Join Lahore's premier fitness destination. Separate ladies' wing, expert trainers, and flexible membership plans starting at Rs. 400/day.";
require_once 'includes/header.php'; 

$insideCount = $pdo->query("SELECT COUNT(*) FROM attendance_logs WHERE status='inside'")->fetchColumn();
?>

<!-- Hero Section -->
<section class="hero-video-container">
    <video id="heroVideo" autoplay muted loop playsinline poster="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=1920&auto=format&fit=crop">
    <source src="assets/video/gym-hero.mp4" type="video/mp4">
        <source src="https://assets.mixkit.co/videos/preview/mixkit-man-working-out-with-a-jump-rope-in-the-gym-43896-large.mp4" type="video/mp4">
    </video>
    <div class="hero-overlay"></div>
    <div class="container-fluid px-md-5 position-relative z-2">
        <div class="row align-items-center">
            <div class="col-lg-8 offset-lg-1">
                <span class="badge bg-volt text-obsidian mb-4 live-badge" data-aos="fade-right" data-aos-delay="200">
                    <span class="live-dot"></span>
                    <span id="liveOccupancy"><?= $insideCount ?></span> ATHLETES INSIDE
                </span>
                <h1 class="display-2 fw-bold mb-4 text-white" data-aos="fade-up" data-aos-delay="300">
                    FORGE YOUR <br><span class="text-volt">LEGACY</span>
                </h1>
                <p class="lead mb-5 text-light opacity-75 w-75" data-aos="fade-up" data-aos-delay="400">
                    Premium equipment. Expert coaching. Unmatched atmosphere.
                </p>
                <div data-aos="fade-up" data-aos-delay="500" class="d-flex flex-wrap align-items-center gap-4">
                    <a href="/membership" class="btn btn-volt btn-lg px-5 py-3">BUILD YOUR PASS</a>
                    <a href="/ladies" class="btn btn-outline-light btn-lg px-4 py-3 d-flex align-items-center gap-2">
                        <i class="bi bi-shield-lock-fill"></i> Ladies' Wing
                    </a>
                    <button id="toggleMute" class="btn btn-outline-light rounded-circle d-flex align-items-center justify-content-center" style="width:50px;height:50px;">
                        <i class="bi bi-volume-mute-fill"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Teaser -->
<section class="py-5 bg-charcoal">
    <div class="container py-4">
        <div class="row g-4 text-center">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="p-4 h-100 shadow-sm border-0 rounded-0 teaser-card">
                    <i class="bi bi-qr-code-scan display-4 text-volt mb-3"></i>
                    <h4 class="brand-font mb-3">Smart QR Access</h4>
                    <p class="text-secondary small">Instant digital passes with real-time turnstile verification. No plastic cards, no waiting.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="p-4 h-100 shadow-sm border-0 rounded-0 teaser-card">
                    <i class="bi bi-person-hearts display-4 text-volt mb-3"></i>
                    <h4 class="brand-font mb-3">Private Ladies' Wing</h4>
                    <p class="text-secondary small">Dedicated timings, female-only trainers, and fully partitioned yoga studio for your comfort.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="p-4 h-100 shadow-sm border-0 rounded-0 teaser-card">
                    <i class="bi bi-graph-up-arrow display-4 text-volt mb-3"></i>
                    <h4 class="brand-font mb-3">Flexible Plans</h4>
                    <p class="text-secondary small">Daily passes to 1-on-1 personal training. Unlock massive savings with monthly memberships.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Links Grid -->
<section class="py-5 bg-obsidian text-white">
    <div class="container py-4">
        <h2 class="brand-font text-center mb-5" data-aos="fade-up">EXPLORE OUR <span class="text-volt">WORLD</span></h2>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <a href="/facilities" class="text-decoration-none text-white zone-card d-block h-100">
                    <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?q=80&w=600&auto=format&fit=crop" class="w-100" style="height:200px;object-fit:cover;" alt="Facilities">
                    <div class="p-3 bg-dark border border-secondary border-top-0">
                        <h5 class="brand-font mb-1">Facilities</h5>
                        <p class="small text-secondary mb-0">View our equipment & zones</p>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <a href="/schedule" class="text-decoration-none text-white zone-card d-block h-100">
                    <img src="https://images.unsplash.com/photo-1599058945522-28d584b6f0ff?q=80&w=600&auto=format&fit=crop" class="w-100" style="height:200px;object-fit:cover;" alt="Schedule">
                    <div class="p-3 bg-dark border border-secondary border-top-0">
                        <h5 class="brand-font mb-1">Class Schedule</h5>
                        <p class="small text-secondary mb-0">Book your next session</p>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <a href="/wellness" class="text-decoration-none text-white zone-card d-block h-100">
                    <img src="https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?q=80&w=600&auto=format&fit=crop" class="w-100" style="height:200px;object-fit:cover;" alt="Wellness">
                    <div class="p-3 bg-dark border border-secondary border-top-0">
                        <h5 class="brand-font mb-1">Wellness Tools</h5>
                        <p class="small text-secondary mb-0">BMI & Calorie Calculator</p>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
                <a href="/faq" class="text-decoration-none text-white zone-card d-block h-100">
                    <img src="https://images.unsplash.com/photo-1552674605-db6ffd4facb5?q=80&w=600&auto=format&fit=crop" class="w-100" style="height:200px;object-fit:cover;" alt="FAQ">
                    <div class="p-3 bg-dark border border-secondary border-top-0">
                        <h5 class="brand-font mb-1">FAQs</h5>
                        <p class="small text-secondary mb-0">Get instant answers</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    const video = $('#heroVideo')[0];
    if(video) {
        $('#toggleMute').on('click', function() {
            video.muted = !video.muted;
            $(this).html(video.muted ? '<i class="bi bi-volume-mute-fill"></i>' : '<i class="bi bi-volume-up-fill"></i>');
        });
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>