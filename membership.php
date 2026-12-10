<?php 
require_once 'config/db.php';
$pageTitle = "Membership Plans & Pricing | IRONPULSE ATHLETICS";
$pageDesc = "Flexible gym memberships starting at Rs. 400/day. Build your custom pass, compare plans, and start forging your legacy today.";
require_once 'includes/header.php'; 

$programs = $pdo->query("SELECT * FROM training_programs ORDER BY daily_rate_pkr ASC")->fetchAll();
$trainers = $pdo->query("SELECT * FROM trainers WHERE status='active'")->fetchAll();

// Safe testimonial fetch to prevent fatal errors if table is missing
try {
    $testimonials = $pdo->query("SELECT t.*, u.full_name, u.member_code FROM testimonials t JOIN users u ON t.user_id = u.id WHERE t.is_approved = 1 ORDER BY t.created_at DESC LIMIT 6")->fetchAll();
} catch(PDOException $e) {
    $testimonials = [];
}

$preselectedPlan = $_GET['plan'] ?? '';
?>

<!-- HERO SECTION WITH QUIZ -->
<section class="py-5 bg-charcoal position-relative overflow-hidden">
    <div class="container py-5 position-relative z-2 text-center">
        <span class="badge bg-volt text-obsidian mb-4 px-4 py-2 fs-6 fw-bold ls-1" data-aos="fade-down">FLEXIBLE MEMBERSHIPS</span>
        <h1 class="display-3 fw-bold mb-4" data-aos="fade-up">BUILD YOUR <span class="text-volt">PERFECT PASS</span></h1>
        <p class="lead text-light-muted mx-auto mb-5" style="max-width: 700px;" data-aos="fade-up" data-aos-delay="100">
            From daily drop-ins to elite 1-on-1 coaching. No contracts, no hidden fees. Just pure performance tailored to your goals.
        </p>
        
        <!-- HELP ME CHOOSE QUIZ -->
        <div class="mx-auto p-4 border border-secondary rounded-0 bg-obsidian" style="max-width: 600px;" data-aos="fade-up" data-aos-delay="200">
            <h4 class="brand-font mb-3 fs-5">NOT SURE WHICH PLAN? TAKE THE 30-SECOND QUIZ</h4>
            <div id="quizContainer">
                <div class="quiz-step active" data-step="1">
                    <p class="text-light-muted mb-3">What is your primary fitness goal?</p>
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-light quiz-answer" data-next="2" data-goal="general">General Fitness & Health</button>
                        <button class="btn btn-outline-light quiz-answer" data-next="2" data-goal="strength">Build Strength & Muscle</button>
                        <button class="btn btn-outline-light quiz-answer" data-next="2" data-goal="weightloss">Weight Loss & Conditioning</button>
                        <button class="btn btn-outline-light quiz-answer" data-next="2" data-goal="elite">Elite Performance / Competition</button>
                    </div>
                </div>
                <div class="quiz-step d-none" data-step="2">
                    <p class="text-light-muted mb-3">How often do you plan to train per week?</p>
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-light quiz-answer" data-next="3" data-freq="1-2">1-2 Days/Week</button>
                        <button class="btn btn-outline-light quiz-answer" data-next="3" data-freq="3-4">3-4 Days/Week</button>
                        <button class="btn btn-outline-light quiz-answer" data-next="3" data-freq="5+">5+ Days/Week</button>
                    </div>
                </div>
                <div class="quiz-step d-none" data-step="3">
                    <p class="text-light-muted mb-3">Do you prefer guided coaching or self-directed training?</p>
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-light quiz-answer" data-result="standard">Self-Directed / Independent</button>
                        <button class="btn btn-outline-light quiz-answer" data-result="group">Small Group / Community</button>
                        <button class="btn btn-outline-light quiz-answer" data-result="personal">1-on-1 Personal Coaching</button>
                    </div>
                </div>
                <div class="quiz-step d-none" data-step="result">
                    <p class="text-light-muted mb-3">We recommend:</p>
                    <h3 class="brand-font text-volt mb-3" id="quizRecommendation"></h3>
                    <p class="text-light-muted small mb-4" id="quizReason"></p>
                    <a href="#builder" class="btn btn-volt w-100 py-3 ls-1 fw-bold" onclick="scrollToBuilder()">BUILD THIS PLAN NOW</a>
                    <button class="btn btn-link text-light-muted mt-2 small" onclick="resetQuiz()">Retake Quiz</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PRICING COMPARISON MATRIX -->
