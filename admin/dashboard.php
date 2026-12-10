<?php 
require_once '../config/db.php'; 
requireAuth('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Operations - IRONPULSE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-obsidian">
    
    <!-- Toast Container -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 9999;"></div>

    <div class="d-flex min-vh-100">
        <!-- Sidebar -->
        <div class="sidebar p-3 d-none d-md-block" style="width: 260px; flex-shrink: 0;">
            <h3 class="brand-font text-volt mb-5 px-2 fs-3 ls-1">IRONPULSE</h3>
            <ul class="nav flex-column gap-1">
                <li class="nav-item"><a class="nav-link active" href="#tab-overview" data-bs-toggle="tab"><i class="bi bi-speedometer2 me-2"></i> Overview</a></li>
                <li class="nav-item"><a class="nav-link" href="#tab-members" data-bs-toggle="tab"><i class="bi bi-people me-2"></i> Members</a></li>
                <li class="nav-item"><a class="nav-link" href="#tab-programs" data-bs-toggle="tab"><i class="bi bi-bar-chart me-2"></i> Programs & Rates</a></li>
                <li class="nav-item"><a class="nav-link" href="#tab-staff" data-bs-toggle="tab"><i class="bi bi-person-badge me-2"></i> Trainers & Schedule</a></li>
                <li class="nav-item"><a class="nav-link" href="#tab-revenue" data-bs-toggle="tab"><i class="bi bi-cash-stack me-2"></i> Revenue Ledger</a></li>
                <li class="nav-item"><a class="nav-link" href="#tab-faq" data-bs-toggle="tab"><i class="bi bi-question-circle me-2"></i> FAQ Manager</a></li>
                <li class="nav-item mt-5 pt-3 border-top border-secondary"><a href="../logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-left me-2"></i> Logout</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="flex-grow-1 p-4 overflow-auto" style="height: 100vh;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="brand-font fs-3 ls-1">OPERATIONS CONTROL CENTER</h2>
                <a href="../scanner.php" class="btn btn-volt px-4 ls-1 fw-bold rounded-0"><i class="bi bi-qr-code-scan me-2"></i> OPEN TURNSTILE</a>
            </div>

            <div class="tab-content">
                <!-- TAB 1: OVERVIEW -->
                <div class="tab-pane fade show active" id="tab-overview">
                    <!-- FIXED KPI CARDS WITH PROPER STYLING -->
                    <div class="row g-3 mb-4" id="kpiCards"></div>
                    
                    <div class="row mb-4">
                        <div class="col-lg-8 mb-4 mb-lg-0">
                            <div class="card border-0 shadow-sm p-3 bg-charcoal border-secondary rounded-0 h-100">
                                <h6 class="fw-bold mb-3 text-white ls-1 small">7-DAY ATTENDANCE TRENDS</h6>
                                <div style="height: 250px; position: relative;">
                                    <canvas id="attendanceChart"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card border-0 shadow-sm p-3 h-100 bg-charcoal border-secondary rounded-0">
                                <h6 class="fw-bold mb-3 text-white ls-1 small">WALK-IN / DESK CHECK-IN</h6>
                                <input type="text" class="form-control bg-obsidian border-secondary text-white mb-2 rounded-0" id="deskCheckInSearch" placeholder="Search Name, Phone, or IP-XXXXX">
                                <div id="deskSearchResults" class="list-group small list-group-flush bg-transparent"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card border-0 shadow-sm bg-charcoal border-secondary rounded-0">
                        <div class="card-header bg-transparent border-bottom border-secondary d-flex justify-content-between align-items-center py-3">
                            <h6 class="mb-0 fw-bold text-white ls-1 small">LIVE ATTENDANCE HEALTH MONITOR</h6>
                            <button class="btn btn-sm btn-outline-warning rounded-0 ls-1 small" id="btnAutoClose">AUTO-CLOSE STALE (>4HRS)</button>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-borderless text-white align-middle mb-0" id="attendanceTable">
                                    <thead class="border-bottom border-secondary">
                                        <tr>
                                            <th class="pb-3 ps-4 brand-font small ls-1 text-light-muted">MEMBER</th>
                                            <th class="pb-3 brand-font small ls-1 text-light-muted">CODE</th>
                                            <th class="pb-3 brand-font small ls-1 text-light-muted">PROGRAM</th>
                                            <th class="pb-3 brand-font small ls-1 text-light-muted">CHECK-IN</th>
                                            <th class="pb-3 brand-font small ls-1 text-light-muted">DURATION</th>
                                            <th class="pb-3 brand-font small ls-1 text-light-muted">STATUS</th>
                                            <th class="pb-3 brand-font small ls-1 text-light-muted text-end pe-4">ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: MEMBERS -->
                <div class="tab-pane fade" id="tab-members">
                    <div class="card border-0 shadow-sm bg-charcoal border-secondary rounded-0">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                                <h5 class="brand-font mb-0 fs-4 ls-1">MEMBERS & SUBSCRIPTIONS</h5>
                                <button class="btn btn-volt btn-sm px-4 ls-1 fw-bold rounded-0" data-bs-toggle="modal" data-bs-target="#addMemberModal">+ ADD WALK-IN MEMBER</button>
                            </div>
                            <div class="btn-group mb-4 flex-wrap" role="group">
                                <button type="button" class="btn btn-outline-secondary active filter-member rounded-0 ls-1 small" data-filter="all">ALL</button>
                                <button type="button" class="btn btn-outline-secondary filter-member rounded-0 ls-1 small" data-filter="active">ACTIVE</button>
                                <button type="button" class="btn btn-outline-secondary filter-member rounded-0 ls-1 small" data-filter="expiring">EXPIRING (5 DAYS)</button>
                                <button type="button" class="btn btn-outline-secondary filter-member rounded-0 ls-1 small" data-filter="expired">EXPIRED</button>
                                <button type="button" class="btn btn-outline-secondary filter-member rounded-0 ls-1 small" data-filter="frozen">FROZEN</button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-borderless text-white align-middle mb-0" id="membersTable">
                                    <thead class="border-bottom border-secondary">
                                        <tr>
                                            <th class="pb-3 ps-0 brand-font small ls-1 text-light-muted">NAME</th>
                                            <th class="pb-3 brand-font small ls-1 text-light-muted">CODE</th>
                                            <th class="pb-3 brand-font small ls-1 text-light-muted">PROGRAM</th>
                                            <th class="pb-3 brand-font small ls-1 text-light-muted">END DATE</th>
                                            <th class="pb-3 brand-font small ls-1 text-light-muted">STATUS</th>
                                            <th class="pb-3 brand-font small ls-1 text-light-muted text-end">ACTIONS</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 3: PROGRAMS -->
                <div class="tab-pane fade" id="tab-programs">
                    <div class="card border-0 shadow-sm bg-charcoal border-secondary rounded-0">
                        <div class="card-body p-4">
                            <h5 class="brand-font mb-4 fs-4 ls-1">PROGRAMS, DAILY RATES & DISCOUNT CONTROL</h5>
                            <div class="table-responsive">
                                <table class="table table-borderless text-white align-middle mb-0" id="programsTable">
                                    <thead class="border-bottom border-secondary">
                                        <tr>
                                            <th class="pb-3 ps-0 brand-font small ls-1 text-light-muted">PROGRAM</th>
                                            <th class="pb-3 brand-font small ls-1 text-light-muted">DAILY RATE (PKR)</th>
                                            <th class="pb-3 brand-font small ls-1 text-light-muted">MONTHLY DISCOUNTED (PKR)</th>
                                            <th class="pb-3 brand-font small ls-1 text-light-muted">POPULAR</th>
                                            <th class="pb-3 brand-font small ls-1 text-light-muted text-end">ACTIONS</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 4: STAFF & SCHEDULE -->
                <div class="tab-pane fade" id="tab-staff">
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="card border-0 shadow-sm h-100 bg-charcoal border-secondary rounded-0">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <h5 class="brand-font mb-0 fs-4 ls-1">TRAINERS</h5>
                                        <button class="btn btn-volt btn-sm px-3 ls-1 fw-bold rounded-0" data-bs-toggle="modal" data-bs-target="#addTrainerModal">+ ADD TRAINER</button>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-borderless text-white align-middle mb-0" id="trainersTable">
                                            <thead class="border-bottom border-secondary">
                                                <tr>
                                                    <th class="pb-3 ps-0 brand-font small ls-1 text-light-muted">NAME</th>
                                                    <th class="pb-3 brand-font small ls-1 text-light-muted">SPECIALTY</th>
                                                    <th class="pb-3 brand-font small ls-1 text-light-muted">RATING</th>
                                                    <th class="pb-3 brand-font small ls-1 text-light-muted">STATUS</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card border-0 shadow-sm h-100 bg-charcoal border-secondary rounded-0">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <h5 class="brand-font mb-0 fs-4 ls-1">WEEKLY CLASS SCHEDULE</h5>
                                        <button class="btn btn-volt btn-sm px-3 ls-1 fw-bold rounded-0" data-bs-toggle="modal" data-bs-target="#addClassModal">+ ADD CLASS</button>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-borderless text-white align-middle mb-0" id="scheduleTable">
                                            <thead class="border-bottom border-secondary">
                                                <tr>
                                                    <th class="pb-3 ps-0 brand-font small ls-1 text-light-muted">CLASS</th>
                                                    <th class="pb-3 brand-font small ls-1 text-light-muted">DAY</th>
                                                    <th class="pb-3 brand-font small ls-1 text-light-muted">TIME</th>
                                                    <th class="pb-3 brand-font small ls-1 text-light-muted">TRAINER</th>
                                                    <th class="pb-3 brand-font small ls-1 text-light-muted">CAP</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 5: REVENUE -->
                <div class="tab-pane fade" id="tab-revenue">
                    <div class="card border-0 shadow-sm bg-charcoal border-secondary rounded-0">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                                <h5 class="brand-font mb-0 fs-4 ls-1">PAYMENTS & REVENUE LEDGER</h5>
                                <button class="btn btn-success btn-sm px-3 ls-1 fw-bold rounded-0" id="btnExportCSV"><i class="bi bi-file-earmark-spreadsheet me-2"></i> EXPORT CSV</button>
                            </div>
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <select class="form-select bg-obsidian border-secondary text-white rounded-0" id="filterPaymentMethod">
                                        <option value="">All Payment Methods</option>
                                        <option value="EasyPaisa">EasyPaisa</option>
                                        <option value="JazzCash">JazzCash</option>
                                        <option value="SadaPay">SadaPay</option>
                                        <option value="Bank Card">Bank Card</option>
                                    </select>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-borderless text-white align-middle mb-0" id="revenueTable">
                                    <thead class="border-bottom border-secondary">
                                        <tr>
                                            <th class="pb-3 ps-0 brand-font small ls-1 text-light-muted">TXN REF</th>
                                            <th class="pb-3 brand-font small ls-1 text-light-muted">MEMBER</th>
                                            <th class="pb-3 brand-font small ls-1 text-light-muted">PROGRAM</th>
                                            <th class="pb-3 brand-font small ls-1 text-light-muted">METHOD</th>
                                            <th class="pb-3 brand-font small ls-1 text-light-muted">AMOUNT (PKR)</th>
                                            <th class="pb-3 brand-font small ls-1 text-light-muted">DATE</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 6: FAQ MANAGER -->
                <div class="tab-pane fade" id="tab-faq">
                    <div class="card border-0 shadow-sm bg-charcoal border-secondary rounded-0">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="brand-font mb-0 fs-4 ls-1">FAQ MANAGER</h5>
                                <button class="btn btn-volt btn-sm px-4 ls-1 fw-bold rounded-0" data-bs-toggle="modal" data-bs-target="#addFaqModal">+ ADD FAQ</button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-borderless text-white align-middle mb-0" id="faqTable">
                                    <thead class="border-bottom border-secondary">
                                        <tr>
                                            <th class="pb-3 ps-0 brand-font small ls-1 text-light-muted">CATEGORY</th>
                                            <th class="pb-3 brand-font small ls-1 text-light-muted">QUESTION</th>
                                            <th class="pb-3 brand-font small ls-1 text-light-muted">SORT ORDER</th>
                                            <th class="pb-3 brand-font small ls-1 text-light-muted text-end">ACTIONS</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODALS -->
    <!-- Add Member Modal -->
    <div class="modal fade" id="addMemberModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content bg-charcoal border-secondary rounded-0">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title text-white brand-font ls-1">ADD WALK-IN MEMBER</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addMemberForm">
                        <div class="mb-2"><input type="text" class="form-control bg-obsidian border-secondary text-white rounded-0" name="full_name" placeholder="Full Name" required></div>
                        <div class="mb-2"><input type="email" class="form-control bg-obsidian border-secondary text-white rounded-0" name="email" placeholder="Email Address" required></div>
                        <div class="mb-2"><input type="tel" class="form-control bg-obsidian border-secondary text-white rounded-0" name="phone" placeholder="Phone" required></div>
                        <div class="mb-2"><input type="password" class="form-control bg-obsidian border-secondary text-white rounded-0" name="password" placeholder="Password" required></div>
                        <div class="mb-2">
                            <select class="form-select bg-obsidian border-secondary text-white rounded-0" name="program_id" required><option value="">Select Program</option></select>
                        </div>
                        <div class="mb-2"><input type="number" class="form-control bg-obsidian border-secondary text-white rounded-0" name="duration_days" placeholder="Days (e.g., 30)" required></div>
                        <div class="mb-2">
                            <select class="form-select bg-obsidian border-secondary text-white rounded-0" name="payment_method">
                                <option value="EasyPaisa">EasyPaisa</option>
                                <option value="JazzCash">JazzCash</option>
                                <option value="Bank Card">Bank Card</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-volt w-100 rounded-0 ls-1 fw-bold" id="addMemberBtn">CREATE & CHECK IN</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Trainer Modal -->
    <div class="modal fade" id="addTrainerModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content bg-charcoal border-secondary rounded-0">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title text-white brand-font ls-1">ADD TRAINER</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addTrainerForm">
                        <div class="mb-2"><input type="text" class="form-control bg-obsidian border-secondary text-white rounded-0" name="full_name" placeholder="Full Name" required></div>
                        <div class="mb-2"><input type="text" class="form-control bg-obsidian border-secondary text-white rounded-0" name="specialty" placeholder="Specialty" required></div>
                        <div class="mb-2"><input type="number" class="form-control bg-obsidian border-secondary text-white rounded-0" name="experience_years" placeholder="Years Experience"></div>
                        <div class="mb-2"><input type="number" step="0.1" min="0" max="5" class="form-control bg-obsidian border-secondary text-white rounded-0" name="rating" placeholder="Rating (0-5)" required></div>
                        <button type="submit" class="btn btn-volt w-100 rounded-0 ls-1 fw-bold" id="addTrainerBtn">ADD TRAINER</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Class Modal -->
    <div class="modal fade" id="addClassModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content bg-charcoal border-secondary rounded-0">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title text-white brand-font ls-1">ADD CLASS TO SCHEDULE</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addClassForm">
                        <div class="mb-2"><input type="text" class="form-control bg-obsidian border-secondary text-white rounded-0" name="class_name" placeholder="Class Name" required></div>
                        <div class="mb-2"><select class="form-select bg-obsidian border-secondary text-white rounded-0" name="trainer_id" required><option value="">Select Trainer</option></select></div>
                        <div class="mb-2"><select class="form-select bg-obsidian border-secondary text-white rounded-0" name="day_of_week" required><option>Monday</option><option>Tuesday</option><option>Wednesday</option><option>Thursday</option><option>Friday</option><option>Saturday</option><option>Sunday</option></select></div>
                        <div class="row g-2 mb-2">
                            <div class="col"><input type="time" class="form-control bg-obsidian border-secondary text-white rounded-0" name="start_time" required></div>
                            <div class="col"><input type="time" class="form-control bg-obsidian border-secondary text-white rounded-0" name="end_time" required></div>
                        </div>
                        <div class="mb-2"><input type="number" class="form-control bg-obsidian border-secondary text-white rounded-0" name="max_capacity" placeholder="Max Capacity" required></div>
                        <button type="submit" class="btn btn-volt w-100 rounded-0 ls-1 fw-bold" id="addClassBtn">ADD CLASS</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Add FAQ Modal -->
    <div class="modal fade" id="addFaqModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content bg-charcoal border-secondary rounded-0">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title text-white brand-font ls-1">ADD FAQ ENTRY</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addFaqForm">
                        <div class="mb-2">
                            <select class="form-select bg-obsidian border-secondary text-white rounded-0" name="category" required>
                                <option value="">Select Category</option>
                                <option value="membership">Membership & Pricing</option>
                                <option value="ladies">Ladies' Wing & Privacy</option>
                                <option value="classes">Classes & Booking</option>
                                <option value="facilities">Facilities & Equipment</option>
                                <option value="payments">Payments & Cancellations</option>
                            </select>
                        </div>
                        <div class="mb-2"><textarea class="form-control bg-obsidian border-secondary text-white rounded-0" name="question" rows="2" placeholder="Question" required></textarea></div>
                        <div class="mb-2"><textarea class="form-control bg-obsidian border-secondary text-white rounded-0" name="answer" rows="3" placeholder="Answer" required></textarea></div>
                        <div class="mb-2"><input type="number" class="form-control bg-obsidian border-secondary text-white rounded-0" name="sort_order" placeholder="Sort Order (lower = higher)" value="0"></div>
                        <button type="submit" class="btn btn-volt w-100 rounded-0 ls-1 fw-bold">SAVE FAQ</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ✅ FIX 1: PREVENT DUPLICATE AJAX CALLS
let isLoading = {
    overview: false, members: false, programs: false, 
    staff: false, revenue: false, faqs: false
};

// Toast Notification System
function showToast(message, type = 'success') {
    const bg = type === 'success' ? 'bg-success' : (type === 'error' ? 'bg-danger' : 'bg-warning text-dark');
    const toastHtml = `<div class="toast align-items-center text-white ${bg} border-0 rounded-0" role="alert"><div class="d-flex"><div class="toast-body">${message}</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div></div>`;
    const toastEl = document.createElement('div');
    toastEl.innerHTML = toastHtml;
    document.querySelector('.toast-container').appendChild(toastEl.firstElementChild);
    const toast = new bootstrap.Toast(toastEl.firstElementChild, { delay: 3000 });
    toast.show();
    setTimeout(() => toastEl.firstElementChild.remove(), 3500);
}

// AJAX Helper
function apiCall(action, data = {}, callback) {
    $.post('../api/admin_actions.php', { action: action, ...data }, function(res) {
        if(res.status === 'success') {
            if(callback) callback(res.data);
            showToast(res.message || 'Action successful', 'success');
        } else {
            showToast(res.message || 'Action failed', 'error');
        }
    }, 'json').fail(function() {
        showToast('Server connection failed', 'error');
    });
}

// Load Tab Data Functions (Keep exactly as they were)
function loadOverview() {
    if(isLoading.overview) return; // Prevent double firing
    isLoading.overview = true;
    
    apiCall('get_kpis', {}, data => {
        $('#kpiCards').html(`
            <div class="col-md-3">
                <div class="card p-3 border border-secondary shadow-sm bg-charcoal rounded-0">
                    <h6 class="text-light-muted small ls-1 mb-2 text-uppercase">Active Members</h6>
                    <h3 class="brand-font mb-0 text-white display-6">${data.active_members}</h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-3 border border-secondary shadow-sm bg-charcoal rounded-0">
                    <h6 class="text-light-muted small ls-1 mb-2 text-uppercase">Currently Inside</h6>
                    <h3 class="brand-font mb-0 text-volt display-6">${data.inside_gym}</h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-3 border border-secondary shadow-sm bg-charcoal rounded-0">
                    <h6 class="text-light-muted small ls-1 mb-2 text-uppercase">Today's Scans</h6>
                    <h3 class="brand-font mb-0 text-white display-6">${data.today_scans}</h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-3 border border-secondary shadow-sm bg-charcoal rounded-0">
                    <h6 class="text-light-muted small ls-1 mb-2 text-uppercase">Monthly Revenue</h6>
                    <h3 class="brand-font mb-0 text-success display-6">Rs. ${parseInt(data.monthly_revenue || 0).toLocaleString()}</h3>
                </div>
            </div>
        `);
        
        const ctx = document.getElementById('attendanceChart').getContext('2d');
        if(window.myChart) window.myChart.destroy();
        
        const maxVal = Math.max(...(data.chart_data || [0]));
        const hardMax = maxVal <= 5 ? 10 : Math.ceil(maxVal * 1.2); 

        window.myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.chart_labels,
                datasets: [{ 
                    label: 'Check-ins', 
                    data: data.chart_data, 
                    backgroundColor: '#C8F526', 
                    borderRadius: 0,
                    barPercentage: 0.4,
                    categoryPercentage: 0.8
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false,
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#14161A',
                        titleColor: '#F8F9FA',
                        bodyColor: '#F8F9FA',
                        borderColor: 'rgba(255,255,255,0.1)',
                        borderWidth: 1,
                        padding: 10,
                        displayColors: false
                    }
                },
                scales: {
                    x: { 
                        grid: { display: false }, 
                        ticks: { color: '#64748B', font: { family: "'Plus Jakarta Sans', sans-serif", size: 10 } } 
                    },
                    y: { 
                        beginAtZero: true, 
                        max: hardMax,
                        min: 0,
                        grid: { color: 'rgba(255,255,255,0.05)' }, 
                        ticks: { 
                            color: '#64748B', 
                            stepSize: 1, 
                            font: { family: "'Plus Jakarta Sans', sans-serif", size: 10 }
                        } 
                    }
                }
            }
        });
        isLoading.overview = false; // Unlock after chart renders
    });

    apiCall('get_attendance_logs', {}, data => {
        let html = '';
        if(data.length === 0) {
            html = '<tr><td colspan="7" class="py-5 text-center text-light-muted">No active attendance logs found.</td></tr>';
        } else {
            data.forEach(log => {
                let badge = log.verification_status === 'VERIFIED_OK' ? 'badge-verified' : 
                            log.verification_status === 'PASSBACK_ALERT' ? 'badge-passback' : 
                            log.verification_status === 'OVERSTAY_FLAGGED' ? 'badge-overstay' : 'badge-denied';
                let duration = log.status === 'inside' ? Math.round((Date.now() - new Date(log.check_in_time)) / 60000) + ' MINS' : 'COMPLETED';
                let actionBtn = log.status === 'inside' ? `<button class="btn btn-sm btn-outline-danger rounded-0 ls-1 small" onclick="forceCheckout(${log.id})">FORCE OUT</button>` : '';
                html += `<tr class="border-bottom border-secondary">
                    <td class="py-3 ps-4 fw-bold">${log.full_name || 'UNKNOWN'}</td>
                    <td class="py-3 small text-light-muted">${log.member_code || 'N/A'}</td>
                    <td class="py-3 small text-light-muted">${log.program_name || 'NONE'}</td>
                    <td class="py-3 small text-light-muted">${new Date(log.check_in_time).toLocaleString()}</td>
                    <td class="py-3 small text-light-muted">${duration}</td>
                    <td class="py-3"><span class="badge ${badge} ls-1 small">${log.verification_status.replace(/_/g, ' ')}</span></td>
                    <td class="py-3 text-end pe-4">${actionBtn}</td>
                </tr>`;
            });
        }
        $('#attendanceTable tbody').html(html);
    });
}

