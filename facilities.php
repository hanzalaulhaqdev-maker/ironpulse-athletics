<?php 
require_once 'config/db.php';
$pageTitle = "Facilities & Equipment | IRONPULSE ATHLETICS";
$pageDesc = "Explore our 15,000 sq ft facility. World-class Eleiko platforms, Hammer Strength machines, recovery suites, and dedicated zones.";
require_once 'includes/header.php'; 

// Zone data (replace with DB table later)
$zones = [
    [
        'name' => 'Strength & Power',
        'tag' => 'OLYMPIC LIFTING',
        'image' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?q=80&w=800&auto=format&fit=crop',
        'description' => 'Competition-grade lifting platform with calibrated Eleiko bumper plates, IWF-certified bars, and dedicated squat racks.',
        'equipment' => ['Eleiko Olympic Platforms (x4)', 'IWF Bars (20kg/15kg)', 'Bumper Plates (5-25kg)', 'Squat Racks (x6)', 'Deadlift Platforms (x3)'],
        'peakHours' => 'Mon/Wed/Fri 6-8 PM',
        'capacity' => '12 athletes max'
    ],
    [
        'name' => 'Hypertrophy Zone',
        'tag' => 'PLATE-LOADED',
        'image' => 'https://images.unsplash.com/photo-1534367507873-d2d7e24c797f?q=80&w=800&auto=format&fit=crop',
        'description' => 'Hammer Strength plate-loaded machines targeting every muscle group with biomechanically optimized movement paths.',
        'equipment' => ['Hammer Strength Incline Press', 'Leg Press (45°)', 'Lat Pulldown', 'Seated Row', 'Chest Press', 'Shoulder Press'],
        'peakHours' => 'Tue/Thu 5-7 PM',
        'capacity' => '8 athletes max'
    ],
    [
        'name' => 'Conditioning & HIIT',
        'tag' => 'CARDIO BLAST',
        'image' => 'https://images.unsplash.com/photo-1599058945522-28d584b6f0ff?q=80&w=800&auto=format&fit=crop',
        'description' => 'High-intensity conditioning area featuring Assault AirBikes, Concept2 rowers, and ski ergs for metabolic training.',
        'equipment' => ['Assault AirBike (x6)', 'Concept2 Rowers (x4)', 'Ski Erg (x2)', 'Battle Ropes (x3)', 'Plyo Boxes'],
        'peakHours' => 'Mon-Fri 7-9 AM',
        'capacity' => '15 athletes max'
    ],
    [
        'name' => 'Functional Rig',
        'tag' => 'ATHLETIC MOBILITY',
        'image' => 'https://images.unsplash.com/photo-1790094180995-2b95b0680009?q=80&w=687&auto=format&fit=crop',
        'description' => 'Dual adjustable cable system and functional rig for sport-specific movement patterns and rehabilitation work.',
        'equipment' => ['Dual Cable Crossover', 'Functional Rig (20ft)', 'TRX Stations (x4)', 'Kettlebell Rack (8-32kg)', 'Medicine Balls'],
        'peakHours' => 'Wed/Sat 10AM-12PM',
        'capacity' => '10 athletes max'
    ],
    [
        'name' => 'Free Weights',
        'tag' => 'DUMBBELL RACK',
        'image' => 'https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?q=80&w=800&auto=format&fit=crop',
        'description' => 'Custom urethane dumbbell rack from 5kg to 60kg with hex and round options, plus preacher and incline benches.',
        'equipment' => ['Urethane Dumbbells (5-60kg)', 'Hex Dumbbells (2.5-25kg)', 'Preacher Bench (x2)', 'Incline Bench (x3)', 'Flat Bench (x4)'],
        'peakHours' => 'Daily 4-7 PM',
        'capacity' => '20 athletes max'
    ],
    [
        'name' => 'Recovery Suite',
        'tag' => 'RESTORE & RECOVER',
        'image' => 'https://images.unsplash.com/photo-1544161515-4ab6ce6db874?q=80&w=800&auto=format&fit=crop',
        'description' => 'Dedicated recovery area with infrared sauna, cold plunge pool, and compression therapy for optimal restoration.',
        'equipment' => ['Infrared Sauna (4-person)', 'Cold Plunge Pool (8°C)', 'Compression Boots (x2)', 'Foam Roller Station', 'Stretching Mats'],
        'peakHours' => 'Post-workout peaks',
        'capacity' => '6 athletes max'
    ]
];
?>

<section class="py-5 bg-charcoal">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge bg-volt text-obsidian mb-3 px-3 py-2">15,000 SQ FT FACILITY</span>
            <h1 class="display-4 fw-bold mb-3">OUR <span class="text-volt">ARSENAL</span></h1>
            <p class="lead text-light-muted mx-auto" style="max-width: 700px;">World-class equipment across six specialized zones. Every tool you need to forge your legacy under one roof.</p>
        </div>
        
        <div class="row g-4">
            <?php foreach($zones as $i => $z): ?>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="<?= ($i % 2) * 100 ?>">
                <div class="facility-card border border-secondary rounded-0 bg-obsidian overflow-hidden h-100">
                    <div class="row g-0 h-100">
                        <div class="col-md-5 position-relative">
                            <img src="<?= $z['image'] ?>" alt="<?= htmlspecialchars($z['name']) ?>" class="w-100 h-100 object-fit-cover">
                            <div class="position-absolute top-0 start-0 m-3">
                                <span class="badge bg-volt text-obsidian fw-bold ls-1"><?= $z['tag'] ?></span>
                            </div>
                        </div>
                        <div class="col-md-7 p-4 d-flex flex-column">
                            <h3 class="brand-font mb-2 fs-4"><?= htmlspecialchars($z['name']) ?></h3>
                            <p class="text-light-muted small mb-3 flex-grow-1"><?= htmlspecialchars($z['description']) ?></p>
                            
                            <div class="mb-3">
                                <h5 class="brand-font fs-6 mb-2 text-volt">KEY EQUIPMENT</h5>
                                <ul class="list-unstyled small text-light-muted mb-0">
                                    <?php foreach($z['equipment'] as $eq): ?>
                                    <li class="mb-1"><i class="bi bi-check-lg text-volt me-2"></i><?= htmlspecialchars($eq) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            
                            <div class="d-flex justify-content-between small text-light-muted border-top border-secondary pt-3 mt-auto">
                                <span><i class="bi bi-clock text-volt me-1"></i> Peak: <?= $z['peakHours'] ?></span>
                                <span><i class="bi bi-people text-volt me-1"></i> <?= $z['capacity'] ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- VIRTUAL TOUR CTA -->
        <div class="mt-5 p-5 border border-volt rounded-0 bg-charcoal text-center" data-aos="fade-up">
            <h3 class="brand-font mb-3">EXPERIENCE IT IN PERSON</h3>
            <p class="text-light-muted mb-4">Photos don't do justice to the energy of our facility. Book a free tour and feel the difference.</p>
            <a href="contact.php" class="btn btn-volt btn-lg px-5 py-3 ls-1 fw-bold">BOOK FREE FACILITY TOUR</a>
        </div>
    </div>
</section>

<style>
.facility-card { transition: border-color 0.3s ease, transform 0.3s ease; }
.facility-card:hover { border-color: var(--volt-lime); transform: translateY(-3px); }
.object-fit-cover { object-fit: cover; }
.ls-1 { letter-spacing: 0.1em; }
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