<?php
// Reusable Testimonials Carousel
try {
    $testimonials = $pdo->query("SELECT t.*, u.full_name, u.member_code FROM testimonials t JOIN users u ON t.user_id = u.id WHERE t.is_approved = 1 ORDER BY RAND() LIMIT 3")->fetchAll();
} catch(Exception $e) { $testimonials = []; }

if(!empty($testimonials)): ?>
<section class="py-5 bg-obsidian">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge bg-volt text-obsidian mb-3 px-3 py-2 ls-1">MEMBER STORIES</span>
            <h2 class="brand-font display-5 mb-3">REAL RESULTS, <span class="text-volt">REAL PEOPLE</span></h2>
        </div>
        <div class="row g-4">
            <?php foreach($testimonials as $i => $t): ?>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= ($i+1)*100 ?>">
                <div class="p-4 border border-secondary rounded-0 bg-charcoal h-100 position-relative">
                    <i class="bi bi-quote display-1 text-volt opacity-25 position-absolute top-0 end-0 m-3"></i>
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-volt text-obsidian rounded-circle d-flex align-items-center justify-content-center me-3" style="width:50px;height:50px;font-weight:700;">
                            <?= strtoupper(substr($t['full_name'], 0, 1)) ?>
                        </div>
                        <div>
                            <h5 class="brand-font mb-0 fs-6"><?= htmlspecialchars($t['full_name']) ?></h5>
                            <small class="text-light-muted"><?= htmlspecialchars($t['member_code']) ?> <i class="bi bi-patch-check-fill text-volt ms-1" title="Verified Member"></i></small>
                        </div>
                    </div>
                    <p class="text-light-muted small mb-3 fst-italic">"<?= htmlspecialchars($t['review_text']) ?>"</p>
                    <div class="text-volt small">
                        <?php for($s=0; $s<$t['rating']; $s++): ?><i class="bi bi-star-fill"></i><?php endfor; ?>
                        <?php for($s=$t['rating']; $s<5; $s++): ?><i class="bi bi-star"></i><?php endfor; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>