function loadMembers(filter = 'all') {
    if(isLoading.members) return;
    isLoading.members = true;
    apiCall('get_members', { filter: filter }, data => {
        let html = '';
        if(data.length === 0) {
            html = '<tr><td colspan="6" class="py-5 text-center text-light-muted">No members found for this filter.</td></tr>';
        } else {
            data.forEach(m => {
                let statusBadge = m.status === 'active' ? 'bg-success' : m.status === 'expired' ? 'bg-danger' : m.status === 'frozen' ? 'bg-warning text-dark' : 'bg-secondary';
                html += `<tr class="border-bottom border-secondary">
                    <td class="py-3 ps-0 fw-bold">${m.full_name || 'UNKNOWN'}</td>
                    <td class="py-3 small text-light-muted">${m.member_code || 'N/A'}</td>
                    <td class="py-3 small text-light-muted">${m.program_name || 'NONE'}</td>
                    <td class="py-3 small text-light-muted">${m.end_date || 'N/A'}</td>
                    <td class="py-3"><span class="badge ${statusBadge} ls-1 small">${(m.status || 'unknown').toUpperCase()}</span></td>
                    <td class="py-3 text-end">
                        <button class="btn btn-sm btn-outline-primary rounded-0 ls-1 small" onclick="toggleFreeze(${m.id}, '${m.status}')">${m.status === 'frozen' ? 'UNFREEZE' : 'FREEZE'}</button>
                    </td>
                </tr>`;
            });
        }
        $('#membersTable tbody').html(html);
        isLoading.members = false;
    });
}

