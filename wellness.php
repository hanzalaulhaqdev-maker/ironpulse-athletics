<?php 
require_once 'config/db.php';
$pageTitle = "Wellness Tools: BMI, Macros & Hydration | IRONPULSE ATHLETICS";
$pageDesc = "Free fitness calculators: BMI, daily calories, macro split, and hydration tracker. Track your progress between sessions.";
require_once 'includes/header.php'; 
?>

<section class="py-5 bg-charcoal">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge bg-volt text-obsidian mb-3 px-3 py-2">FREE WELLNESS TOOLS</span>
            <h1 class="display-4 fw-bold mb-3">TRACK YOUR <span class="text-volt">PROGRESS</span></h1>
            <p class="lead text-light-muted mx-auto" style="max-width: 600px;">Science-backed calculators to optimize your nutrition, hydration, and training between gym sessions.</p>
        </div>
        
        <div class="row g-4">
            <!-- BMI & CALORIE CALCULATOR -->
            <div class="col-lg-6" data-aos="fade-right">
                <div class="card border border-secondary rounded-0 bg-obsidian h-100">
                    <div class="card-header bg-charcoal border-bottom border-secondary p-4">
                        <h3 class="brand-font mb-0 fs-4"><i class="bi bi-calculator text-volt me-2"></i>BMI & DAILY CALORIES</h3>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-light-muted small">Weight (kg)</label>
                                <input type="number" id="bmiWeight" class="form-control bg-charcoal border-secondary text-white" placeholder="e.g., 75">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-light-muted small">Height (cm)</label>
                                <input type="number" id="bmiHeight" class="form-control bg-charcoal border-secondary text-white" placeholder="e.g., 180">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-light-muted small">Age</label>
                                <input type="number" id="bmiAge" class="form-control bg-charcoal border-secondary text-white" placeholder="e.g., 25">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-light-muted small">Activity Level</label>
                                <select id="bmiActivity" class="form-select bg-charcoal border-secondary text-white">
                                    <option value="1.2">Sedentary (Office job)</option>
                                    <option value="1.375">Light Exercise (1-2 days/week)</option>
                                    <option value="1.55">Moderate Exercise (3-5 days/week)</option>
                                    <option value="1.725">Heavy Exercise (6-7 days/week)</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-volt w-100 py-3 ls-1 fw-bold" id="calcBmiBtn">CALCULATE MY METRICS</button>
                            </div>
                            <div class="col-12 d-none" id="bmiResults">
                                <div class="row g-3">
                                    <div class="col-6">
                                        <div class="p-3 border border-secondary rounded-0 bg-charcoal text-center">
                                            <h4 class="text-volt brand-font mb-0" id="resBmi">0.0</h4>
                                            <small class="text-light-muted">Your BMI</small>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-3 border border-secondary rounded-0 bg-charcoal text-center">
                                            <h4 class="text-volt brand-font mb-0" id="resCal">0</h4>
                                            <small class="text-light-muted">Daily Calories</small>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="p-3 border border-secondary rounded-0 bg-charcoal">
                                            <h5 class="brand-font fs-6 mb-2">MACRO SPLIT (Maintain)</h5>
                                            <div class="row text-center small">
                                                <div class="col-4"><span class="text-volt fw-bold" id="resProtein">0g</span><br><span class="text-light-muted">Protein</span></div>
                                                <div class="col-4"><span class="text-volt fw-bold" id="resCarbs">0g</span><br><span class="text-light-muted">Carbs</span></div>
                                                <div class="col-4"><span class="text-volt fw-bold" id="resFat">0g</span><br><span class="text-light-muted">Fat</span></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- HYDRATION TRACKER -->
            <div class="col-lg-6" data-aos="fade-left">
                <div class="card border border-secondary rounded-0 bg-obsidian h-100">
                    <div class="card-header bg-charcoal border-bottom border-secondary p-4">
                        <h3 class="brand-font mb-0 fs-4"><i class="bi bi-droplet-fill text-volt me-2"></i>DAILY HYDRATION</h3>
                    </div>
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="text-center mb-4">
                            <div class="position-relative d-inline-block">
                                <svg width="120" height="160" viewBox="0 0 120 160" class="hydration-bottle">
                                    <defs>
                                        <linearGradient id="waterGrad" x1="0%" y1="100%" x2="0%" y2="0%">
                                            <stop offset="0%" style="stop-color:var(--volt-lime);stop-opacity:1" />
                                            <stop offset="100%" style="stop-color:#8BC34A;stop-opacity:1" />
                                        </linearGradient>
                                    </defs>
                                    <rect x="10" y="10" width="100" height="140" rx="15" fill="rgba(255,255,255,0.05)" stroke="rgba(255,255,255,0.2)" stroke-width="2"/>
                                    <rect id="waterLevel" x="12" y="148" width="96" height="0" rx="13" fill="url(#waterGrad)" style="transition: all 0.5s ease;"/>
                                    <text x="60" y="85" text-anchor="middle" fill="white" font-size="24" font-weight="bold" id="waterPercent">0%</text>
                                </svg>
                            </div>
                            <h4 class="brand-font mt-3 mb-1"><span id="waterMl">0</span> / <span id="waterGoal">3000</span> ML</h4>
                            <p class="text-light-muted small">Daily Goal: <span id="waterGoalDisplay">3000</span>ml</p>
                        </div>
                        
                        <div class="d-flex gap-2 mb-4">
                            <button class="btn btn-outline-light flex-grow-1 py-2 add-water" data-amount="250">+250ml</button>
                            <button class="btn btn-outline-light flex-grow-1 py-2 add-water" data-amount="500">+500ml</button>
                            <button class="btn btn-outline-light flex-grow-1 py-2 add-water" data-amount="1000">+1L</button>
                        </div>
                        
                        <div class="mt-auto">
                            <label class="form-label text-light-muted small">Adjust Daily Goal</label>
                            <input type="range" class="form-range" id="waterGoalSlider" min="1500" max="5000" step="100" value="3000">
                            <div class="d-flex justify-content-between small text-light-muted">
                                <span>1500ml</span>
                                <span id="sliderValue">3000ml</span>
                                <span>5000ml</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    // BMI CALCULATOR
    $('#calcBmiBtn').click(function() {
        let w = parseFloat($('#bmiWeight').val()), h = parseFloat($('#bmiHeight').val())/100, age = parseFloat($('#bmiAge').val()), act = parseFloat($('#bmiActivity').val());
        if(w && h && age) {
            let bmi = (w / (h*h)).toFixed(1);
            let bmr = 10*w + 6.25*(h*100) - 5*age + 5;
            let cal = Math.round(bmr * act);
            
            // Macro split (40/30/30)
            let protein = Math.round((cal * 0.3) / 4);
            let carbs = Math.round((cal * 0.4) / 4);
            let fat = Math.round((cal * 0.3) / 9);
            
            $('#resBmi').text(bmi); 
            $('#resCal').text(cal);
            $('#resProtein').text(protein + 'g');
            $('#resCarbs').text(carbs + 'g');
            $('#resFat').text(fat + 'g');
            $('#bmiResults').removeClass('d-none').hide().fadeIn(400);
        } else { 
            showToast('Please fill in all BMI fields', 'error'); 
        }
    });
    
    // HYDRATION TRACKER (LocalStorage)
    let waterIntake = parseInt(localStorage.getItem('waterIntake')) || 0;
    let waterGoal = parseInt(localStorage.getItem('waterGoal')) || 3000;
    
    function updateWaterDisplay() {
        const pct = Math.min((waterIntake / waterGoal) * 100, 100);
        const height = (pct / 100) * 136; // Max water height in SVG
        
        $('#waterLevel').css('y', 148 - height).css('height', height);
        $('#waterPercent').text(Math.round(pct) + '%');
        $('#waterMl').text(waterIntake);
        $('#waterGoal').text(waterGoal);
        $('#waterGoalDisplay').text(waterGoal);
        
        localStorage.setItem('waterIntake', waterIntake);
        localStorage.setItem('waterGoal', waterGoal);
    }
    
    $('.add-water').click(function() {
        waterIntake += parseInt($(this).data('amount'));
        updateWaterDisplay();
        if(waterIntake >= waterGoal) {
            showToast('🎉 Daily hydration goal reached!', 'success');
        }
    });
    
    $('#waterGoalSlider').on('input', function() {
        waterGoal = parseInt($(this).val());
        $('#sliderValue').text(waterGoal + 'ml');
        updateWaterDisplay();
    });
    
    // Reset water at midnight (simple check)
    const lastDate = localStorage.getItem('waterDate');
    const today = new Date().toDateString();
    if(lastDate !== today) {
        waterIntake = 0;
        localStorage.setItem('waterDate', today);
        updateWaterDisplay();
    } else {
        updateWaterDisplay();
    }
});
</script>

<style>
.hydration-bottle { filter: drop-shadow(0 0 10px rgba(200,245,38,0.2)); }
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