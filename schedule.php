<?php 
require_once 'config/db.php';
$pageTitle = "Class Schedule & Booking | IRONPULSE ATHLETICS";
$pageDesc = "Browse weekly classes, check real-time availability, and book your spot instantly. Yoga, HIIT, Strength, and more.";
require_once 'includes/header.php'; 

$schedule = $pdo->query("SELECT c.*, t.full_name as trainer_name FROM classes_schedule c JOIN trainers t ON c.trainer_id = t.id ORDER BY FIELD(c.day_of_week, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), c.start_time")->fetchAll();
?>

<section class="py-5 bg-charcoal">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge bg-volt text-obsidian mb-3 px-3 py-2">WEEKLY SCHEDULE</span>
            <h1 class="display-4 fw-bold mb-3">BOOK YOUR <span class="text-volt">SESSION</span></h1>
            <p class="lead text-light-muted mx-auto" style="max-width: 600px;">Real-time capacity tracking. Secure your spot before it's gone.</p>
        </div>
        
        <!-- DAY FILTER TABS -->
        <div class="d-flex justify-content-center gap-2 mb-5 flex-wrap" data-aos="fade-up" data-aos-delay="100">
            <button class="btn btn-volt schedule-filter active px-4 py-2 ls-1 fw-bold" data-day="all">ALL DAYS</button>
            <?php 
            $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
            foreach($days as $d): 
            ?>
            <button class="btn btn-outline-light schedule-filter px-3 py-2 ls-1" data-day="<?= $d ?>"><?= strtoupper(substr($d,0,3)) ?></button>
            <?php endforeach; ?>
        </div>
        
        <!-- CLASS GRID -->
        <div class="row g-4" id="scheduleGrid">
            <?php foreach($schedule as $i => $c): 
                $capacityPct = ($c['enrolled_count'] / $c['max_capacity']) * 100;
                $isFull = $c['enrolled_count'] >= $c['max_capacity'];
            ?>
            <div class="col-md-6 col-lg-4 schedule-item" data-day="<?= $c['day_of_week'] ?>" data-aos="fade-up" data-aos-delay="<?= ($i % 3 + 1) * 100 ?>">
                <div class="card border border-secondary rounded-0 bg-obsidian h-100 position-relative overflow-hidden">
                    <?php if($isFull): ?>
                    <div class="position-absolute top-0 end-0 m-3 badge bg-danger fw-bold ls-1">FULL</div>
                    <?php elseif($capacityPct > 80): ?>
                    <div class="position-absolute top-0 end-0 m-3 badge bg-warning text-dark fw-bold ls-1">ALMOST FULL</div>
                    <?php endif; ?>
                    
                    <div class="card-body p-4 d-flex flex-column h-100">
                        <h4 class="brand-font mb-2 fs-4"><?= htmlspecialchars($c['class_name']) ?></h4>
                        <div class="d-flex align-items-center gap-2 mb-2 text-light-muted small">
                            <i class="bi bi-calendar-event text-volt"></i> <?= htmlspecialchars($c['day_of_week']) ?>
                            <i class="bi bi-clock text-volt ms-2"></i> <?= htmlspecialchars($c['start_time']) ?> - <?= htmlspecialchars($c['end_time']) ?>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-3 text-light-muted small">
                            <i class="bi bi-person-badge text-volt"></i> <?= htmlspecialchars($c['trainer_name']) ?>
                        </div>
                        
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between small text-light-muted mb-1">
                                <span>Capacity</span>
                                <span><?= $c['enrolled_count'] ?>/<?= $c['max_capacity'] ?></span>
                            </div>
                            <div class="progress mb-3" style="height: 4px; background: rgba(255,255,255,0.1);">
                                <div class="progress-bar <?= $capacityPct > 80 ? 'bg-warning' : 'bg-volt' ?>" style="width: <?= $capacityPct ?>%"></div>
                            </div>
                            
                            <?php if($isFull): ?>
                                <button class="btn btn-outline-secondary w-100 py-2 ls-1 small" disabled>WAITLIST ONLY</button>
                            <?php else: ?>
                                <button class="btn btn-volt w-100 py-2 ls-1 small book-class-btn" 
                                        data-class-id="<?= $c['id'] ?>" 
                                        data-class-name="<?= htmlspecialchars($c['class_name']) ?>">
                                    BOOK SPOT NOW
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <?php if(empty($schedule)): ?>
        <div class="text-center text-light-muted py-5 border border-secondary rounded-0 bg-obsidian" data-aos="fade-up">
            <i class="bi bi-calendar-x display-4 mb-3 d-block"></i>
            <p>No classes scheduled yet. Check back soon!</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
$(document).ready(function() {
    // DAY FILTER
    $('.schedule-filter').click(function() {
        $('.schedule-filter').removeClass('active btn-volt').addClass('btn-outline-light');
        $(this).removeClass('btn-outline-light').addClass('active btn-volt');
        
        const day = $(this).data('day');
        if(day === 'all') {
            $('.schedule-item').fadeIn(300);
        } else {
            $('.schedule-item').hide();
            $(`.schedule-item[data-day="${day}"]`).fadeIn(300);
        }
    });
    
    // BOOKING BUTTON (AJAX Capacity Check)
    $('.book-class-btn').click(function() {
        const classId = $(this).data('class-id');
        const className = $(this).data('class-name');
        
        // Check if user is logged in (simple check - expand with session/auth)
        if(!confirm(`Book "${className}"? You must be logged in to confirm.`)) return;
        
        $.post('api/book_class.php', { class_id: classId }, function(res) {
            if(res.status === 'success') {
                showToast('Class booked successfully!', 'success');
                location.reload(); // Refresh to update capacity
            } else {
                showToast(res.message || 'Booking failed', 'error');
            }
        }, 'json').fail(function() {
            showToast('Server error. Please try again.', 'error');
        });
    });
});
</script>

<style>
.ls-1 { letter-spacing: 0.1em; }
.schedule-item { transition: opacity 0.3s ease; }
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