function loadPrograms() {
    if(isLoading.programs) return;
    isLoading.programs = true;
    apiCall('get_programs', {}, data => {
        let html = '';
        data.forEach(p => {
            html += `<tr class="border-bottom border-secondary">
                <td class="py-3 ps-0 fw-bold">${p.name}</td>
                <td class="py-3"><input type="number" class="form-control form-control-sm bg-obsidian border-secondary text-white rounded-0" value="${p.daily_rate_pkr}" id="daily_${p.id}"></td>
                <td class="py-3"><input type="number" class="form-control form-control-sm bg-obsidian border-secondary text-white rounded-0" value="${p.monthly_discounted_rate_pkr}" id="monthly_${p.id}"></td>
                <td class="py-3 small text-light-muted">${p.is_popular ? 'YES' : 'NO'}</td>
                <td class="py-3 text-end"><button class="btn btn-sm btn-volt rounded-0 ls-1 small" onclick="updateProgram(${p.id})">SAVE</button></td>
            </tr>`;
        });
        $('#programsTable tbody').html(html);
        isLoading.programs = false;
    });
}

function loadStaff() {
    if(isLoading.staff) return;
    isLoading.staff = true;
    apiCall('get_trainers', {}, data => {
        let html = '';
        let selectHtml = '<option value="">Select Trainer</option>';
        if(data.length === 0) {
            html = '<tr><td colspan="4" class="py-5 text-center text-light-muted">No trainers found.</td></tr>';
        } else {
            data.forEach(t => {
                html += `<tr class="border-bottom border-secondary">
                    <td class="py-3 ps-0 fw-bold">${t.full_name}</td>
                    <td class="py-3 small text-light-muted">${t.specialty}</td>
                    <td class="py-3 small text-light-muted">${t.rating}/5.0</td>
                    <td class="py-3"><span class="badge ${t.status === 'active' ? 'bg-success' : 'bg-secondary'} ls-1 small">${t.status.toUpperCase()}</span></td>
                </tr>`;
                selectHtml += `<option value="${t.id}">${t.full_name}</option>`;
            });
        }
        $('#trainersTable tbody').html(html);
        $('select[name="trainer_id"]').html(selectHtml);
        isLoading.staff = false;
    });

    apiCall('get_schedule', {}, data => {
        let html = '';
        if(data.length === 0) {
            html = '<tr><td colspan="5" class="py-5 text-center text-light-muted">No classes scheduled.</td></tr>';
        } else {
            data.forEach(c => {
                html += `<tr class="border-bottom border-secondary">
                    <td class="py-3 ps-0 fw-bold">${c.class_name}</td>
                    <td class="py-3 small text-light-muted">${c.day_of_week}</td>
                    <td class="py-3 small text-light-muted">${c.start_time} - ${c.end_time}</td>
                    <td class="py-3 small text-light-muted">${c.trainer_name || 'UNASSIGNED'}</td>
                    <td class="py-3 small text-light-muted">${c.enrolled_count || 0}/${c.max_capacity}</td>
                </tr>`;
            });
        }
        $('#scheduleTable tbody').html(html);
    });
}

