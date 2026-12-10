# IronPulse Athletics

A gym website and management system with QR-based check-in.

| | |
|---|---|
| **Author** | Hanzala ul haq |
| **Date** | December 2026 |
| **Built with** | PHP, MySQL, Bootstrap 5, jQuery |

## 1. About the project

IronPulse Athletics is a website and management system for a gym based in Pakistan. I wanted to build something bigger than a brochure site, so it covers the whole path: a visitor can look around and buy a membership, a member gets a digital pass with a QR code, and the gym staff get a dashboard that shows who is inside the building right now.

The turnstile was the idea that started it. A lot of small gyms still run on paper registers or plastic cards, and I wanted to see if a phone and a QR code could replace both. Most of the other pages grew around that one feature.

## 2. What it does

### For visitors

- Pages for facilities, trainers, the class schedule and an FAQ.
- A separate Ladies' Wing page with its own timings, since a women-only space matters a lot to many people choosing a gym here.
- Wellness tools: BMI, daily calories, macros and a hydration tracker.
- A membership page with a live price calculator. Anything under 30 days is charged at the daily rate. From 30 days on, each block of 30 days uses the cheaper monthly rate and the leftover days are charged daily. The page tells the visitor how much they save.
- Checkout with EasyPaisa, JazzCash, SadaPay or bank card options. Payment is simulated in this version (see [section 8](#8-known-limitations-and-next-steps)). After checkout the account is created and the QR pass appears straight away.

### For members

- Login and a personal dashboard showing the plan, start and end dates, assigned trainer and the QR pass.
- Membership extension from the dashboard. If the plan is still running, the new days are added after the current end date.

### For staff and admins

- A dashboard with four live numbers: active members, people inside now, scans today and revenue for the month, plus a seven-day attendance chart.
- Member list with filters (active, expiring in 5 days, expired, frozen), and options to freeze or unfreeze an account.
- Front-desk tools: add a walk-in member and check them in at the same time, search a member, check in manually, or force a checkout.
- Editing of programme rates, trainers, the class schedule and FAQ entries without touching the code.
- Revenue table with a payment-method filter and CSV export.

### The turnstile scanner

The scanner page reads a QR code through the webcam (or a typed token for testing) and decides what to do:

- Unknown or unpaid token: rejected.
- Expired or frozen account: denied, with the member's name shown so the desk can sort it out.
- Second scan within 10 minutes of entry: flagged as a possible pass-back, because it usually means someone is handing their phone to a friend.
- Second scan after 10 minutes: counted as checkout.
- Still inside after 4 hours: closed automatically and marked as an overstay.

## 3. Tech stack

| Layer | What I used |
|---|---|
| Frontend | HTML5, CSS3, Bootstrap 5.3, jQuery 3.7, AOS (scroll animations), Bootstrap Icons |
| Libraries | Chart.js (admin chart), qrcodejs (generating passes), html5-qrcode (webcam scanning) |
| Fonts | Oswald for headings, Plus Jakarta Sans for body text |
| Backend | PHP 8.0 or newer (developed on 8.x) with PDO and prepared statements, plain PHP sessions for login |
| Database | MySQL / MariaDB 10.4 (InnoDB, utf8mb4) |
| Local server | XAMPP on Windows |

## 4. Folder structure

```
ironpulse-athletics/
  index.php, about.php, facilities.php, ladies.php,
  membership.php, schedule.php, wellness.php,
  faq.php, contact.php, login.php, scanner.php
  admin/dashboard.php        staff dashboard
  member/dashboard.php       member area
  api/                       JSON endpoints (auth, checkout,
                             scan_qr, admin_actions, ...)
  includes/                  header, footer, breadcrumbs,
                             testimonials widget
  config/db.php              database connection + helpers
  Database/ironpulse_db.sql  schema and sample data
  assets/                    css, js, images, hero video
```

## 5. Running it locally

1. Install XAMPP (PHP 8.0 or newer) and start Apache and MySQL from the control panel.
2. Copy the `ironpulse-athletics` folder into the `htdocs` folder.
3. Open phpMyAdmin, create a database called `ironpulse_db` with utf8mb4 encoding, then import `Database/ironpulse_db.sql` into it.
4. Open `config/db.php` and check the connection details. The default is user `root` with an empty password, which is what XAMPP uses out of the box.
5. Visit the site in your browser:

```
http://localhost/ironpulse-athletics/
```

## 6. Demo accounts

The login page has one-click demo buttons, and the sample data uses the same password for every account. This is on purpose, so that anyone reviewing the project can look around without signing up. A real deployment would obviously not ship with this.

| Role | Email | Password | Notes |
|---|---|---|---|
| Admin | admin@ironpulse.com | password | Full dashboard |
| Member | hamza@example.com | password | Active plan |

To try the scanner, open `scanner.php` and use one of these tokens in the manual box:

- `qr_84920_1` active member, entry is accepted
- `qr_84922_1` expired member, entry is denied

Scan the first one twice quickly to see the pass-back warning.

## 7. Database

There are eight tables. The ones that carry most of the logic are `users`, `member_subscriptions` and `attendance_logs`.

| Table | Purpose |
|---|---|
| `users` | Members and admins, with role and status (active, frozen, expired) |
| `training_programs` | The five plans and their daily and monthly rates in PKR |
| `member_subscriptions` | Every purchase or extension, including dates, amount, payment method and the QR token |
| `attendance_logs` | One row per visit: check-in, check-out, method and verification result |
| `trainers` | Trainer profiles, specialty, experience and rating |
| `classes_schedule` | Weekly classes linked to a trainer |
| `faq_entries` | Questions and answers managed from the admin panel |
| `testimonials` | Member reviews, shown only once approved |

## 8. Known limitations and next steps

This version is a working prototype, and a few areas are deliberately kept simple. These are the items I would tackle first before a real deployment.

- **Payments are simulated.** Checkout marks the order as paid without talking to a payment provider. The next step is to connect a real gateway and calculate the price on the server instead of trusting the amount sent from the form.
- **The contact form does not send email.** It validates the form and shows a success message, but the mail sending is still a TODO in `contact.php`. PHPMailer would be the obvious fix.
- **Security hardening.** Passwords are hashed and queries are prepared, but there is no CSRF protection yet, no login rate limiting, and the scanner endpoint is not restricted to staff.
- **Static QR tokens.** A pass never changes, so a screenshot works until the plan expires. Rotating tokens would make passes harder to share.
- **Search shortcut.** The Ctrl+K search box in the navigation bar has no backend yet.
- **Page weight.** The trainer photos and the hero video are large and should be compressed before the site goes live.
- **No automated tests.** Everything was checked by hand.

## 9. Credits

- Stock photos from Unsplash, and a fallback hero video from Mixkit.
- Bootstrap, jQuery, AOS, Chart.js, qrcodejs and html5-qrcode, all loaded from public CDNs.
- Fonts from Google Fonts.
