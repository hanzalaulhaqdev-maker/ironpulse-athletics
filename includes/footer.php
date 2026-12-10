    <!-- Trust Signals Bar -->
    <div class="bg-charcoal border-top border-bottom border-secondary py-3 mt-auto">
        <div class="container">
            <div class="row text-center g-3">
                <div class="col-6 col-md-3">
                    <div class="d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-shield-lock-fill text-volt"></i>
                        <span class="small fw-bold ls-1 text-white">SECURE PAYMENTS</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-people-fill text-volt"></i>
                        <span class="small fw-bold ls-1 text-white">500+ ACTIVE MEMBERS</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-star-fill text-volt"></i>
                        <span class="small fw-bold ls-1 text-white">RATED 4.9/5</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-geo-alt-fill text-volt"></i>
                        <span class="small fw-bold ls-1 text-white">KARACHI, PAKISTAN</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Professional Footer -->
    <footer class="bg-obsidian text-white pt-5 pb-3 border-top border-secondary">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h3 class="brand-font text-volt mb-3">IRONPULSE</h3>
                    <p class="text-secondary small">Forging legacies through premium equipment, expert coaching, and an unmatched athletic atmosphere.</p>
                </div>
                <div class="col-md-2">
                    <h6 class="brand-font text-white mb-3 ls-1">EXPLORE</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="facilities.php" class="text-secondary text-decoration-none hover-volt">Facilities</a></li>
                        <li class="mb-2"><a href="membership.php" class="text-secondary text-decoration-none hover-volt">Membership</a></li>
                        <li class="mb-2"><a href="schedule.php" class="text-secondary text-decoration-none hover-volt">Class Schedule</a></li>
                        <li class="mb-2"><a href="wellness.php" class="text-secondary text-decoration-none hover-volt">Wellness Tools</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="brand-font text-white mb-3 ls-1">PORTAL</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="login.php" class="text-secondary text-decoration-none hover-volt">Member Login</a></li>
                        <li class="mb-2"><a href="admin/dashboard.php" class="text-secondary text-decoration-none hover-volt">Admin Portal</a></li>
                        <li class="mb-2"><a href="scanner.php" class="text-secondary text-decoration-none hover-volt">Turnstile Scanner</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="brand-font text-white mb-3 ls-1">SUPPORT</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="faq.php" class="text-secondary text-decoration-none hover-volt">FAQs</a></li>
                        <li class="mb-2"><a href="contact.php" class="text-secondary text-decoration-none hover-volt">Contact Us</a></li>
                        <li class="mb-2"><a href="privacy.php" class="text-secondary text-decoration-none hover-volt">Privacy Policy</a></li>
                        <li class="mb-2"><a href="terms.php" class="text-secondary text-decoration-none hover-volt">Terms of Service</a></li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small text-secondary">
                <p class="mb-0">&copy; 2026 IRONPULSE ATHLETICS. All rights reserved.</p>
                <p class="mb-0 mt-2 mt-md-0">Designed for Elite Performance.</p>
            </div>
        </div>
    </footer>

    <!-- Global Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS Animations Globally
        AOS.init({ duration: 800, once: true, offset: 50 });

        // Global Toast Notification System
        function showToast(message, type = 'success') {
            const bg = type === 'success' ? 'bg-success' : (type === 'error' ? 'bg-danger' : 'bg-warning text-dark');
            const toastHtml = `<div class="toast align-items-center text-white ${bg} border-0 rounded-0" role="alert">
                <div class="d-flex">
                    <div class="toast-body">${message}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>`;
            const toastEl = document.createElement('div');
            toastEl.innerHTML = toastHtml;
            document.querySelector('.toast-container').appendChild(toastEl.firstElementChild);
            const toast = new bootstrap.Toast(toastEl.firstElementChild, { delay: 4000 });
            toast.show();
            setTimeout(() => toastEl.firstElementChild.remove(), 4500);
        }
    </script>
</body>
</html>