function loadRevenue() {
    if(isLoading.revenue) return;
    isLoading.revenue = true;
    let method = $('#filterPaymentMethod').val();
    apiCall('get_revenue', { method: method }, data => {
        let html = '';
        if(data.length === 0) {
            html = '<tr><td colspan="6" class="py-5 text-center text-light-muted">No transactions found.</td></tr>';
        } else {
            data.forEach(r => {
                html += `<tr class="border-bottom border-secondary">
                    <td class="py-3 ps-0 small text-light-muted">${r.transaction_ref}</td>
                    <td class="py-3 fw-bold">${r.full_name || 'UNKNOWN'}</td>
                    <td class="py-3 small text-light-muted">${r.program_name || 'NONE'}</td>
                    <td class="py-3 small text-light-muted">${r.payment_method}</td>
                    <td class="py-3 fw-bold text-success">Rs. ${parseInt(r.total_amount || 0).toLocaleString()}</td>
                    <td class="py-3 small text-light-muted">${new Date(r.created_at).toLocaleDateString()}</td>
                </tr>`;
            });
        }
        $('#revenueTable tbody').html(html);
        isLoading.revenue = false;
    });
}

function loadFaqs() {
    if(isLoading.faqs) return;
    isLoading.faqs = true;
    apiCall('get_faqs', {}, data => {
        let html = '';
        if(!data || data.length === 0) {
            html = '<tr><td colspan="4" class="py-5 text-center text-light-muted">No FAQs found. Click "+ Add FAQ" to create one.</td></tr>';
        } else {
            data.forEach(f => {
                html += `<tr class="border-bottom border-secondary">
                    <td class="py-3 ps-0"><span class="badge bg-secondary ls-1 small">${f.category.toUpperCase()}</span></td>
                    <td class="py-3 small">${f.question.substring(0, 60)}${f.question.length > 60 ? '...' : ''}</td>
                    <td class="py-3 small text-light-muted">${f.sort_order}</td>
                    <td class="py-3 text-end"><button class="btn btn-sm btn-outline-danger rounded-0 ls-1 small" onclick="deleteFaq(${f.id})">DELETE</button></td>
                </tr>`;
            });
        }
        $('#faqTable tbody').html(html);
        isLoading.faqs = false;
    });
}

