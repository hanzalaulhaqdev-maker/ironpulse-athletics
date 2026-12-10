<?php 
require_once 'config/db.php';
$pageTitle = "Ladies' Wing & Private Yoga | IRONPULSE ATHLETICS";
$pageDesc = "Dedicated timings, female-only trainers, and fully partitioned yoga studio. Your privacy and comfort are our priority.";
require_once 'includes/header.php'; 
?>

<!-- HERO SECTION -->
<section class="py-5 bg-charcoal position-relative overflow-hidden">
    <div class="container py-5 position-relative z-2 text-center">
        <span class="badge bg-volt text-obsidian mb-4 px-4 py-2 fs-6 fw-bold ls-1" data-aos="fade-down">WOMEN-ONLY SPACE</span>
        <h1 class="display-3 fw-bold mb-4" data-aos="fade-up">YOUR SANCTUARY,<br><span class="text-volt">YOUR RULES</span></h1>
        <p class="lead text-light-muted mx-auto mb-0" style="max-width: 700px;" data-aos="fade-up" data-aos-delay="100">
            Fully partitioned studio, female-only staff during ladies' hours, and zero-compromise privacy. Train with absolute confidence in a space designed exclusively for you.
        </p>
    </div>
</section>

<!-- TIMING TOGGLE SECTION -->
<section class="py-5 bg-obsidian position-relative">
    <!-- Subtle Background Texture -->
    <div class="position-absolute top-0 start-0 w-100 h-100 opacity-10" 
         style="background: url('https://images.unsplash.com/photo-1574680096145-d05b474e2155?q=80&w=1920&auto=format&fit=crop') center/cover no-repeat; pointer-events: none;">
    </div>
    
    <div class="container position-relative z-2">
        <div class="row justify-content-center">
            <div class="col-lg-10" data-aos="fade-up">
                <div class="border border-secondary rounded-0 bg-charcoal p-4 p-md-5 shadow-lg">
                    
                    <!-- BUTTONS WITH HARDCODED INLINE STYLES -->
                    <div class="d-flex justify-content-center gap-3 mb-4 flex-wrap">
                        <button class="btn timing-toggle active px-4 py-2 ls-1 fw-bold" id="btnAllTimings" 
                                style="color: #0A0B0E !important; background-color: #C8F526 !important; border: none !important;">
                            VIEW ALL TIMINGS
                        </button>
                        
                        <button class="btn timing-toggle px-4 py-2 ls-1" id="btnLadiesOnly" 
                                style="color: #F8F9FA !important; background: transparent !important; border: 1px solid rgba(255,255,255,0.3) !important;">
                            LADIES ONLY
                        </button>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-borderless table-dark mb-0 timing-table align-middle">
                            <thead>
                                <tr class="border-bottom border-secondary">
                                    <th class="pb-3 ps-0 brand-font fs-5 text-uppercase ls-1 col-day">DAY</th>
                                    <th class="pb-3 brand-font fs-5 text-uppercase ls-1 col-ladies">LADIES' EXCLUSIVE</th>
                                    <th class="pb-3 brand-font fs-5 text-uppercase ls-1 col-mixed">MIXED / OPEN</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-bottom border-secondary">
                                    <td class="py-4 ps-0 fw-bold text-white col-day">MON – FRI</td>
                                    
                                    <!-- ACTIVE TIMING: Bright Neon Green -->
                                    <td class="py-4 fw-bold col-ladies" 
                                        style="color: #C8F526 !important; text-shadow: 0 0 12px rgba(200, 245, 38, 0.8) !important; -webkit-text-stroke: 0.5px #0A0B0E !important;">
                                        5:00 PM – 9:00 PM
                                    </td>
                                    
                                    <!-- MIXED TIMING: Readable Light Gray -->
                                    <td class="py-4 col-mixed" style="color: rgba(248, 249, 250, 0.7) !important;">
                                        6:00 AM – 4:00 PM | 9:00–11:00 AM (Yoga)
                                    </td>
                                </tr>
                                
                                <tr class="border-bottom border-secondary">
                                    <td class="py-4 ps-0 fw-bold text-white col-day">SATURDAY</td>
                                    
                                    <!-- ACTIVE TIMING: Bright Neon Green -->
                                    <td class="py-4 fw-bold col-ladies" 
                                        style="color: #C8F526 !important; text-shadow: 0 0 12px rgba(200, 245, 38, 0.8) !important; -webkit-text-stroke: 0.5px #0A0B0E !important;">
                                        4:00 PM – 8:00 PM
                                    </td>
                                    
                                    <!-- MIXED TIMING: Readable Light Gray -->
                                    <td class="py-4 col-mixed" style="color: rgba(248, 249, 250, 0.7) !important;">
                                        7:00 AM – 3:00 PM | 10:00 AM–12:00 PM (Yoga)
                                    </td>
                                </tr>
                                
                                <tr>
                                    <td class="py-4 ps-0 fw-bold text-white col-day">SUNDAY</td>
                                    
                                    <!-- CLOSED STATUS: Visible Dim White -->
                                    <td class="py-4 col-ladies" style="color: rgba(248, 249, 250, 0.4) !important; font-weight: 500;">
                                        CLOSED
                                    </td>
                                    
                                    <!-- CLOSED STATUS: Visible Dim White -->
                                    <td class="py-4 col-mixed" style="color: rgba(248, 249, 250, 0.4) !important; font-weight: 500;">
                                        CLOSED
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PRIVACY GUARANTEES WITH IMAGES -->
<section class="py-5 bg-charcoal">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="privacy-card border border-secondary rounded-0 bg-obsidian h-100 overflow-hidden position-relative">
                    <img src="https://images.unsplash.com/photo-1599058945522-28d584b6f0ff?q=80&w=600&auto=format&fit=crop" 
                         alt="Partitioned Studio" class="w-100 h-100 object-fit-cover opacity-30 position-absolute top-0 start-0">
                    <div class="p-5 position-relative z-2 d-flex flex-column align-items-center text-center h-100">
                        <i class="bi bi-shield-lock-fill display-3 text-volt mb-4"></i>
                        <h4 class="brand-font mb-3 fs-4">FULLY PARTITIONED</h4>
                        <p class="text-light-muted small mb-0 mt-auto">Zero visibility from men's areas. Dedicated entrance, changing rooms, and restrooms exclusively for women.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="privacy-card border border-secondary rounded-0 bg-obsidian h-100 overflow-hidden position-relative">
                    <img src="https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?q=80&w=600&auto=format&fit=crop" 
                         alt="Female Trainer" class="w-100 h-100 object-fit-cover opacity-30 position-absolute top-0 start-0">
                    <div class="p-5 position-relative z-2 d-flex flex-column align-items-center text-center h-100">
                        <i class="bi bi-person-hearts display-3 text-volt mb-4"></i>
                        <h4 class="brand-font mb-3 fs-4">FEMALE-ONLY STAFF</h4>
                        <p class="text-light-muted small mb-0 mt-auto">Trainers, front desk, and cleaning crew are exclusively women during all ladies' exclusive hours.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="privacy-card border border-secondary rounded-0 bg-obsidian h-100 overflow-hidden position-relative">
                    <img src="https://images.unsplash.com/photo-1552674605-db6ffd4facb5?q=80&w=600&auto=format&fit=crop" 
                         alt="No Photography Policy" class="w-100 h-100 object-fit-cover opacity-30 position-absolute top-0 start-0">
                    <div class="p-5 position-relative z-2 d-flex flex-column align-items-center text-center h-100">
                        <i class="bi bi-camera-video-off display-3 text-volt mb-4"></i>
                        <h4 class="brand-font mb-3 fs-4">NO PHOTOGRAPHY</h4>
                        <p class="text-light-muted small mb-0 mt-auto">Strictly enforced policy. Your privacy is non-negotiable. Violations result in immediate membership termination.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MEMBERSHIP TIERS -->
