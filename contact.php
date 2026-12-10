<?php 
require_once 'config/db.php';
$pageTitle = "Contact Us | IRONPULSE ATHLETICS";
$pageDesc = "Get in touch with our team. Membership inquiries, ladies' wing info, or corporate partnerships. We respond within 2 hours.";
require_once 'includes/header.php'; 

$successMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $topic = $_POST['topic'] ?? '';
    $name = htmlspecialchars($_POST['full_name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars($_POST['phone'] ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');
    
    // Route email based on topic
    $adminEmail = match($topic) {
        'membership' => 'sales@ironpulse.pk',
        'ladies' => 'ladies@ironpulse.pk',
        'corporate' => 'partnerships@ironpulse.pk',
        default => 'support@ironpulse.pk'
    };

    // TODO: Integrate PHPMailer/SendGrid here for real auto-reply
    // For now, simulate success
    $successMsg = "Thanks $name! Your inquiry about '$topic' has been routed to our team. Check your email for a confirmation.";
}
?>

<section class="py-5 bg-charcoal">
    <div class="container py-4">
        <div class="row g-5">
            <!-- LEFT: CONTACT INFO ABOVE THE FOLD -->
            <div class="col-lg-5" data-aos="fade-right">
                <span class="badge bg-volt text-obsidian mb-3 px-3 py-2 ls-1">GET IN TOUCH</span>
                <h1 class="display-4 fw-bold mb-4">LET'S START YOUR <span class="text-volt">JOURNEY</span></h1>
                <p class="lead text-light-muted mb-5">Have questions? Our team is standing by. Choose your preferred channel below.</p>
                
                <div class="d-flex flex-column gap-3 mb-5">
                    <a href="https://wa.me/923001234567" target="_blank" class="d-flex align-items-center gap-3 text-decoration-none text-white p-3 border border-secondary rounded-0 bg-obsidian hover-volt-border">
                        <i class="bi bi-whatsapp display-5 text-volt"></i>
                        <div>
                            <h5 class="brand-font mb-0 fs-5">WhatsApp Chat</h5>
                            <small class="text-light-muted">Fastest response (Avg. 15 mins)</small>
                        </div>
                    </a>
                    <a href="tel:+923001234567" class="d-flex align-items-center gap-3 text-decoration-none text-white p-3 border border-secondary rounded-0 bg-obsidian hover-volt-border">
                        <i class="bi bi-telephone-fill display-5 text-volt"></i>
                        <div>
                            <h5 class="brand-font mb-0 fs-5">Call Front Desk</h5>
                            <small class="text-light-muted">Mon-Sat: 6AM - 10PM</small>
                        </div>
                    </a>
                    <div class="d-flex align-items-center gap-3 p-3 border border-secondary rounded-0 bg-obsidian">
                        <i class="bi bi-geo-alt-fill display-5 text-volt"></i>
                        <div>
                            <h5 class="brand-font mb-0 fs-5">Visit Us</h5>
                            <small class="text-light-muted">123 Main Boulevard, Gulberg III, Lahore</small>
                        </div>
                    </div>
                </div>

                <!-- RESPONSE PROMISE BADGE -->
                <div class="p-4 border border-volt rounded-0 bg-obsidian">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <i class="bi bi-clock-history text-volt fs-3"></i>
                        <h5 class="brand-font mb-0 fs-5 text-white ls-1">RESPONSE PROMISE</h5>
                    </div>
                    <p class="text-light-muted small mb-0">We guarantee a human response to all inquiries within <strong class="text-volt">2 business hours</strong>. Weekend queries answered by Monday 9 AM.</p>
                </div>
            </div>

            <!-- RIGHT: SMART FORM -->
            <div class="col-lg-7" data-aos="fade-left">
                <?php if($successMsg): ?>
                    <div class="alert alert-success border-0 rounded-0 bg-charcoal text-white mb-4">
                        <i class="bi bi-check-circle-fill me-2"></i> <?= $successMsg ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="p-4 border border-secondary rounded-0 bg-obsidian">
                    <h3 class="brand-font mb-4 fs-4 ls-1">SEND US A MESSAGE</h3>
                    
                    <div class="mb-3">
                        <label class="form-label text-light-muted small ls-1">INQUIRY TOPIC *</label>
                        <select name="topic" class="form-select bg-charcoal border-secondary text-white rounded-0" required>
                            <option value="">Select a topic...</option>
                            <option value="membership">Membership & Pricing</option>
                            <option value="ladies">Ladies' Wing & Yoga</option>
                            <option value="classes">Classes & Schedule</option>
                            <option value="corporate">Corporate Partnerships</option>
                            <option value="support">General Support</option>
                        </select>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-light-muted small ls-1">FULL NAME *</label>
                            <input type="text" name="full_name" class="form-control bg-charcoal border-secondary text-white rounded-0" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-light-muted small ls-1">EMAIL *</label>
                            <input type="email" name="email" class="form-control bg-charcoal border-secondary text-white rounded-0" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-light-muted small ls-1">PHONE NUMBER</label>
                        <input type="tel" name="phone" class="form-control bg-charcoal border-secondary text-white rounded-0" placeholder="e.g., 0300-1234567">
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-light-muted small ls-1">MESSAGE *</label>
                        <textarea name="message" rows="5" class="form-control bg-charcoal border-secondary text-white rounded-0" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-volt w-100 py-3 ls-1 fw-bold rounded-0">SEND INQUIRY</button>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
.hover-volt-border:hover { border-color: var(--volt-lime) !important; transition: border-color 0.3s ease; }
</style>

<?php require_once 'includes/footer.php'; ?>