// Actions
function forceCheckout(id) { 
    if(!confirm('Force check out this member?')) return;
    apiCall('force_checkout', { log_id: id }, () => loadOverview()); 
}
$('#btnAutoClose').click(() => {
    if(!confirm('Auto-close all sessions over 4 hours?')) return;
    apiCall('auto_close_overstay', {}, () => loadOverview());
});
function toggleFreeze(id, status) { 
    let newStatus = status === 'frozen' ? 'active' : 'frozen';
    apiCall('freeze_member', { user_id: id, new_status: newStatus }, () => loadMembers()); 
}
function updateProgram(id) {
    apiCall('update_program', { 
        program_id: id, daily_rate: $(`#daily_${id}`).val(), monthly_rate: $(`#monthly_${id}`).val() 
    });
}
function deleteFaq(id) {
    if(!confirm('Are you sure you want to delete this FAQ?')) return;
    apiCall('delete_faq', { id: id }, () => loadFaqs());
}

// Form Submits
$('#addMemberForm').submit(e => { 
    e.preventDefault(); 
    const btn = $('#addMemberBtn').prop('disabled', true).html('PROCESSING...');
    const formData = $(e.target).serializeArray().reduce((a, v) => (a[v.name] = v.value, a), {});
    apiCall('add_member', formData, () => { 
        $('#addMemberModal').modal('hide'); 
        $('#addMemberForm')[0].reset();
        loadMembers(); 
    });
    setTimeout(() => btn.prop('disabled', false).html('CREATE & CHECK IN'), 1000);
});