<section class="py-5 bg-obsidian">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge bg-volt text-obsidian mb-3 px-3 py-2">EXCLUSIVE PLANS</span>
            <h2 class="brand-font display-5 mb-3">MEMBERSHIPS DESIGNED <span class="text-volt">FOR YOU</span></h2>
        </div>
        
        <div class="row g-4 justify-content-center">
            <!-- YOGA PASS -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="p-5 border border-secondary rounded-0 bg-charcoal h-100 d-flex flex-column position-relative">
                    <h4 class="brand-font mb-2 fs-4">LADIES' YOGA PASS</h4>
                    <h3 class="text-volt brand-font mb-4 display-6">RS. 4,500<span class="fs-6 text-light-muted">/MO</span></h3>
                    <ul class="list-unstyled text-light-muted small mb-5 flex-grow-1">
                        <li class="mb-3 d-flex align-items-start"><i class="bi bi-check-lg text-volt me-2 mt-1"></i> Unlimited yoga classes</li>
                        <li class="mb-3 d-flex align-items-start"><i class="bi bi-check-lg text-volt me-2 mt-1"></i> Ladies' hours only</li>
                        <li class="mb-3 d-flex align-items-start"><i class="bi bi-check-lg text-volt me-2 mt-1"></i> Complimentary mats & blocks</li>
                        <li class="mb-3 d-flex align-items-start"><i class="bi bi-check-lg text-volt me-2 mt-1"></i> Herbal tea post-class</li>
                    </ul>
                    <a href="membership.php?plan=yoga" class="btn btn-outline-light w-100 py-3 brand-font ls-1">SELECT PLAN</a>
                </div>
            </div>
            
            <!-- FULL ACCESS (POPULAR) -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="p-5 border border-volt rounded-0 bg-charcoal h-100 d-flex flex-column position-relative">
                    <span class="badge bg-volt text-obsidian position-absolute top-0 end-0 m-4 px-3 py-2 fw-bold ls-1">MOST POPULAR</span>
                    <h4 class="brand-font mb-2 fs-4">WOMEN'S FULL ACCESS</h4>
                    <h3 class="text-volt brand-font mb-4 display-6">RS. 7,500<span class="fs-6 text-light-muted">/MO</span></h3>
                    <ul class="list-unstyled text-light-muted small mb-5 flex-grow-1">
                        <li class="mb-3 d-flex align-items-start"><i class="bi bi-check-lg text-volt me-2 mt-1"></i> All ladies' hours access</li>
                        <li class="mb-3 d-flex align-items-start"><i class="bi bi-check-lg text-volt me-2 mt-1"></i> Mixed morning yoga included</li>
                        <li class="mb-3 d-flex align-items-start"><i class="bi bi-check-lg text-volt me-2 mt-1"></i> Recovery suite access</li>
                        <li class="mb-3 d-flex align-items-start"><i class="bi bi-check-lg text-volt me-2 mt-1"></i> 2 guest passes/month</li>
                    </ul>
                    <a href="membership.php?plan=full" class="btn btn-volt w-100 py-3 brand-font ls-1">SELECT PLAN</a>
                </div>
            </div>
            
            <!-- MOM & ME -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="p-5 border border-secondary rounded-0 bg-charcoal h-100 d-flex flex-column position-relative">
                    <h4 class="brand-font mb-2 fs-4">MOM & ME PACKAGE</h4>
                    <h3 class="text-volt brand-font mb-4 display-6">RS. 9,000<span class="fs-6 text-light-muted">/MO</span></h3>
                    <ul class="list-unstyled text-light-muted small mb-5 flex-grow-1">
                        <li class="mb-3 d-flex align-items-start"><i class="bi bi-check-lg text-volt me-2 mt-1"></i> Everything in Full Access</li>
                        <li class="mb-3 d-flex align-items-start"><i class="bi bi-check-lg text-volt me-2 mt-1"></i> Childcare corner (9AM-12PM)</li>
                        <li class="mb-3 d-flex align-items-start"><i class="bi bi-check-lg text-volt me-2 mt-1"></i> Prenatal/postnatal yoga</li>
                        <li class="mb-3 d-flex align-items-start"><i class="bi bi-check-lg text-volt me-2 mt-1"></i> Priority class booking</li>
                    </ul>
                    <a href="membership.php?plan=mom" class="btn btn-outline-light w-100 py-3 brand-font ls-1">SELECT PLAN</a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    // Updated JS to swap inline styles on toggle
    $('#btnAllTimings').click(function() {
        $(this).attr('style', 'color: #0A0B0E !important; background-color: #C8F526 !important; border: none !important;');
        $('#btnLadiesOnly').attr('style', 'color: #F8F9FA !important; background: transparent !important; border: 1px solid rgba(255,255,255,0.3) !important;');
        $('.timing-table').removeClass('ladies-only-view');
    });

    $('#btnLadiesOnly').click(function() {
        $(this).attr('style', 'color: #0A0B0E !important; background-color: #C8F526 !important; border: none !important;');
        $('#btnAllTimings').attr('style', 'color: #F8F9FA !important; background: transparent !important; border: 1px solid rgba(255,255,255,0.3) !important;');
        $('.timing-table').addClass('ladies-only-view');
    });
});
</script>

<style>
.ls-1 { letter-spacing: 0.1em; }
.object-fit-cover { object-fit: cover; }

/* BOOTSTRAP TABLE OVERRIDES */
.table-dark {
    --bs-table-bg: transparent !important;
    --bs-table-color: #F8F9FA !important;
    --bs-table-border-color: rgba(255,255,255,0.1) !important;
}

/* PRIVACY CARD IMAGE OVERLAY EFFECTS */
.privacy-card img {
    transition: opacity 0.4s ease, transform 0.6s ease;
}
.privacy-card:hover img {
    opacity: 0.5 !important;
    transform: scale(1.08);
}

/* TABLE TOGGLE LOGIC (CSS-BASED) */
.ladies-only-view .col-mixed { display: none !important; }
.ladies-only-view .col-day { width: 30% !important; }
.ladies-only-view .col-ladies { width: 70% !important; }

/* DEFAULT TABLE WIDTHS */
.col-day { width: 20% !important; }
.col-ladies { width: 40% !important; }
.col-mixed { width: 40% !important; }
</style>

<?php require_once 'includes/footer.php'; ?>