<?php 
require_once 'config/db.php';
$pageTitle = "Frequently Asked Questions | IRONPULSE ATHLETICS";
$pageDesc = "Get instant answers about membership, ladies' wing, classes, facilities, and payments at IRONPULSE ATHLETICS.";
require_once 'includes/header.php'; 

// Fetch FAQs from DB (fallback to static if table doesn't exist yet)
try {
    $faqs = $pdo->query("SELECT * FROM faq_entries ORDER BY category, sort_order")->fetchAll();
} catch(Exception $e) {
    $faqs = []; // Will use static fallback below
}

// Static fallback structure
$faqCategories = [
    'membership' => ['title' => 'Membership & Pricing', 'icon' => 'bi-credit-card'],
    'ladies' => ['title' => "Ladies' Wing & Privacy", 'icon' => 'bi-shield-lock'],
    'classes' => ['title' => 'Classes & Booking', 'icon' => 'bi-calendar-event'],
    'facilities' => ['title' => 'Facilities & Equipment', 'icon' => 'bi-building'],
    'payments' => ['title' => 'Payments & Cancellations', 'icon' => 'bi-wallet2']
];
?>

<section class="py-5 bg-charcoal">
    <div class="container py-4">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center" data-aos="fade-up">
                <h1 class="display-4 fw-bold mb-3">GOT <span class="text-volt">QUESTIONS?</span></h1>
                <p class="lead text-light-muted mb-4">Find instant answers or reach out directly. We're here to help.</p>
                <div class="position-relative">
                    <input type="text" id="faqSearch" class="form-control form-control-lg bg-obsidian border-secondary text-white ps-5" placeholder="Search FAQs... (e.g., 'freeze membership', 'ladies hours')">
                    <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-light-muted"></i>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 mx-auto">
                <?php foreach($faqCategories as $key => $cat): ?>
                <div class="mb-4 faq-category" data-category="<?= $key ?>">
                    <h3 class="brand-font mb-3 d-flex align-items-center gap-2" data-aos="fade-up">
                        <i class="bi <?= $cat['icon'] ?> text-volt"></i> <?= $cat['title'] ?>
                    </h3>
                    
                    <!-- Static FAQ items (replace with dynamic $faqs loop once DB table exists) -->
                    <?php if(empty($faqs)): ?>
                    <div class="accordion accordion-flush" id="faqAccordion<?= ucfirst($key) ?>">
                        <?php 
                        $staticFaqs = [
                            'membership' => [
                                ['q' => "What's included in the Standard Gym Access pass?", 'a' => 'Full access to all gym zones, locker rooms, showers, and standard equipment. Personal training and recovery suite require upgraded plans.', 'cta' => '/membership'],
                                ['q' => 'Can I freeze my membership if I travel?', 'a' => 'Yes! Freeze for up to 30 days/year at no extra charge. Request via member dashboard or front desk.', 'cta' => null],
                                ['q' => 'Is there a joining fee or security deposit?', 'a' => 'No joining fee. A refundable Rs. 2,000 key card deposit is required, returned upon membership cancellation.', 'cta' => null]
                            ],
                            'ladies' => [
                                ['q' => 'Are ladies\' hours strictly enforced?', 'a' => 'Absolutely. Men are not permitted in the ladies\' wing during exclusive hours. Female-only staff present at all times.', 'cta' => '/ladies'],
                                ['q' => 'Is the yoga studio fully partitioned?', 'a' => 'Yes. Floor-to-ceiling partitions with separate entrance, changing area, and restrooms.', 'cta' => '/ladies'],
                                ['q' => 'What is your photography policy?', 'a' => 'Photography/video recording is strictly prohibited in the ladies\' wing. Violations result in immediate membership termination.', 'cta' => null]
                            ],
                            'classes' => [
                                ['q' => 'How far in advance can I book a class?', 'a' => 'Book up to 7 days in advance via the schedule page or member dashboard.', 'cta' => '/schedule'],
                                ['q' => 'What if a class is full?', 'a' => 'Join the waitlist. We notify you instantly if a spot opens. No penalty for waitlist cancellations.', 'cta' => '/schedule'],
                                ['q' => 'Do I need my own yoga mat?', 'a' => 'Complimentary mats, blocks, and straps provided for all ladies\' yoga classes. Bring your own if preferred.', 'cta' => null]
                            ],
                            'facilities' => [
                                ['q' => 'Are locker rooms cleaned daily?', 'a' => 'Yes. Professional cleaning crew sanitizes all facilities twice daily. Premium toiletries provided.', 'cta' => '/facilities'],
                                ['q' => 'Is parking available and secure?', 'a' => 'Dedicated covered parking for members. CCTV monitored 24/7. Separate ladies\' parking near entrance.', 'cta' => null],
                                ['q' => 'Do you sell supplements on-site?', 'a' => 'Yes. Protein shakes, pre-workouts, and healthy snacks available at the front desk.', 'cta' => null]
                            ],
                            'payments' => [
                                ['q' => 'Which payment methods do you accept?', 'a' => 'EasyPaisa, JazzCash, SadaPay, Bank Cards (Visa/Mastercard), and bank transfers.', 'cta' => '/membership'],
                                ['q' => 'Is my payment secure?', 'a' => 'All transactions encrypted. We never store card details. PCI-DSS compliant payment processing.', 'cta' => null],
                                ['q' => 'What is your refund policy?', 'a' => 'Full refund within 7 days of purchase if unused. Pro-rated refunds thereafter. No refunds on frozen periods.', 'cta' => '/contact']
                            ]
                        ];
                        
                        $items = $staticFaqs[$key] ?? [];
                        foreach($items as $idx => $item): 
                        $collapseId = "collapse{$key}{$idx}";
                        ?>
                        <div class="accordion-item bg-transparent border-bottom border-secondary faq-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-transparent text-white shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $collapseId ?>">
                                    <?= htmlspecialchars($item['q']) ?>
                                </button>
                            </h2>
                            <div id="<?= $collapseId ?>" class="accordion-collapse collapse" data-bs-parent="#faqAccordion<?= ucfirst($key) ?>">
                                <div class="accordion-body text-light-muted">
                                    <?= htmlspecialchars($item['a']) ?>
                                    <?php if($item['cta']): ?>
                                    <a href="<?= $item['cta'] ?>" class="text-volt small mt-2 d-inline-block">Learn more →</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>

                <!-- Still Have Questions CTA -->
                <div class="mt-5 p-4 border border-volt rounded-0 bg-obsidian text-center" data-aos="fade-up">
                    <h4 class="brand-font mb-2">STILL HAVE QUESTIONS?</h4>
                    <p class="text-light-muted small mb-3">Our team responds within 2 hours during business hours.</p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="https://wa.me/923001234567" class="btn btn-volt btn-sm"><i class="bi bi-whatsapp me-2"></i>WhatsApp Chat</a>
                        <a href="tel:03001234567" class="btn btn-outline-light btn-sm"><i class="bi bi-telephone me-2"></i>Call Us</a>
                        <a href="/contact" class="btn btn-outline-light btn-sm"><i class="bi bi-envelope me-2"></i>Email Support</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Schema Markup for SEO -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Can I freeze my membership?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes! You can freeze your membership for up to 30 days per year with no extra charge. Simply request via your member dashboard or contact front desk."
      }
    },
    {
      "@type": "Question", 
      "name": "Are ladies' hours strictly enforced?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Absolutely. Men are not permitted in the ladies' wing during exclusive hours. Female-only staff present at all times."
      }
    }
  ]
}
</script>

<script>
$(document).ready(function() {
    $('#faqSearch').on('input', function() {
        const query = $(this).val().toLowerCase();
        $('.faq-item').each(function() {
            const text = $(this).text().toLowerCase();
            $(this).toggle(text.includes(query));
        });
        $('.faq-category').each(function() {
            $(this).toggle($(this).find('.faq-item:visible').length > 0);
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>