$('#addTrainerForm').submit(e => { 
    e.preventDefault(); 
    const btn = $('#addTrainerBtn').prop('disabled', true).html('PROCESSING...');
    const formData = $(e.target).serializeArray().reduce((a, v) => (a[v.name] = v.value, a), {});
    apiCall('add_trainer', formData, () => { 
        $('#addTrainerModal').modal('hide'); 
        $('#addTrainerForm')[0].reset();
        loadStaff(); 
    });
    setTimeout(() => btn.prop('disabled', false).html('ADD TRAINER'), 1000);
});

$('#addClassForm').submit(e => { 
    e.preventDefault(); 
    const btn = $('#addClassBtn').prop('disabled', true).html('PROCESSING...');
    const formData = $(e.target).serializeArray().reduce((a, v) => (a[v.name] = v.value, a), {});
    apiCall('add_class', formData, () => { 
        $('#addClassModal').modal('hide'); 
        $('#addClassForm')[0].reset();
        loadStaff(); 
    });
    setTimeout(() => btn.prop('disabled', false).html('ADD CLASS'), 1000);
});

$('#addFaqForm').submit(e => { 
    e.preventDefault(); 
    const formData = $(e.target).serializeArray().reduce((a, v) => (a[v.name] = v.value, a), {});
    apiCall('add_faq', formData, () => { 
        $('#addFaqModal').modal('hide'); 
        $('#addFaqForm')[0].reset();
        loadFaqs(); 
    });
});

