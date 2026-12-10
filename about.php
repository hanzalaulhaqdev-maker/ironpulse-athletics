<?php 
require_once 'config/db.php';
$pageTitle = "Our Story & Elite Team | IRONPULSE ATHLETICS";
$pageDesc = "Forging legacies through iron, sweat, and unwavering discipline. Meet the trainers who will push you beyond your limits.";
require_once 'includes/header.php'; 

$trainers = $pdo->query("SELECT * FROM trainers WHERE status='active' ORDER BY rating DESC")->fetchAll();

// Sample transformations data (Replace with DB table later)
$transformations = [
    ['name' => 'Ahmed K.', 'program' => 'Semi-Personal Training', 'loss' => '-18kg in 4 months', 'before' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=400&auto=format&fit=crop', 'after' => 'https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?q=80&w=400&auto=format&fit=crop'],
    ['name' => 'Fatima R.', 'program' => '1-on-1 Personal Trainer', 'loss' => '+12kg Muscle in 6 months', 'before' => 'https://images.unsplash.com/photo-1518310383802-640c2de311b2?q=80&w=400&auto=format&fit=crop', 'after' => 'https://images.unsplash.com/photo-1574680096145-d05b474e2155?q=80&w=400&auto=format&fit=crop'],
    ['name' => 'Bilal S.', 'program' => 'Strength Foundations', 'loss' => 'Deadlift: 80kg → 180kg', 'before' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=400&auto=format&fit=crop', 'after' => 'https://images.unsplash.com/photo-1534367507873-d2d7e24c797f?q=80&w=400&auto=format&fit=crop']
];
?>

<!-- HERO STORY SECTION -->
<section class="py-5 bg-charcoal position-relative overflow-hidden">
    <div class="container py-4 position-relative z-2">
        <div class="row align-items-center mb-5">
            <div class="col-lg-7" data-aos="fade-right">
                <span class="badge bg-volt text-obsidian mb-3 px-3 py-2">EST. 2024 • LAHORE</span>
                <h1 class="display-3 fw-bold mb-4">FORGED IN <span class="text-volt">IRON</span>,<br>BUILT ON <span class="text-volt">DISCIPLINE</span></h1>
                <p class="lead text-light-muted mb-4">IRONPULSE ATHLETICS was born from a simple truth: most gyms sell memberships, but we forge legacies. In a city saturated with mediocre fitness centers, we carved out a sanctuary for those who refuse to settle. This isn't just a place to lift weights—it's a cathedral of human potential where every rep, every drop of sweat, and every moment of discomfort is a step toward becoming unstoppable.</p>
                <p class="text-light-muted mb-4">Founded by elite athletes and strength coaches who were tired of commercial gym compromises, we invested in what truly matters: world-class Eleiko platforms, Hammer Strength plate-loaded machines, and a team of NASM-certified trainers who treat your goals as sacred. Our 15,000 sq ft facility features fully partitioned ladies' wings, recovery suites with infrared saunas, and an atmosphere that demands excellence.</p>
                <div class="d-flex gap-4 flex-wrap mt-4">
                    <div class="text-center"><h3 class="brand-font text-volt mb-0 display-6">500+</h3><small class="text-light-muted text-uppercase ls-1">Active Members</small></div>
                    <div class="text-center"><h3 class="brand-font text-volt mb-0 display-6">4.9/5</h3><small class="text-light-muted text-uppercase ls-1">Member Rating</small></div>
                    <div class="text-center"><h3 class="brand-font text-volt mb-0 display-6">15K+</h3><small class="text-light-muted text-uppercase ls-1">Sq Ft Facility</small></div>
                    <div class="text-center"><h3 class="brand-font text-volt mb-0 display-6">12</h3><small class="text-light-muted text-uppercase ls-1">Elite Trainers</small></div>
                </div>
            </div>
            <div class="col-lg-5" data-aos="fade-left">
                <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=800&auto=format&fit=crop" alt="Gym Interior" class="w-100 border border-secondary rounded-0 shadow-lg">
            </div>
        </div>
    </div>
</section>

<!-- TRANSFORMATIONS SECTION -->
<section class="py-5 bg-obsidian">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge bg-volt text-obsidian mb-3 px-3 py-2">REAL RESULTS</span>
            <h2 class="brand-font display-5 mb-3">TRANSFORMATIONS THAT <span class="text-volt">SPEAK</span></h2>
            <p class="text-light-muted mx-auto" style="max-width:600px;">These aren't stock photos. These are real members who trusted the process, embraced the grind, and rewrote their stories inside our walls.</p>
        </div>
        
        <div class="row g-4">
            <?php foreach($transformations as $i => $t): ?>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= ($i+1)*100 ?>">
                <div class="transformation-card border border-secondary rounded-0 bg-charcoal overflow-hidden h-100">
                    <div class="row g-0 h-100">
                        <div class="col-6 position-relative">
                            <img src="<?= $t['before'] ?>" alt="Before" class="w-100 h-100 object-fit-cover opacity-75">
                            <span class="position-absolute top-0 start-0 m-2 badge bg-dark border border-secondary text-white small">BEFORE</span>
                        </div>
                        <div class="col-6 position-relative">
                            <img src="<?= $t['after'] ?>" alt="After" class="w-100 h-100 object-fit-cover">
                            <span class="position-absolute top-0 end-0 m-2 badge bg-volt text-obsidian small fw-bold">AFTER</span>
                        </div>
                    </div>
                    <div class="p-3 border-top border-secondary">
                        <h5 class="brand-font mb-1"><?= htmlspecialchars($t['name']) ?></h5>
                        <p class="text-volt small mb-1"><?= htmlspecialchars($t['program']) ?></p>
                        <p class="text-light-muted small mb-0"><i class="bi bi-trophy-fill text-volt me-1"></i><?= htmlspecialchars($t['loss']) ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- TRAINERS SECTION -->
<section class="py-5 bg-charcoal">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge bg-volt text-obsidian mb-3 px-3 py-2">ELITE COACHING STAFF</span>
            <h2 class="brand-font display-5 mb-3">MEET YOUR <span class="text-volt">TRAINERS</span></h2>
            <p class="text-light-muted mx-auto" style="max-width:600px;">Certified. Experienced. Obsessed with your progress. Our trainers don't just count reps—they architect transformations.</p>
        </div>
        
        <div class="row g-4">
            <?php if(!empty($trainers)): ?>
                <?php foreach($trainers as $i => $t): ?>
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?= ($i+1)*100 ?>">
                    <div class="trainer-card h-100 p-4 border border-secondary rounded-0 bg-obsidian d-flex flex-column">
                        <div class="mb-3 overflow-hidden rounded-0 position-relative" style="height:280px;">
                        <img src="assets/images/trainers/<?= $t['id'] ?>.jpg" 
     onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($t['full_name']) ?>&background=C8F526&color=0A0B0E&size=280'"
     alt="<?= htmlspecialchars($t['full_name']) ?>" class="w-100 h-100 object-fit-cover">
                            <div class="position-absolute bottom-0 start-0 w-100 p-2 bg-gradient-to-t from-black">
                                <span class="badge bg-volt text-obsidian small"><?= number_format($t['rating'], 1) ?> ★</span>
                            </div>
                        </div>
                        <h4 class="brand-font mb-1"><?= htmlspecialchars($t['full_name']) ?></h4>
                        <p class="text-volt small mb-2"><?= htmlspecialchars($t['specialty']) ?></p>
                        <p class="text-light-muted small mb-3 flex-grow-1"><?= $t['experience_years'] ?> years transforming lives through evidence-based training and relentless accountability.</p>
                        <div class="mb-3">
                            <span class="badge bg-dark border border-secondary text-light-muted me-1 mb-1 small">NASM-CPT</span>
                            <span class="badge bg-dark border border-secondary text-light-muted mb-1 small">CrossFit L2</span>
                        </div>
                        <a href="membership.php?trainer=<?= $t['id'] ?>" class="btn btn-volt w-100 py-2 small mt-auto">BOOK SESSION</a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-light-muted py-5 border border-secondary rounded-0 bg-obsidian">
                    <i class="bi bi-person-x display-4 mb-3 d-block"></i>
                    <p>No active trainers found. Add trainers via Admin Panel → Trainers & Schedule.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<style>
.trainer-card, .transformation-card { transition: border-color 0.3s ease, transform 0.3s ease; }
.trainer-card:hover, .transformation-card:hover { border-color: var(--volt-lime); transform: translateY(-5px); }
.object-fit-cover { object-fit: cover; }
.ls-1 { letter-spacing: 0.1em; }
.bg-gradient-to-t { background: linear-gradient(to top, rgba(0,0,0,0.8), transparent); }
/* FORCE BLACK TEXT ON VOLT-LIME BACKGROUNDS */
.bg-volt, 
.btn-volt, 
.badge.bg-volt,
.timing-green,
.quiz-step .btn-volt {
    color: var(--obsidian) !important;
}

/* Ensure child elements also inherit black text */
.bg-volt *, 
.btn-volt *, 
.badge.bg-volt * {
    color: var(--obsidian) !important;
}

/* Fix for any inline styles or Bootstrap overrides */
.bg-volt.text-volt,
.btn-volt.text-volt {
    color: var(--obsidian) !important;
}
</style>

<?php require_once 'includes/footer.php'; ?>