<section class="py-5 bg-obsidian">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge bg-volt text-obsidian mb-3 px-3 py-2">COMPARE PLANS</span>
            <h2 class="brand-font display-5 mb-3">CHOOSE YOUR <span class="text-volt">WEAPON</span></h2>
        </div>
        
        <div class="table-responsive" data-aos="fade-up" data-aos-delay="100">
            <table class="table table-borderless table-dark text-white align-middle">
                <thead>
                    <tr class="border-bottom border-secondary">
                        <th class="pb-4 ps-0 brand-font fs-5">FEATURE</th>
                        <?php foreach($programs as $p): ?>
                        <th class="pb-4 text-center brand-font fs-5 <?= $p['is_popular'] ? 'text-volt' : '' ?>">
                            <?= htmlspecialchars($p['name']) ?>
                            <?php if($p['is_popular']): ?><br><span class="badge bg-volt text-obsidian small mt-1">POPULAR</span><?php endif; ?>
                        </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-bottom border-secondary">
                        <td class="py-4 ps-0 fw-bold">Daily Rate</td>
                        <?php foreach($programs as $p): ?><td class="py-4 text-center">Rs. <?= number_format($p['daily_rate_pkr']) ?></td><?php endforeach; ?>
                    </tr>
                    <tr class="border-bottom border-secondary">
                        <td class="py-4 ps-0 fw-bold">Monthly Rate</td>
                        <?php foreach($programs as $p): ?><td class="py-4 text-center text-volt fw-bold">Rs. <?= number_format($p['monthly_discounted_rate_pkr']) ?></td><?php endforeach; ?>
                    </tr>
                    <tr class="border-bottom border-secondary">
                        <td class="py-4 ps-0 fw-bold">Locker Access</td>
                        <?php foreach($programs as $p): ?><td class="py-4 text-center"><i class="bi bi-check-lg text-volt fs-4"></i></td><?php endforeach; ?>
                    </tr>
                    <tr>
                        <td class="py-4 ps-0"></td>
                        <?php foreach($programs as $p): ?>
                        <td class="py-4 text-center">
                            <a href="#builder?program=<?= $p['id'] ?>" class="btn <?= $p['is_popular'] ? 'btn-volt' : 'btn-outline-light' ?> btn-sm px-4 ls-1">SELECT</a>
                        </td>
                        <?php endforeach; ?>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- PASS BUILDER FORM (DARK THEME + AUTO-FILL LOGIC) -->