// ✅ FIX 2: SINGLE TAB LISTENER WITH FILTER PRESERVATION
$('a[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    let target = $(e.target).attr('href');
    if(target === '#tab-overview') loadOverview();
    if(target === '#tab-members') loadMembers($('.filter-member.active').data('filter'));
    if(target === '#tab-programs') loadPrograms();
    if(target === '#tab-staff') loadStaff();
    if(target === '#tab-revenue') loadRevenue();
    if(target === '#tab-faq') loadFaqs();
});

// Filter & Search Handlers
$('.filter-member').click(function() { $('.filter-member').removeClass('active'); $(this).addClass('active'); loadMembers($(this).data('filter')); });
$('#filterPaymentMethod').change(loadRevenue);
$('#btnExportCSV').click(() => window.location.href = '../api/admin_actions.php?action=export_csv');

$('#deskCheckInSearch').on('input', function() {
    let q = $(this).val();
    if(q.length < 2) { $('#deskSearchResults').html(''); return; }
    apiCall('search_members', { query: q }, data => {
        let html = '';
        if(data.length === 0) {
            html = '<div class="list-group-item bg-transparent text-light-muted small border-0">No members found</div>';
        } else {
            data.forEach(m => html += `<a href="#" class="list-group-item list-group-item-action bg-transparent text-white border-secondary small" onclick="deskCheckIn(${m.id})">${m.full_name} (${m.member_code})</a>`);
        }
        $('#deskSearchResults').html(html);
    });
});
function deskCheckIn(uid) { apiCall('desk_check_in', { user_id: uid }, () => { loadOverview(); $('#deskCheckInSearch').val(''); $('#deskSearchResults').html(''); }); }

// ✅ FIX 3: CLEAN INITIALIZATION
$(document).ready(function() {
    loadOverview();
    apiCall('get_programs', {}, data => {
        let html = '<option value="">Select Program</option>';
        data.forEach(p => html += `<option value="${p.id}">${p.name}</option>`); 
        $('select[name="program_id"]').html(html);
    });
});
</script>
    
    <style>
        .ls-1 { letter-spacing: 0.1em; }
        /* Force dark table overrides for admin dashboard */
        .table { --bs-table-bg: transparent !important; --bs-table-color: #F8F9FA !important; }
        .list-group-item-action:hover { background-color: rgba(200, 245, 38, 0.1) !important; color: var(--volt-lime) !important; }
        
        /* Sidebar Active State Fix */
        .sidebar .nav-link.active {
            background-color: rgba(200, 245, 38, 0.1) !important;
            border-left: 3px solid var(--volt-lime) !important;
            color: var(--volt-lime) !important;
        }
    </style>
</body>
</html>