<section id="builder" class="py-5 bg-charcoal">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="border border-secondary rounded-0 bg-obsidian p-4 shadow-lg" data-aos="fade-up">
                    <h3 class="brand-font mb-4 text-volt fs-3">CUSTOM MEMBERSHIP BUILDER</h3>
                    
                    <form id="checkoutForm">
                        <div class="mb-4">
                            <label class="form-label fw-bold text-white">1. Choose Training Program</label>
                            <select class="form-select form-select-lg bg-charcoal border-secondary text-white" id="programSelect" name="program_id" required>
                                <option value="">Select a program...</option>
                                <?php foreach($programs as $p): ?>
                                    <option value="<?= $p['id'] ?>" 
                                            data-daily="<?= $p['daily_rate_pkr'] ?>" 
                                            data-monthly="<?= $p['monthly_discounted_rate_pkr'] ?>"
                                            <?= $preselectedPlan == $p['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($p['name']) ?> (Rs. <?= number_format($p['daily_rate_pkr']) ?>/day)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-4 d-none" id="trainerSelectContainer">
                            <label class="form-label fw-bold text-white">2. Select Your Trainer</label>
                            <select class="form-select bg-charcoal border-secondary text-white" name="trainer_id">
                                <option value="">No specific trainer required</option>
                                <?php foreach($trainers as $t): ?>
                                    <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['full_name']) ?> - <?= htmlspecialchars($t['specialty']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold text-white">3. Select Duration</label>
                            <div class="d-flex gap-2 flex-wrap mb-3">
                                <button type="button" class="btn btn-outline-light duration-pill" data-days="1">1 Day</button>
                                <button type="button" class="btn btn-outline-light duration-pill" data-days="7">7 Days</button>
                                <button type="button" class="btn btn-outline-light duration-pill" data-days="15">15 Days</button>
                                <button type="button" class="btn btn-outline-light duration-pill active bg-volt text-obsidian" data-days="30">30 Days (Best Value)</button>
                            </div>
                            <input type="number" class="form-control bg-charcoal border-secondary text-white" id="durationDays" name="duration_days" value="30" min="1" max="365">
                            <div class="discount-progress mt-2"><div class="discount-progress-bar" id="discountProgressBar" style="width: 100%"></div></div>
                            <div id="savingsBadge" class="alert alert-warning mt-3 py-2 d-none"></div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-charcoal border border-secondary rounded-0">
                            <span class="fw-bold fs-5 text-white">Total Estimated:</span>
                            <div class="text-end">
                                <span class="price-strike d-none" id="originalPrice"></span>
                                <span class="fw-bold fs-3 text-success" id="priceDisplay">Rs. 0</span>
                            </div>
                        </div>
                        <input type="hidden" name="total_amount" id="totalAmountInput" value="0">
                        
                        <div class="row g-3 mb-3">
                            <div class="col-md-6"><input type="text" class="form-control bg-charcoal border-secondary text-white" name="full_name" placeholder="Full Name" required></div>
                            <div class="col-md-6"><input type="email" class="form-control bg-charcoal border-secondary text-white" name="email" placeholder="Email Address" required></div>
                            <div class="col-md-6"><input type="tel" class="form-control bg-charcoal border-secondary text-white" name="phone" placeholder="Phone (e.g., 03001234567)" required></div>
                            <div class="col-md-6"><input type="password" class="form-control bg-charcoal border-secondary text-white" name="password" placeholder="Create Password" required></div>
                            <div class="col-12">
                                <select class="form-select bg-charcoal border-secondary text-white" name="payment_method" required>
                                    <option value="">Select Payment Method</option>
                                    <option value="EasyPaisa">EasyPaisa (Mobile Account + MPIN)</option>
                                    <option value="JazzCash">JazzCash (Mobile Account + MPIN)</option>
                                    <option value="SadaPay">SadaPay (Virtual Card)</option>
                                    <option value="Bank Card">Bank Card (Visa/Mastercard)</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-volt w-100 py-3 fs-5 ls-1 fw-bold" id="checkoutBtn">SECURE CHECKOUT & GENERATE PASS</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="py-5 bg-obsidian">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge bg-volt text-obsidian mb-3 px-3 py-2">MEMBER STORIES</span>
            <h2 class="brand-font display-5 mb-3">REAL RESULTS, <span class="text-volt">REAL PEOPLE</span></h2>
        </div>
        <div class="row g-4">
            <?php if(!empty($testimonials)): ?>
                <?php foreach(array_slice($testimonials, 0, 3) as $i => $t): ?>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= ($i+1)*100 ?>">
                    <div class="p-4 border border-secondary rounded-0 bg-charcoal h-100">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-volt text-obsidian rounded-circle d-flex align-items-center justify-content-center me-3" style="width:50px;height:50px;font-weight:700;">
                                <?= strtoupper(substr($t['full_name'], 0, 1)) ?>
                            </div>
                            <div>
                                <h5 class="brand-font mb-0 fs-6"><?= htmlspecialchars($t['full_name']) ?></h5>
                                <small class="text-light-muted"><?= htmlspecialchars($t['member_code']) ?></small>
                            </div>
                        </div>
                        <p class="text-light-muted small mb-3">"<?= htmlspecialchars($t['review_text']) ?>"</p>
                        <div class="text-volt small">
                            <?php for($s=0; $s<$t['rating']; $s++): ?><i class="bi bi-star-fill"></i><?php endfor; ?>
                            <?php for($s=$t['rating']; $s<5; $s++): ?><i class="bi bi-star"></i><?php endfor; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-light-muted py-5 border border-secondary rounded-0 bg-charcoal">
                    <p>No testimonials yet. Be the first to share your story!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- QR Pass Modal -->
<div class="modal fade" id="passModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="vip-pass p-4 text-center">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
                <h3 class="brand-font text-volt mb-1">IRONPULSE</h3>
                <p class="text-secondary small mb-4">DIGITAL VIP MEMBERSHIP PASS</p>
                <div id="qrcode" class="d-flex justify-content-center mb-3 bg-white p-2 rounded d-inline-block"></div>
                <h4 class="mb-1" id="passName">Member Name</h4>
                <p class="text-volt fw-bold mb-3" id="passCode">IP-XXXXX</p>
                <div class="text-start bg-dark bg-opacity-50 p-3 rounded mb-3 small">
                    <div class="d-flex justify-content-between mb-1"><span>Program:</span> <span class="text-white" id="passProgram">Standard</span></div>
                    <div class="d-flex justify-content-between"><span>Valid:</span> <span class="text-white" id="passDates">Dates</span></div>
                </div>
                <a href="scanner.php" class="btn btn-volt w-100">TEST SCAN AT TURNSTILE NOW</a>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // QUIZ LOGIC WITH AUTO-FILL MAPPING
    let quizAnswers = {};
    window.recommendedProgramId = null; // Global variable to store recommendation
    
    $('.quiz-answer').click(function() {
        const step = $(this).closest('.quiz-step').data('step');
        const nextStep = $(this).data('next');
        const result = $(this).data('result');
        
        if($(this).data('goal')) quizAnswers.goal = $(this).data('goal');
        if($(this).data('freq')) quizAnswers.freq = $(this).data('freq');
        
        if(nextStep) {
            $(`.quiz-step[data-step="${step}"]`).addClass('d-none').removeClass('active');
            $(`.quiz-step[data-step="${nextStep}"]`).removeClass('d-none').addClass('active');
        } else if(result) {
            showQuizResult(result);
        }
    });
    
    function showQuizResult(pref) {
        $('.quiz-step.active').addClass('d-none').removeClass('active');
        $('.quiz-step[data-step="result"]').removeClass('d-none').addClass('active');
     
        const recs = {
    'standard': { 
        id: '1', 
        plan: 'Standard Gym Access', 
        reason: 'Perfect for independent training with full equipment access.' 
    },
    'group': { 
        id: '3', 
        plan: 'Group Training Classes', 
        reason: 'Community-driven classes keep you accountable and motivated.' 
    },
    'personal': { 
        id: '5',  
        plan: '1-on-1 Personal Trainer', 
        reason: 'Dedicated coaching for elite, personalized results.' 
    }
};
        
        $('#quizRecommendation').text(recs[pref].plan);
        $('#quizReason').text(recs[pref].reason);
        window.recommendedProgramId = recs[pref].id;
    }
    
    function resetQuiz() {
        quizAnswers = {};
        window.recommendedProgramId = null;
        $('.quiz-step').addClass('d-none').removeClass('active');
        $('.quiz-step[data-step="1"]').removeClass('d-none').addClass('active');
    }
    
    // AUTO-FILL FORM ON SCROLL
    window.scrollToBuilder = function() {
        const builderSection = document.getElementById('builder');
        
        if (window.recommendedProgramId) {
            const $select = $('#programSelect');
            
            // Verify the recommended option exists before selecting
            if ($select.find(`option[value="${window.recommendedProgramId}"]`).length > 0) {
                $select.val(window.recommendedProgramId).trigger('change');
                
                // Visual feedback glow
                $select.addClass('border-volt');
                setTimeout(() => $select.removeClass('border-volt'), 2000);
            }
        }
        
        builderSection.scrollIntoView({ behavior: 'smooth' });
    };
    
    // CORRECTED PRICING CALCULATOR
    let currentDailyRate = 0, currentMonthlyRate = 0;
    
    $('#programSelect').on('change', function() {
        const option = $(this).find(':selected');
        currentDailyRate = parseFloat(option.data('daily')) || 0;
        currentMonthlyRate = parseFloat(option.data('monthly')) || 0;
        
        if (['3', '4', '5'].includes($(this).val())) {
            $('#trainerSelectContainer').removeClass('d-none');
        } else {
            $('#trainerSelectContainer').addClass('d-none');
        }
        calculatePrice();
    });

    $('.duration-pill').on('click', function() {
        $('.duration-pill').removeClass('active bg-volt text-obsidian').addClass('btn-outline-light');
        $(this).removeClass('btn-outline-light').addClass('active bg-volt text-obsidian');
        $('#durationDays').val($(this).data('days'));
        calculatePrice();
    });
    
    $('#durationDays').on('input', calculatePrice);

    function animateValue(obj, start, end, duration) {
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            obj.html('Rs. ' + Math.floor(progress * (end - start) + start).toLocaleString());
            if (progress < 1) window.requestAnimationFrame(step);
        };
        window.requestAnimationFrame(step);
    }

    function calculatePrice() {
        const days = parseInt($('#durationDays').val()) || 0;
        const progressBar = $('#discountProgressBar');
        
        if (days === 0 || currentDailyRate === 0) { 
            $('#priceDisplay').html('Rs. 0'); 
            $('#originalPrice').addClass('d-none');
            $('#totalAmountInput').val('0');
            $('#savingsBadge').addClass('d-none'); 
            progressBar.css({'width': '0%', 'background': 'rgba(0,0,0,0.1)'});
            return; 
        }
        
        let total = 0, savings = 0, isMonthly = false;
        const dailyTotal = days * currentDailyRate;
        
        // ✅ CORRECTED LOGIC: Monthly rate is a BULK DISCOUNT threshold
        if (days >= 30) {
            const fullMonths = Math.floor(days / 30);
            const extraDays = days % 30;
            
            // Full months get discounted monthly rate
            total = fullMonths * currentMonthlyRate;
            
            // Extra days ALWAYS pay standard daily rate
            if (extraDays > 0) {
                total += (extraDays * currentDailyRate);
            }
            
            savings = dailyTotal - total;
            isMonthly = true;
        } else {
            // Under 30 days: Pure daily rate
            total = dailyTotal;
            savings = (30 * currentDailyRate) - currentMonthlyRate;
        }
        
        const currentVal = parseInt($('#priceDisplay').text().replace(/[^0-9]/g, '')) || 0;
        animateValue($('#priceDisplay'), currentVal, total, 600);
        
        if (isMonthly && dailyTotal > total) {
            $('#originalPrice').removeClass('d-none').html('Rs. ' + dailyTotal.toLocaleString());
        } else {
            $('#originalPrice').addClass('d-none');
        }
        
        $('#totalAmountInput').val(total);
        
        const progressPercent = Math.min((days / 30) * 100, 100);
        progressBar.css({
            'width': progressPercent + '%',
            'background': isMonthly ? 'var(--volt-lime)' : '#F59E0B'
        });
        
        if (isMonthly) {
            $('#savingsBadge').removeClass('d-none text-warning').addClass('text-success')
                .html(`<i class="bi bi-check-circle-fill"></i> MONTHLY DISCOUNT APPLIED — YOU SAVE Rs. <span class="savings-counter">${savings.toLocaleString()}</span>`);
        } else if (days > 0) {
            $('#savingsBadge').removeClass('d-none text-success').addClass('text-warning')
                .html(`<i class="bi bi-lightbulb-fill"></i> Tip: Reach 30 Days to unlock Monthly Rate and save Rs. ${savings.toLocaleString()}!`);
        } else { 
            $('#savingsBadge').addClass('d-none'); 
        }
    }

    if($('#programSelect').val()) { $('#programSelect').trigger('change'); } else { calculatePrice(); }

    // Checkout Form Submission
    $('#checkoutForm').on('submit', function(e) {
        e.preventDefault();
        const btn = $('#checkoutBtn');
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Processing...');
        const formData = new FormData(this);
        $.ajax({
            url: 'api/checkout.php', type: 'POST', data: formData, processData: false, contentType: false, dataType: 'json',
            success: function(res) {
                btn.prop('disabled', false).html('SECURE CHECKOUT & GENERATE PASS');
                if (res.status === 'success') { 
                    $('#checkoutForm')[0].reset(); calculatePrice(); generateQRPass(res.data); 
                    showToast('Checkout successful! Pass generated.', 'success');
                } else { showToast(res.message || 'Checkout failed', 'error'); }
            },
            error: function(xhr) {
                btn.prop('disabled', false).html('SECURE CHECKOUT & GENERATE PASS');
                showToast('Server error. Please try again.', 'error');
            }
        });
    });

    function generateQRPass(data) {
        $('#passModal').modal('show');
        $('#passName').text(data.full_name); $('#passCode').text(data.member_code);
        $('#passProgram').text(data.program_name); $('#passDates').text(`${data.start_date} to ${data.end_date}`);
        $('#qrcode').empty();
        new QRCode(document.getElementById("qrcode"), { text: data.qr_token, width: 128, height: 128 });
    }
});
</script>

<style>
.ls-1 { letter-spacing: 0.1em; }
.quiz-step { transition: opacity 0.3s ease; }

/* FORCE DARK TABLE */
.table-dark { --bs-table-bg: transparent !important; --bs-table-color: #F8F9FA !important; --bs-table-border-color: rgba(255,255,255,0.1) !important; }

/* FORCE DARK FORM INPUTS */
.bg-charcoal { background-color: var(--charcoal) !important; }
.form-control, .form-select { 
    background-color: var(--charcoal) !important; 
    border: 1px solid rgba(255,255,255,0.1) !important; 
    color: #F8F9FA !important; 
}
.form-control:focus, .form-select:focus { 
    background-color: var(--charcoal) !important; 
    border-color: var(--volt-lime) !important; 
    color: #F8F9FA !important; 
    box-shadow: none !important;
}
.form-control::placeholder { color: rgba(255,255,255,0.4) !important; }

/* QUIZ AUTO-FILL VISUAL FEEDBACK */
.border-volt {
    border-color: var(--volt-lime) !important;
    box-shadow: 0 0 15px rgba(200, 245, 38, 0.3) !important;
    transition: all 0.3s ease;
}
</style>

<?php require_once 'includes/footer.php'; ?>