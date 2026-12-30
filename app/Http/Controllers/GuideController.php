<?php

namespace App\Http\Controllers;

class GuideController extends Controller
{
    public function pdf()
    {
        if (!defined('FPDF_FONTPATH')) {
            define('FPDF_FONTPATH', public_path('vendor/fpdf/font/'));
        }
        require_once public_path('vendor/fpdf/fpdf.php');

        $pdf = new \FPDF('P', 'mm', 'A4');
        $pdf->SetMargins(20, 20, 20);
        $pdf->SetAutoPageBreak(true, 20);

        // ── COVER PAGE ────────────────────────────────────────────────
        $pdf->AddPage();

        // Red header bar
        $pdf->SetFillColor(224, 16, 32);
        $pdf->Rect(0, 0, 210, 60, 'F');

        // White title
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('Helvetica', 'B', 26);
        $pdf->SetXY(20, 15);
        $pdf->Cell(170, 12, 'Blood Donation Management System', 0, 1, 'C');
        $pdf->SetFont('Helvetica', '', 13);
        $pdf->SetX(20);
        $pdf->Cell(170, 8, 'Complete User Guide & Feature Reference', 0, 1, 'C');

        // Reset text color
        $pdf->SetTextColor(17, 17, 17);

        // Tagline box
        $pdf->SetFillColor(255, 245, 245);
        $pdf->SetDrawColor(224, 16, 32);
        $pdf->SetXY(20, 72);
        $pdf->SetFont('Helvetica', 'I', 11);
        $pdf->SetTextColor(100, 100, 100);
        $pdf->MultiCell(170, 7, 'A unified platform connecting hospitals, blood banks, and donors — with real-time inventory, donor eligibility screening, and cross-institution coordination.', 1, 'C');

        // Info table
        $pdf->SetTextColor(17, 17, 17);
        $pdf->SetXY(20, 110);
        $pdf->SetFillColor(248, 248, 248);
        $pdf->SetDrawColor(230, 230, 230);

        $rows = [
            ['Version',     'v1.0 — December 2026'],
            ['Framework',   'Laravel 12 on PHP 8.2'],
            ['Database',    'MySQL (Central + Tenant per Institution)'],
            ['Auth',        'Laravel Sanctum — Bearer Token API'],
            ['Roles',       'Admin  |  Hospital Staff  |  Donor'],
            ['Languages',   'English  |  Urdu (RTL)'],
            ['Standards',   'HL7 FHIR R4 Ready'],
            ['Base URL',    'http://localhost'],
        ];
        foreach ($rows as $r) {
            $pdf->SetFont('Helvetica', 'B', 9);
            $pdf->SetFillColor(245, 245, 245);
            $pdf->Cell(50, 8, $r[0], 1, 0, 'L', true);
            $pdf->SetFont('Helvetica', '', 9);
            $pdf->SetFillColor(255, 255, 255);
            $pdf->Cell(120, 8, $r[1], 1, 1, 'L', true);
        }

        // Cover stat boxes
        $stats = [
            ['25,000+', 'Total Donors'],
            ['18,750+', 'Units Collected'],
            ['320+',    'Hospitals'],
            ['12,000+', 'Lives Saved'],
        ];
        $x = 20; $y = 220;
        foreach ($stats as $s) {
            $pdf->SetFillColor(224, 16, 32);
            $pdf->Rect($x, $y, 38, 24, 'F');
            $pdf->SetTextColor(255, 255, 255);
            $pdf->SetFont('Helvetica', 'B', 13);
            $pdf->SetXY($x, $y + 3);
            $pdf->Cell(38, 8, $s[0], 0, 1, 'C');
            $pdf->SetFont('Helvetica', '', 7);
            $pdf->SetX($x);
            $pdf->Cell(38, 6, $s[1], 0, 1, 'C');
            $x += 42;
        }
        $pdf->SetTextColor(17, 17, 17);

        // Cover footer
        $pdf->SetFillColor(224, 16, 32);
        $pdf->Rect(0, 274, 210, 24, 'F');
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('Helvetica', '', 8);
        $pdf->SetXY(20, 280);
        $pdf->Cell(170, 6, 'CONFIDENTIAL — Internal Use Only  |  Blood Donation Management System  |  2026', 0, 0, 'C');

        // ── TABLE OF CONTENTS ─────────────────────────────────────────
        $pdf->AddPage();
        $this->sectionTitle($pdf, 'Table of Contents');

        $toc = [
            ['0', 'Installation Guide — Zero to Live',    '3'],
            ['1', 'Introduction & System Overview',       '9'],
            ['2', 'Getting Started — Login & Access',     '10'],
            ['3', 'Admin Portal — Full Platform Control', '11'],
            ['4', 'Hospital Staff Portal',                '14'],
            ['5', 'Donor Portal',                         '18'],
            ['6', 'API Reference',                        '20'],
            ['7', 'Blood Groups & Compatibility',         '23'],
            ['8', 'Security & Compliance',                '24'],
            ['9', 'Troubleshooting',                      '25'],
        ];
        $pdf->SetFont('Helvetica', '', 10);
        foreach ($toc as $t) {
            $pdf->SetX(20);
            $pdf->SetFont('Helvetica', 'B', 10);
            $pdf->Cell(10, 8, $t[0] . '.', 0, 0);
            $pdf->SetFont('Helvetica', '', 10);
            $pdf->Cell(140, 8, $t[1], 0, 0);
            $pdf->SetFont('Helvetica', 'B', 10);
            $pdf->Cell(10, 8, $t[2], 0, 1, 'R');
            $pdf->SetDrawColor(230, 230, 230);
            $pdf->SetX(20);
            $pdf->Cell(170, 0, '', 'T', 1);
        }

        // ── 0. INSTALLATION GUIDE ────────────────────────────────────
        $pdf->AddPage();
        $this->chapterTitle($pdf, '0', 'Installation Guide — Zero to Live');

        $this->subTitle($pdf, '0.1  System Requirements');
        $reqs = [
            ['Requirement',          'Minimum',                       'Recommended'],
            ['Operating System',     'Windows 10 / Ubuntu 20.04',     'Windows 11 / Ubuntu 22.04'],
            ['XAMPP / Web Server',   'XAMPP 8.2+',                    'XAMPP 8.2.12 or Apache 2.4+'],
            ['PHP',                  '8.1',                           '8.2.12 (bundled with XAMPP)'],
            ['MySQL',                '5.7',                           '8.0+ (bundled with XAMPP)'],
            ['Composer',             '2.x',                           '2.6+'],
            ['RAM',                  '2 GB',                          '4 GB+'],
            ['Disk Space',           '500 MB',                        '2 GB+'],
            ['Browser',              'Chrome 90+ / Firefox 90+',      'Chrome 120+ / Edge 120+'],
        ];
        $this->table($pdf, $reqs);

        $this->subTitle($pdf, '0.2  Step 1 — Install XAMPP');
        $this->para($pdf, '1. Download XAMPP from https://www.apachefriends.org — choose PHP 8.2 version.');
        $this->para($pdf, '2. Run the installer as Administrator. Install to C:\xampp (default).');
        $this->para($pdf, '3. During installation select: Apache, MySQL, PHP, phpMyAdmin.');
        $this->para($pdf, '4. Open XAMPP Control Panel (C:\xampp\xampp-control.exe).');
        $this->para($pdf, '5. Start Apache and MySQL by clicking their Start buttons.');
        $this->para($pdf, '6. Verify: Open browser → http://localhost → XAMPP dashboard should appear.');
        $this->infoBox($pdf, 'If Apache fails to start: another program (Skype, IIS) is using port 80. Stop it or change Apache port in Config > httpd.conf by setting Listen 80 to Listen 8080.');

        $this->subTitle($pdf, '0.3  Step 2 — Install Composer');
        $this->para($pdf, '1. Download Composer from https://getcomposer.org/Composer-Setup.exe');
        $this->para($pdf, '2. Run the installer — it will auto-detect PHP at C:\xampp\php\php.exe');
        $this->para($pdf, '3. Verify installation: open Command Prompt and run:');
        $this->codeBlock($pdf, "composer --version\n# Should show: Composer version 2.x.x");

        $this->subTitle($pdf, '0.4  Step 3 — Place the Project');
        $this->para($pdf, 'The project is located at: D:/TZS Work/Bloodbank/');
        $this->para($pdf, 'If starting fresh, clone or copy the project folder. For this installation the files are already in place. Verify the structure:');
        $this->codeBlock($pdf, "D:/TZS Work/Bloodbank/\n  app/\n  bootstrap/\n  config/\n  database/\n  public/\n    index.php        <- web root\n    images/\n    vendor/\n      fpdf/\n  resources/views/\n  routes/web.php\n  .env\n  composer.json");

        $this->subTitle($pdf, '0.5  Step 4 — Install PHP Dependencies');
        $this->para($pdf, 'Open Command Prompt, navigate to the project folder and run Composer:');
        $this->codeBlock($pdf, "cd \"D:\\TZS Work\\Bloodbank\"\ncomposer install --no-dev --optimize-autoloader");
        $this->para($pdf, 'This downloads all Laravel packages into the vendor/ directory. It may take 2-5 minutes on first run.');

        $this->subTitle($pdf, '0.6  Step 5 — Configure Environment (.env)');
        $this->para($pdf, 'Copy the example env file and edit it:');
        $this->codeBlock($pdf, "copy .env.example .env");
        $this->para($pdf, 'Open .env in Notepad and set the following values:');
        $this->codeBlock($pdf, "APP_NAME=\"Blood Bank\"\nAPP_ENV=local\nAPP_KEY=           # will be generated in next step\nAPP_DEBUG=true\nAPP_URL=http://localhost\n\n# Central database (platform-wide data)\nDB_CONNECTION=mysql\nDB_HOST=127.0.0.1\nDB_PORT=3306\nDB_DATABASE=bloodbank_central\nDB_USERNAME=root\nDB_PASSWORD=\n\n# Tenant database (per-institution clinical data)\nLOCAL_TENANT_DATABASE=bloodbank_hospital_001\nLOCAL_TENANT_USERNAME=root\nLOCAL_TENANT_PASSWORD=\n\nSANCTUM_STATEFUL_DOMAINS=localhost\nSESSION_DRIVER=cookie");
        $this->infoBox($pdf, 'Default XAMPP MySQL root password is empty (no password). Leave DB_PASSWORD and LOCAL_TENANT_PASSWORD blank for local development. NEVER use an empty password in production.');

        $this->subTitle($pdf, '0.7  Step 6 — Generate Application Key');
        $this->codeBlock($pdf, "php artisan key:generate\n# Outputs: Application key set successfully.");
        $this->para($pdf, 'This generates a 32-byte random APP_KEY in .env. This key is used for all encryption and session signing — keep it secret and never commit it to version control.');

        $this->subTitle($pdf, '0.8  Step 7 — Create Databases in MySQL');
        $this->para($pdf, 'Open phpMyAdmin at http://localhost/phpmyadmin (or use MySQL Workbench).');
        $this->para($pdf, 'Run the following SQL to create both databases:');
        $this->codeBlock($pdf, "CREATE DATABASE IF NOT EXISTS bloodbank_central\n  CHARACTER SET utf8mb4\n  COLLATE utf8mb4_unicode_ci;\n\nCREATE DATABASE IF NOT EXISTS bloodbank_hospital_001\n  CHARACTER SET utf8mb4\n  COLLATE utf8mb4_unicode_ci;");
        $this->para($pdf, 'Alternatively, use the MySQL command line:');
        $this->codeBlock($pdf, "\"C:\\xampp\\mysql\\bin\\mysql.exe\" -u root -e \"\nCREATE DATABASE bloodbank_central CHARACTER SET utf8mb4;\nCREATE DATABASE bloodbank_hospital_001 CHARACTER SET utf8mb4;\n\"");

        $this->subTitle($pdf, '0.9  Step 8 — Run Database Migrations');
        $this->para($pdf, 'Run central database migrations first:');
        $this->codeBlock($pdf, "php artisan migrate --database=mysql\n# Creates tables: institutions, platform_users, institution_domains,\n# central_donors, consent_records, central_audit_logs, etc.");
        $this->para($pdf, 'Run tenant database migrations:');
        $this->codeBlock($pdf, "php artisan migrate --database=tenant\n# Creates tables: donors, screenings, blood_groups, donations,\n# blood_units, blood_requests, patients, transfusions, etc.");
        $this->infoBox($pdf, 'If tenant migration fails: check that LOCAL_TENANT_DATABASE is set correctly in .env and the database exists in MySQL.');

        $this->subTitle($pdf, '0.10  Step 9 — Seed Initial Data');
        $this->para($pdf, 'Seed the blood groups and default platform admin:');
        $this->codeBlock($pdf, "php artisan db:seed\n# Seeds: BloodGroupSeeder, PlatformAdminSeeder, InstitutionSeeder");
        $this->para($pdf, 'If seeders are not available, create the admin manually using Tinker:');
        $this->codeBlock($pdf, "php artisan tinker\n\n# Inside Tinker:\n\$u = new App\\Central\\Models\\PlatformUser();\n\$u->name = 'Super Admin';\n\$u->email = 'admin@bloodbank.local';\n\$u->password = bcrypt('Admin@123456');\n\$u->is_platform_admin = true;\n\$u->status = 'active';\n\$u->save();\necho 'Admin created: ' . \$u->id;\n\n# Hospital Staff user:\n\$h = new App\\Central\\Models\\PlatformUser();\n\$h->name = 'Hospital Staff';\n\$h->email = 'hospital@bloodbank.local';\n\$h->password = bcrypt('Hospital@123456');\n\$h->is_platform_admin = false;\n\$h->status = 'active';\n\$h->save();\n\n# Donor user:\n\$d = new App\\Central\\Models\\PlatformUser();\n\$d->name = 'Ali Donor';\n\$d->email = 'donor@bloodbank.local';\n\$d->password = bcrypt('Donor@123456');\n\$d->is_platform_admin = false;\n\$d->status = 'active';\n\$d->save();\n\nexit");

        $this->subTitle($pdf, '0.11  Step 10 — Configure Apache VirtualHost');
        $this->para($pdf, 'Open XAMPP Control Panel → Apache → Config → httpd-vhosts.conf');
        $this->para($pdf, 'Add the following VirtualHost block at the end of the file:');
        $this->codeBlock($pdf, "<VirtualHost *:80>\n    DocumentRoot \"D:/TZS Work/Bloodbank/public\"\n    ServerName localhost\n    <Directory \"D:/TZS Work/Bloodbank/public\">\n        Options Indexes FollowSymLinks\n        AllowOverride All\n        Require all granted\n    </Directory>\n    ErrorLog \"D:/TZS Work/Bloodbank/storage/logs/apache_error.log\"\n</VirtualHost>");
        $this->para($pdf, 'Also enable mod_rewrite in httpd.conf — find and uncomment this line:');
        $this->codeBlock($pdf, "LoadModule rewrite_module modules/mod_rewrite.so");
        $this->para($pdf, 'Restart Apache from XAMPP Control Panel for changes to take effect.');

        $this->subTitle($pdf, '0.12  Step 11 — Set Storage Permissions');
        $this->para($pdf, 'Laravel writes logs, cache and session files to the storage/ folder. On Windows with XAMPP this usually works automatically. If you get permission errors:');
        $this->codeBlock($pdf, "# In Command Prompt (run as Administrator):\nicacls \"D:\\TZS Work\\Bloodbank\\storage\" /grant Everyone:F /T\nicacls \"D:\\TZS Work\\Bloodbank\\bootstrap\\cache\" /grant Everyone:F /T");

        $this->subTitle($pdf, '0.13  Step 12 — Verify Installation');
        $this->para($pdf, 'Open your browser and test each URL:');
        $verify = [
            ['URL',                              'Expected Result'],
            ['http://localhost',                  'Blood Donation homepage with hero banner'],
            ['http://localhost/login',            'Login page with 3 role cards'],
            ['http://localhost/admin/dashboard',  'Redirects to login (not logged in yet)'],
            ['http://localhost/api/v1/auth/login','JSON error (needs POST — this is correct)'],
            ['http://localhost/phpmyadmin',       'phpMyAdmin database panel'],
        ];
        $this->table($pdf, $verify);

        $this->subTitle($pdf, '0.14  Step 13 — First Login Test');
        $this->para($pdf, '1. Go to http://localhost/login');
        $this->para($pdf, '2. Click the Admin card (shield icon)');
        $this->para($pdf, '3. Enter: admin@bloodbank.local / Admin@123456');
        $this->para($pdf, '4. Click Sign In — you should be redirected to /admin/dashboard');
        $this->para($pdf, '5. The dashboard loads stats and the institutions table');
        $this->para($pdf, '6. Sign out, repeat for Hospital Staff and Donor roles');

        $this->subTitle($pdf, '0.15  Step 14 — PDF Guide Access');
        $this->para($pdf, 'The PDF user guide (this document) is available at:');
        $this->codeBlock($pdf, "http://localhost/guide");
        $this->para($pdf, 'It is generated on-the-fly by FPDF (pure PHP — no Composer package needed). The FPDF library is at public/vendor/fpdf/fpdf.php');

        $this->subTitle($pdf, '0.16  Going Live — Production Checklist');
        $this->infoBox($pdf, 'NEVER deploy to production with the settings below unchanged. Each item must be completed before accepting real patient or donor data.');
        $live = [
            ['#',  'Task',                                         'Status'],
            ['1',  'Change APP_ENV=production in .env',            '[ ]'],
            ['2',  'Set APP_DEBUG=false in .env',                  '[ ]'],
            ['3',  'Change ALL default passwords',                 '[ ]'],
            ['4',  'Generate fresh APP_KEY (php artisan key:generate)', '[ ]'],
            ['5',  'Enable HTTPS / TLS certificate (Let\'s Encrypt)', '[ ]'],
            ['6',  'Set up real MySQL password for root',          '[ ]'],
            ['7',  'Configure secret manager for tenant DB creds', '[ ]'],
            ['8',  'Set SESSION_DRIVER=database or redis',         '[ ]'],
            ['9',  'Configure QUEUE_CONNECTION=database or redis', '[ ]'],
            ['10', 'Set up automated database backups',            '[ ]'],
            ['11', 'Enable MySQL SSL connections',                 '[ ]'],
            ['12', 'Restrict CORS origins in config/cors.php',     '[ ]'],
            ['13', 'Set proper log level (LOG_LEVEL=warning)',      '[ ]'],
            ['14', 'Run php artisan optimize for production',       '[ ]'],
            ['15', 'Review institution_domains table entries',      '[ ]'],
        ];
        $this->table($pdf, $live);

        $this->subTitle($pdf, '0.17  Common Installation Errors');
        $errors = [
            [
                'Problem',  'composer: command not found',
                'Fix',      'Composer not installed or not in PATH. Re-run Composer installer and restart Command Prompt.',
            ],
            [
                'Problem',  'SQLSTATE[HY000] [1049] Unknown database',
                'Fix',      'Create the database in phpMyAdmin/MySQL first, then run migrations.',
            ],
            [
                'Problem',  'No application encryption key has been specified',
                'Fix',      'Run: php artisan key:generate',
            ],
            [
                'Problem',  'Class "App\\Central\\Models\\PlatformUser" not found',
                'Fix',      'Run: composer dump-autoload',
            ],
            [
                'Problem',  'Apache error: DocumentRoot must be a directory',
                'Fix',      'Use forward slashes in httpd-vhosts.conf: D:/TZS Work/Bloodbank/public',
            ],
            [
                'Problem',  'HTTP 500 on all pages',
                'Fix',      'Check storage/logs/laravel.log. Usually missing APP_KEY or wrong DB credentials in .env.',
            ],
        ];
        foreach ($errors as $err) {
            $pdf->SetFont('Helvetica', 'B', 9);
            $pdf->SetFillColor(255, 240, 240);
            $pdf->SetX(20);
            $pdf->Cell(170, 6, $err[1], 1, 1, 'L', true);
            $pdf->SetFillColor(255, 255, 255);
            $pdf->SetFont('Helvetica', '', 9);
            $pdf->SetX(20);
            $pdf->SetFont('Helvetica', 'B', 9);
            $pdf->Cell(14, 5, 'Fix:', 0, 0);
            $pdf->SetFont('Helvetica', '', 9);
            $pdf->MultiCell(156, 5, $err[3], 0, 'L');
            $pdf->Ln(1);
        }

        // ── 1. INTRODUCTION ───────────────────────────────────────────
        $pdf->AddPage();
        $this->chapterTitle($pdf, '1', 'Introduction & System Overview');

        $this->para($pdf, 'The Blood Donation Management System is a comprehensive web-based platform designed to streamline blood collection, storage, distribution and transfusion across multiple hospitals and blood banks. It operates on a secure hybrid multi-tenant architecture — one central database shared across all institutions for donor identity and platform users, and one isolated database per institution for clinical data.');

        $this->subTitle($pdf, 'Key Principles');
        $points = [
            'Donor safety first — eligibility rules are configurable and versioned; software never replaces clinical judgment.',
            'Privacy by design — donor CNICs stored only as keyed HMAC hashes, never as plaintext.',
            'Tenant isolation — each institution\'s clinical data is completely isolated from others.',
            'Idempotency — duplicate events, requests and issue records are safely rejected.',
            'Auditability — every significant action is logged with actor, timestamp and context.',
        ];
        foreach ($points as $p) $this->bullet($pdf, $p);

        $this->subTitle($pdf, 'System Architecture');
        $this->para($pdf, 'Central Database (bloodbank_central): Stores institutions, platform users, national donor identities, consent records and audit logs. No patient health information is stored here.');
        $this->para($pdf, 'Tenant Database (per institution): Stores local donors, screenings, eligibility assessments, donations, blood units, inventory, blood requests, patients, transfusion records and outbox events.');
        $this->para($pdf, 'Tenant Isolation: The active institution is resolved from the verified domain mapping in the institution_domains table — never from a request body parameter. Credentials are resolved via a secret manager interface.');

        $this->subTitle($pdf, 'User Roles');
        $roles = [
            ['Admin (Super Admin)',   'Full platform control — manage institutions, users, approve registrations, view audit logs.'],
            ['Hospital Staff',        'Institution-scoped access — manage donors, inventory, blood requests, screenings, transfusions.'],
            ['Donor',                 'Personal portal — view donation history, check eligibility, find donation centers, book appointments.'],
        ];
        foreach ($roles as $r) {
            $pdf->SetX(20);
            $pdf->SetFont('Helvetica', 'B', 9);
            $pdf->SetFillColor(255, 240, 240);
            $pdf->Cell(45, 7, $r[0], 1, 0, 'L', true);
            $pdf->SetFont('Helvetica', '', 9);
            $pdf->SetFillColor(255, 255, 255);
            $pdf->Cell(125, 7, $r[1], 1, 1, 'L', true);
        }

        // ── 2. GETTING STARTED ────────────────────────────────────────
        $pdf->AddPage();
        $this->chapterTitle($pdf, '2', 'Getting Started — Login & Access');

        $this->subTitle($pdf, 'Accessing the System');
        $this->para($pdf, 'Open your web browser and navigate to: http://localhost');
        $this->para($pdf, 'You will see the Blood Donation Management System homepage. Click "Register / Login" in the top-right corner, or go directly to: http://localhost/login');

        $this->subTitle($pdf, 'Login Process (3 Steps)');
        $steps = [
            ['Step 1 — Select Your Portal', 'On the login page, three portal cards are displayed: Admin (shield icon), Hospital Staff (hospital icon), and Donor (blood drop icon). Click the card that matches your role. The card will highlight in red when selected.'],
            ['Step 2 — Enter Credentials',  'After selecting your portal, the login form slides in. Enter your Email Address and Password. Optionally check "Remember me" to stay signed in. Click the Sign In button.'],
            ['Step 3 — Dashboard',          'On successful login, you are automatically redirected to your role-specific dashboard. Your Bearer token is securely stored in the browser\'s localStorage for subsequent API calls.'],
        ];
        foreach ($steps as $i => $s) {
            $pdf->SetFillColor(224, 16, 32);
            $pdf->SetTextColor(255, 255, 255);
            $pdf->SetFont('Helvetica', 'B', 9);
            $pdf->SetX(20);
            $pdf->Cell(170, 7, $s[0], 0, 1, 'L', true);
            $pdf->SetTextColor(17, 17, 17);
            $pdf->SetFillColor(255, 255, 255);
            $this->para($pdf, $s[1]);
        }

        $this->subTitle($pdf, 'Default Login Credentials');
        $this->infoBox($pdf, 'IMPORTANT: These are the initial test credentials. Change all passwords immediately before using in any real environment.');
        $creds = [
            ['Role',           'Email',                        'Password',       'Portal URL'],
            ['Admin',          'admin@bloodbank.local',         'Admin@123456',   '/admin/dashboard'],
            ['Hospital Staff', 'hospital@bloodbank.local',      'Hospital@123456','/hospital/dashboard'],
            ['Donor',          'donor@bloodbank.local',         'Donor@123456',   '/donor/dashboard'],
        ];
        $this->table($pdf, $creds);

        $this->subTitle($pdf, 'Signing Out');
        $this->para($pdf, 'Click "Sign Out" in the sidebar (Admin / Hospital) or top-right corner (Donor). This calls POST /api/v1/auth/logout, revokes the Bearer token on the server, and clears localStorage. You are redirected to the login page.');

        // ── 3. ADMIN PORTAL ───────────────────────────────────────────
        $pdf->AddPage();
        $this->chapterTitle($pdf, '3', 'Admin Portal — Full Platform Control');
        $this->para($pdf, 'URL: http://localhost/admin/dashboard');
        $this->para($pdf, 'The Admin Portal is accessible only to users with the is_platform_admin flag set to true. It provides full control over all institutions, users, and platform configuration.');

        $this->subTitle($pdf, '3.1  Dashboard Overview');
        $this->para($pdf, 'The admin dashboard displays four key metric cards at the top:');
        $metrics = [
            ['Total Institutions', 'Count of all registered institutions (pending + active + inactive).'],
            ['Platform Users',     'Total number of platform-level user accounts.'],
            ['Blood Groups',       'All 8 ABO/Rh combinations supported (A+, A−, B+, B−, AB+, AB−, O+, O−).'],
            ['System Status',      'Live health indicator — green "Online" when all services are healthy.'],
        ];
        foreach ($metrics as $m) {
            $pdf->SetX(20);
            $pdf->SetFont('Helvetica', 'B', 9);
            $pdf->Cell(50, 7, $m[0], 1, 0, 'L');
            $pdf->SetFont('Helvetica', '', 9);
            $pdf->Cell(120, 7, $m[1], 1, 1, 'L');
        }

        $this->subTitle($pdf, '3.2  Institution Management');
        $this->para($pdf, 'The institutions table shows all registered hospitals and blood banks. Each row displays the institution name, type (hospital / blood_bank), current status, and registration date.');
        $this->para($pdf, 'Institution Lifecycle:');
        $lifecycle = [
            'pending   — Institution has registered but awaits admin approval.',
            'approved  — Admin has approved; infrastructure provisioning can begin.',
            'active    — Tenant database provisioned; institution is fully operational.',
            'inactive  — Institution has been suspended or deactivated.',
        ];
        foreach ($lifecycle as $l) $this->bullet($pdf, $l);

        $this->subTitle($pdf, '3.3  Registering a New Institution');
        $this->para($pdf, 'Via API — POST /api/v1/admin/institutions with JSON body:');
        $this->codeBlock($pdf, "POST /api/v1/admin/institutions\nAuthorization: Bearer {token}\nContent-Type: application/json\n\n{\n  \"name\": \"City General Hospital\",\n  \"type\": \"hospital\",\n  \"contact_email\": \"admin@citygeneral.com\",\n  \"contact_phone\": \"021-1234567\",\n  \"address\": \"123 Main Street, Karachi\"\n}");
        $this->para($pdf, 'On success returns HTTP 201 with the institution UUID. The institution starts in pending status.');

        $this->subTitle($pdf, '3.4  Approving an Institution');
        $this->codeBlock($pdf, "POST /api/v1/admin/institutions/{uuid}/approve\nAuthorization: Bearer {token}");
        $this->para($pdf, 'Changes status from pending to approved. After approval, the tenant database must be provisioned (run tenant migrations for that institution\'s isolated database).');

        $this->subTitle($pdf, '3.5  Quick Actions Panel');
        $qa = [
            ['Register Institution', 'Open the institution registration form.'],
            ['Add Platform User',    'Create a new platform-level user account.'],
            ['Approve Pending',      'Shortcut to view and approve pending institutions.'],
            ['View Audit Log',       'Browse the central audit trail of all admin actions.'],
            ['Manage Roles',         'Assign or revoke Spatie Permission roles and permissions.'],
            ['Outbox Events',        'Monitor the transactional outbox for cross-database event delivery.'],
        ];
        foreach ($qa as $q) {
            $pdf->SetX(20);
            $pdf->SetFont('Helvetica', 'B', 9);
            $pdf->Cell(55, 7, $q[0], 1, 0);
            $pdf->SetFont('Helvetica', '', 9);
            $pdf->Cell(115, 7, $q[1], 1, 1);
        }

        $this->subTitle($pdf, '3.6  API Token Management');
        $this->para($pdf, 'The admin dashboard displays the first 30 characters of your active Bearer token with a "Copy Token" button. Use this token in Postman, curl, or any API client by adding the header: Authorization: Bearer {token}');

        $this->subTitle($pdf, '3.7  Platform Users');
        $this->para($pdf, 'Platform users are stored in the central database (bloodbank_central.platform_users). Each user has a UUID, name, email, hashed password, is_platform_admin flag, and status. Users are linked to institutions via institution_memberships with specific roles per institution.');

        $this->subTitle($pdf, '3.8  Donor Registry (Central)');
        $this->para($pdf, 'The central donors table stores national identity information only — specifically a keyed HMAC of the donor CNIC. No plaintext national IDs, no health information. Full clinical donor records (blood group, medical history, donation records) are stored only in the institution\'s tenant database.');

        $this->subTitle($pdf, '3.9  Consent Records');
        $this->para($pdf, 'Every donor consent is recorded in the central consent_records table with the donor UUID, institution UUID, consent type, consent text at time of signing, and timestamp. Consent records are immutable once created.');

        // ── 4. HOSPITAL STAFF ─────────────────────────────────────────
        $pdf->AddPage();
        $this->chapterTitle($pdf, '4', 'Hospital Staff Portal');
        $this->para($pdf, 'URL: http://localhost/hospital/dashboard');
        $this->para($pdf, 'The Hospital Staff Portal provides institution-scoped access to manage blood inventory, donors, donations, blood requests and transfusions. All data is isolated to the logged-in user\'s institution.');

        $this->subTitle($pdf, '4.1  Dashboard Stats');
        $stats2 = [
            ['Available Units',   'Blood units with status = available, ready for transfusion.'],
            ['Expiring Soon',     'Units expiring within the next 7 days — requires urgent use or disposal.'],
            ['Active Requests',   'Blood requests with status = pending or approved, awaiting fulfillment.'],
            ['Low Stock Alerts',  'Count of blood group/component combinations below the minimum threshold (5 units).'],
        ];
        foreach ($stats2 as $s) {
            $pdf->SetX(20);
            $pdf->SetFont('Helvetica', 'B', 9);
            $pdf->Cell(45, 7, $s[0], 1, 0);
            $pdf->SetFont('Helvetica', '', 9);
            $pdf->Cell(125, 7, $s[1], 1, 1);
        }

        $this->subTitle($pdf, '4.2  Blood Inventory Grid');
        $this->para($pdf, 'The inventory grid shows real-time unit counts for all 8 blood groups (A+, A−, B+, B−, AB+, AB−, O+, O−) with colour coding:');
        $this->bullet($pdf, 'Red border  — critically low (fewer than 5 units available)');
        $this->bullet($pdf, 'Normal border — adequate stock');
        $this->para($pdf, 'Below the grid, inventory by component breaks down stock into: Whole Blood, Packed RBC, Platelets, Plasma, and Cryoprecipitate.');

        $this->subTitle($pdf, '4.3  Donor Management');
        $this->para($pdf, 'Register a Local Donor — POST /api/v1/donors');
        $this->codeBlock($pdf, "POST /api/v1/donors\nAuthorization: Bearer {token}\n\n{\n  \"first_name\": \"Ali\",\n  \"last_name\": \"Hassan\",\n  \"date_of_birth\": \"1990-03-15\",\n  \"blood_group_id\": 1,\n  \"cnic_hmac\": \"<computed-hmac>\",\n  \"gender\": \"male\",\n  \"phone\": \"0300-1234567\"\n}");
        $this->para($pdf, 'The CNIC is never stored as plaintext — only a server-side keyed HMAC is stored to enable de-duplication without exposing the actual ID number.');

        $this->para($pdf, 'Report Donor History (Unverified) — POST /api/v1/donors/{uuid}/reported-history');
        $this->para($pdf, 'Donors can self-report previous donations at other institutions. These records are marked as UNVERIFIED until confirmed by a blood bank professional. They must NOT independently determine final medical eligibility.');

        $this->subTitle($pdf, '4.4  Donor Eligibility Screening');
        $this->para($pdf, 'Before each donation, a screening must be completed — POST /api/v1/screenings (tenant route).');
        $this->para($pdf, 'Screening captures:');
        $screening = ['Weight (minimum 50 kg required)', 'Haemoglobin level', 'Blood pressure (systolic and diastolic)', 'Pulse rate', 'Temperature', 'Last donation date and interval check (minimum 56 days)', 'Medication history', 'Recent illness or fever', 'Pregnancy status (for female donors)', 'Travel history to high-risk areas'];
        foreach ($screening as $s) $this->bullet($pdf, $s);
        $this->infoBox($pdf, 'Clinical note: All eligibility rules (minimum intervals, Hb thresholds, weight limits) are configurable, versioned and must be approved by qualified clinical professionals. The software enforces configured rules but does not replace clinical judgment. A trained professional must make the final eligibility determination.');

        $this->subTitle($pdf, '4.5  Recording a Donation');
        $this->codeBlock($pdf, "POST /api/v1/donations\nAuthorization: Bearer {token}\n\n{\n  \"donor_uuid\": \"<uuid>\",\n  \"screening_uuid\": \"<uuid>\",\n  \"blood_group_id\": 1,\n  \"volume_ml\": 450,\n  \"collection_date\": \"2026-12-16\",\n  \"bag_number\": \"BAG-2026-001\"\n}");
        $this->para($pdf, 'On creation, the blood unit is placed in QUARANTINE status automatically. It cannot be issued until testing is complete and the unit is released.');

        $this->subTitle($pdf, '4.6  Blood Unit Lifecycle');
        $lifecycle2 = [
            ['quarantine', 'Freshly collected — awaiting laboratory testing.'],
            ['testing',    'Sent to lab — tests in progress (HIV, Hepatitis B/C, Syphilis, Malaria, etc.).'],
            ['available',  'All tests passed — unit is cleared for transfusion.'],
            ['reserved',   'Unit has been reserved for a specific blood request.'],
            ['issued',     'Unit has been transfused to a patient.'],
            ['discarded',  'Unit failed testing or expired — permanently removed from inventory.'],
        ];
        $headers = [['Status', 'Description']];
        foreach ($lifecycle2 as $l) $headers[] = $l;
        $this->table($pdf, $headers);

        $this->subTitle($pdf, '4.7  Inventory Management');
        $this->para($pdf, 'GET /api/v1/inventory — Returns paginated list of available blood units with blood group, component type, collection date, expiry date and status.');
        $this->para($pdf, 'POST /api/v1/blood-units/{uuid}/reserve — Reserves a specific unit for a blood request using row-level locking (SELECT ... FOR UPDATE) to prevent double-issue in concurrent environments.');

        $this->subTitle($pdf, '4.8  Blood Requests');
        $this->para($pdf, 'POST /api/v1/blood-requests — Submit a new blood request.');
        $this->codeBlock($pdf, "POST /api/v1/blood-requests\nAuthorization: Bearer {token}\n\n{\n  \"patient_name\": \"Patient A\",\n  \"blood_group_id\": 1,\n  \"component\": \"whole_blood\",\n  \"units_required\": 2,\n  \"urgency\": \"routine\",\n  \"idempotency_key\": \"REQ-20261216-001\"\n}");
        $this->para($pdf, 'Blood requests are idempotent — submitting the same idempotency_key twice returns the existing request rather than creating a duplicate. Urgency levels: routine, urgent, emergency.');
        $this->para($pdf, 'GET /api/v1/blood-requests — List all requests for the institution, with filtering by status, blood group, and date range.');
        $this->para($pdf, 'GET /api/v1/blood-requests/{uuid} — View a specific blood request with full detail including reserved units and fulfillment status.');

        $this->subTitle($pdf, '4.9  Transfusion Records');
        $this->para($pdf, 'When a blood unit is issued to a patient, a transfusion record is created linking the blood unit UUID, patient record, requesting physician, and administration timestamp. Any adverse reactions are recorded with severity classification and outcome.');

        // ── 5. DONOR PORTAL ───────────────────────────────────────────
        $pdf->AddPage();
        $this->chapterTitle($pdf, '5', 'Donor Portal');
        $this->para($pdf, 'URL: http://localhost/donor/dashboard');
        $this->para($pdf, 'The Donor Portal gives blood donors a personal view of their donation history, eligibility status, and nearby donation centers. It is designed to be mobile-friendly with a bottom navigation bar on small screens.');

        $this->subTitle($pdf, '5.1  Profile Card');
        $this->para($pdf, 'The top of the donor dashboard shows:');
        $profile = ['Full name and email address', 'Blood group badge (e.g., A+) in red', 'Last donation date', 'Total lifetime donations', 'Estimated lives saved (each donation = 3 lives)', 'Days until next eligible donation (56-day minimum interval)', 'Eligibility status badge (Eligible / Not Eligible / Check Required)'];
        foreach ($profile as $p) $this->bullet($pdf, $p);

        $this->subTitle($pdf, '5.2  Donation Statistics');
        $this->para($pdf, 'Three stat cards display:');
        $this->bullet($pdf, 'Total Donations — Lifetime count of verified donations.');
        $this->bullet($pdf, 'Lives Impacted  — Estimated lives saved (donations x 3).');
        $this->bullet($pdf, 'Next Eligible   — Date when the donor becomes eligible again based on the 56-day interval rule.');

        $this->subTitle($pdf, '5.3  Eligibility Check Panel');
        $this->para($pdf, 'A visual eligibility checklist shows traffic-light indicators (green / amber / red) for each criterion:');
        $elig = ['Last donation interval (minimum 56 days)', 'Haemoglobin level within acceptable range', 'No recent illness or fever reported', 'No disqualifying medications', 'Blood pressure check (requires in-person confirmation)'];
        foreach ($elig as $e) $this->bullet($pdf, $e);
        $this->infoBox($pdf, 'Disclaimer shown to donors: Eligibility displayed here is indicative only. Final eligibility is determined by qualified health professionals at the donation center. Do not rely solely on this indicator.');

        $this->subTitle($pdf, '5.4  Donation History');
        $this->para($pdf, 'A table lists all past donations with:');
        $this->bullet($pdf, 'Donation date');
        $this->bullet($pdf, 'Blood group collected');
        $this->bullet($pdf, 'Status (Verified / Pending / Unverified self-reported)');
        $this->para($pdf, 'Self-reported donations from other institutions appear with an Unverified badge until confirmed by a blood bank professional.');

        $this->subTitle($pdf, '5.5  Nearby Donation Centers');
        $this->para($pdf, 'Shows a list of registered institutions close to the donor\'s location, with:');
        $this->bullet($pdf, 'Institution name and distance');
        $this->bullet($pdf, 'Opening status (Open Now / Closed)');
        $this->bullet($pdf, '"Book Slot" button linking to the appointment system');

        $this->subTitle($pdf, '5.6  Scheduling a Donation');
        $this->para($pdf, 'Donors click "Donate Now" or "Schedule Donation" to book an appointment at a nearby center. The system checks eligibility before allowing a booking to be confirmed.');

        // ── 6. API REFERENCE ──────────────────────────────────────────
        $pdf->AddPage();
        $this->chapterTitle($pdf, '6', 'API Reference');
        $this->para($pdf, 'Base URL: http://localhost/api/v1/');
        $this->para($pdf, 'All API endpoints accept and return JSON. Set the Accept: application/json header on every request. Authenticated endpoints require: Authorization: Bearer {token}');

        $this->subTitle($pdf, '6.1  Authentication Endpoints');
        $endpoints = [
            ['Method', 'Endpoint',                 'Auth', 'Description'],
            ['POST',   '/auth/login',               'No',   'Login — returns Bearer token and user details'],
            ['GET',    '/auth/me',                  'Yes',  'Returns the authenticated user\'s profile'],
            ['POST',   '/auth/logout',              'Yes',  'Revokes the current Bearer token'],
        ];
        $this->apiTable($pdf, $endpoints);

        $this->para($pdf, 'Login request body:');
        $this->codeBlock($pdf, "{ \"email\": \"admin@bloodbank.local\", \"password\": \"Admin@123456\" }");
        $this->para($pdf, 'Login response:');
        $this->codeBlock($pdf, "{\n  \"data\": {\n    \"token\": \"1|abc123...\",\n    \"name\": \"Super Admin\",\n    \"is_platform_admin\": true,\n    \"preferred_locale\": \"en\"\n  }\n}");

        $this->subTitle($pdf, '6.2  Admin Endpoints (Auth Required)');
        $admin_ep = [
            ['Method', 'Endpoint',                                    'Description'],
            ['GET',    '/admin/institutions',                          'List all institutions (paginated)'],
            ['POST',   '/admin/institutions',                          'Register a new institution'],
            ['POST',   '/admin/institutions/{uuid}/approve',           'Approve a pending institution'],
            ['POST',   '/admin/institutions/{uuid}/activate',          'Activate an approved institution'],
        ];
        $this->apiTable($pdf, $admin_ep);

        $this->subTitle($pdf, '6.3  Tenant Endpoints (Auth + Tenant Resolve Required)');
        $this->para($pdf, 'These endpoints require both a valid Bearer token AND an active institution membership. The institution is resolved from the verified domain mapping — not from any request parameter.');
        $tenant_ep = [
            ['Method', 'Endpoint',                           'Description'],
            ['GET',    '/health',                             'Tenant database health check'],
            ['POST',   '/donors',                             'Register a local donor'],
            ['GET',    '/donors/{uuid}',                      'Get donor details'],
            ['POST',   '/donors/{uuid}/reported-history',     'Add self-reported donation (unverified)'],
            ['POST',   '/donations',                          'Record a new blood donation'],
            ['GET',    '/inventory',                          'List available blood units'],
            ['POST',   '/blood-units',                        'Create a blood unit record'],
            ['POST',   '/blood-units/{uuid}/reserve',         'Reserve a blood unit'],
            ['GET',    '/blood-requests',                     'List blood requests'],
            ['POST',   '/blood-requests',                     'Submit a new blood request'],
            ['GET',    '/blood-requests/{uuid}',              'Get blood request detail'],
        ];
        $this->apiTable($pdf, $tenant_ep);

        $this->subTitle($pdf, '6.4  HTTP Response Codes');
        $codes = [
            ['Code', 'Meaning'],
            ['200',  'OK — Request succeeded'],
            ['201',  'Created — Resource was created successfully'],
            ['401',  'Unauthorized — Token missing or expired'],
            ['403',  'Forbidden — Valid token but insufficient permissions'],
            ['404',  'Not Found — Resource does not exist'],
            ['405',  'Method Not Allowed — Wrong HTTP verb for this endpoint'],
            ['422',  'Unprocessable Entity — Validation failed (see errors object in response)'],
            ['429',  'Too Many Requests — Rate limit exceeded (10 requests/minute for auth)'],
            ['500',  'Server Error — Unexpected server-side error'],
        ];
        $this->table($pdf, $codes);

        $this->subTitle($pdf, '6.5  Error Response Format');
        $this->codeBlock($pdf, "{\n  \"message\": \"The given data was invalid.\",\n  \"errors\": {\n    \"email\": [\"The email field is required.\"]\n  }\n}");

        $this->subTitle($pdf, '6.6  Using with Postman / curl');
        $this->para($pdf, 'Example curl login:');
        $this->codeBlock($pdf, "curl -X POST http://localhost/api/v1/auth/login \\\n  -H \"Content-Type: application/json\" \\\n  -H \"Accept: application/json\" \\\n  -d '{\"email\":\"admin@bloodbank.local\",\"password\":\"Admin@123456\"}'");
        $this->para($pdf, 'Example curl authenticated request:');
        $this->codeBlock($pdf, "curl http://localhost/api/v1/admin/institutions \\\n  -H \"Authorization: Bearer YOUR_TOKEN_HERE\" \\\n  -H \"Accept: application/json\"");

        // ── 7. BLOOD GROUPS ───────────────────────────────────────────
        $pdf->AddPage();
        $this->chapterTitle($pdf, '7', 'Blood Groups & Compatibility');

        $this->subTitle($pdf, '7.1  Supported Blood Groups');
        $bg = [
            ['ID', 'Group', 'Full Name',       'Rh Factor'],
            ['1',  'A+',    'A Positive',       'Positive'],
            ['2',  'A-',    'A Negative',       'Negative'],
            ['3',  'B+',    'B Positive',       'Positive'],
            ['4',  'B-',    'B Negative',       'Negative'],
            ['5',  'AB+',   'AB Positive',      'Positive'],
            ['6',  'AB-',   'AB Negative',      'Negative'],
            ['7',  'O+',    'O Positive',       'Positive'],
            ['8',  'O-',    'O Negative',       'Negative'],
        ];
        $this->table($pdf, $bg);

        $this->subTitle($pdf, '7.2  Compatibility Notes');
        $this->para($pdf, 'O Negative (O-) is the universal donor for red blood cells. AB Positive (AB+) is the universal recipient. Compatibility checks are enforced at the blood request and reservation stage.');
        $this->infoBox($pdf, 'All compatibility rules, storage limits, and testing requirements are configurable by clinical professionals and versioned. The software enforces the configured rules but clinical decisions must always be made by qualified medical staff.');

        $this->subTitle($pdf, '7.3  Blood Components');
        $comps = [
            ['Component',     'Storage',  'Shelf Life', 'Common Use'],
            ['Whole Blood',   '2-6°C',    '21-35 days', 'Acute blood loss, surgery'],
            ['Packed RBC',    '2-6°C',    '42 days',    'Anaemia, surgical blood loss'],
            ['Platelets',     '20-24°C',  '5-7 days',   'Clotting disorders, cancer tx'],
            ['Fresh Plasma',  '-18°C',    '12 months',  'Clotting factor deficiency'],
            ['Cryo',          '-18°C',    '12 months',  'Haemophilia A, von Willebrand'],
        ];
        $this->table($pdf, $comps);

        // ── 8. SECURITY ───────────────────────────────────────────────
        $pdf->AddPage();
        $this->chapterTitle($pdf, '8', 'Security & Compliance');

        $this->subTitle($pdf, '8.1  Authentication & Tokens');
        $this->bullet($pdf, 'All API endpoints (except login) require a valid Bearer token issued by Laravel Sanctum.');
        $this->bullet($pdf, 'Tokens are stored in the personal_access_tokens table of the central database.');
        $this->bullet($pdf, 'Each token is hashed with SHA-256 before storage — the plaintext token is never stored.');
        $this->bullet($pdf, 'Tokens expire after the configured TTL and are revoked on logout.');
        $this->bullet($pdf, 'Rate limiting: auth endpoints are throttled at 10 requests per minute.');

        $this->subTitle($pdf, '8.2  Donor Identity Privacy');
        $this->bullet($pdf, 'Donor CNICs (national ID numbers) are NEVER stored as plaintext.');
        $this->bullet($pdf, 'Only a keyed HMAC (server-side secret key + CNIC) is stored to enable de-duplication.');
        $this->bullet($pdf, 'Patient names and sensitive health data are NEVER placed in network events or logs.');
        $this->bullet($pdf, 'Detailed screening answers and test results are stored only in the tenant database.');

        $this->subTitle($pdf, '8.3  Tenant Isolation');
        $this->bullet($pdf, 'Each institution\'s clinical data is in a completely separate MySQL database.');
        $this->bullet($pdf, 'The active tenant is resolved from server-side domain mapping — never from client-supplied parameters.');
        $this->bullet($pdf, 'Tenant database credentials are resolved via a secret manager interface (LocalDevSecretResolver reads from .env in development; production must use a real secret manager).');
        $this->bullet($pdf, 'Tenant DB passwords are NEVER stored in the central database.');

        $this->subTitle($pdf, '8.4  Audit Logging');
        $this->bullet($pdf, 'All significant admin actions are logged to central_audit_logs (actor UUID, action, target, IP, timestamp).');
        $this->bullet($pdf, 'Tenant-level actions (donations, blood requests, issues) are logged to the tenant audit_logs table.');
        $this->bullet($pdf, 'Logs are append-only — no log entry can be modified after creation.');
        $this->bullet($pdf, 'Passwords, tokens, and health information are NEVER included in log entries.');

        $this->subTitle($pdf, '8.5  Idempotency');
        $this->bullet($pdf, 'Blood requests include an idempotency_key field. Submitting the same key twice returns the existing request — no duplicate is created.');
        $this->bullet($pdf, 'Blood unit reservation uses SELECT ... FOR UPDATE row-level locking to prevent concurrent double-issue.');
        $this->bullet($pdf, 'Outbox event consumers are idempotent — receiving the same event twice does not create duplicate records.');

        $this->subTitle($pdf, '8.6  Production Checklist');
        $checks = [
            'Change all default passwords immediately',
            'Set APP_KEY to a unique 32-byte random key',
            'Set APP_ENV=production and APP_DEBUG=false',
            'Configure a real secret manager (AWS Secrets Manager, Azure Key Vault, etc.)',
            'Enable HTTPS / TLS for all traffic',
            'Configure proper CORS origins (not wildcard)',
            'Set up regular encrypted database backups',
            'Enable MySQL SSL for all database connections',
            'Review and restrict institution_domains entries',
            'Configure proper log retention and rotation',
        ];
        foreach ($checks as $c) $this->bullet($pdf, $c);

        // ── 9. TROUBLESHOOTING ────────────────────────────────────────
        $pdf->AddPage();
        $this->chapterTitle($pdf, '9', 'Troubleshooting');

        $issues = [
            [
                'Problem',  'Method Not Allowed (HTTP 405)',
                'Cause',    'Visiting an API endpoint (e.g., /api/v1/auth/login) in the browser causes a GET request to a POST-only route.',
                'Fix',      'Use Postman, curl, or the web login form at http://localhost/login instead of typing API URLs directly into the browser.',
            ],
            [
                'Problem',  'Blank or error page after login',
                'Cause',    'The login form JS expects the token at json.data.token but an older version looked at json.token.',
                'Fix',      'Hard-refresh the browser (Ctrl+Shift+R) to clear cached JS. The API response is wrapped in { data: { token, ... } }.',
            ],
            [
                'Problem',  'Dashboard shows "Loading..." forever',
                'Cause',    'Bearer token missing or expired; or the API returned a non-JSON error.',
                'Fix',      'Sign out and sign in again to get a fresh token. Check the browser\'s Developer Tools (F12) Network tab for the failing API call.',
            ],
            [
                'Problem',  'Stack overflow / PHP crash (exit code 253)',
                'Cause',    'Sanctum guard set to [\'api\'] causing infinite recursion: api guard -> Sanctum -> api guard.',
                'Fix',      'In AppServiceProvider: config([\'sanctum.guard\' => []]). Already applied in this installation.',
            ],
            [
                'Problem',  'Tenant migration fails',
                'Cause',    'LOCAL_TENANT_DATABASE env variable not set, so the tenant connection has database=null.',
                'Fix',      'Set LOCAL_TENANT_DATABASE, LOCAL_TENANT_USERNAME, LOCAL_TENANT_PASSWORD in .env and re-run migrations.',
            ],
            [
                'Problem',  'Site not loading on http://localhost',
                'Cause',    'Apache VirtualHost not configured or XAMPP Apache not running.',
                'Fix',      'Start XAMPP Apache. Check httpd-vhosts.conf has the VirtualHost block pointing to D:/TZS Work/Bloodbank/public.',
            ],
        ];
        foreach ($issues as $issue) {
            $pdf->SetFont('Helvetica', 'B', 10);
            $pdf->SetFillColor(255, 240, 240);
            $pdf->SetX(20);
            $pdf->Cell(170, 7, $issue[1], 1, 1, 'L', true);
            $pdf->SetFillColor(255, 255, 255);
            $pdf->SetFont('Helvetica', 'B', 9);
            $pdf->SetX(20);
            $pdf->Cell(20, 6, 'Cause:', 0, 0);
            $pdf->SetFont('Helvetica', '', 9);
            $pdf->MultiCell(150, 6, $issue[3], 0, 'L');
            $pdf->SetX(20);
            $pdf->SetFont('Helvetica', 'B', 9);
            $pdf->Cell(20, 6, 'Fix:', 0, 0);
            $pdf->SetFont('Helvetica', '', 9);
            $pdf->MultiCell(150, 6, $issue[5], 0, 'L');
            $pdf->Ln(3);
        }

        $this->subTitle($pdf, 'Clearing Caches');
        $this->codeBlock($pdf, "php artisan view:clear\nphp artisan route:clear\nphp artisan config:clear\nphp artisan cache:clear");

        // ── BACK COVER ────────────────────────────────────────────────
        $pdf->AddPage();
        $pdf->SetFillColor(224, 16, 32);
        $pdf->Rect(0, 0, 210, 297, 'F');
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('Helvetica', 'B', 24);
        $pdf->SetXY(20, 110);
        $pdf->Cell(170, 14, 'Blood Donation', 0, 1, 'C');
        $pdf->SetFont('Helvetica', 'B', 24);
        $pdf->SetX(20);
        $pdf->Cell(170, 14, 'Management System', 0, 1, 'C');
        $pdf->SetFont('Helvetica', '', 11);
        $pdf->SetXY(20, 150);
        $pdf->Cell(170, 8, 'Saving Lives Through Smarter Blood Banking', 0, 1, 'C');
        $pdf->SetFont('Helvetica', '', 9);
        $pdf->SetXY(20, 175);
        $pdf->Cell(170, 6, 'http://localhost', 0, 1, 'C');
        $pdf->SetFont('Helvetica', '', 8);
        $pdf->SetXY(20, 265);
        $pdf->Cell(170, 6, 'Blood Donation Management System  |  User Guide v1.0  |  December 2026', 0, 1, 'C');

        // ── OUTPUT ────────────────────────────────────────────────────
        return response($pdf->Output('S'), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="BloodBank-UserGuide.pdf"',
        ]);
    }

    // ── HELPERS ───────────────────────────────────────────────────────

    private function sectionTitle(\FPDF $pdf, string $text): void
    {
        $pdf->SetFont('Helvetica', 'B', 16);
        $pdf->SetTextColor(224, 16, 32);
        $pdf->Cell(0, 10, $text, 0, 1, 'L');
        $pdf->SetDrawColor(224, 16, 32);
        $pdf->SetLineWidth(0.5);
        $pdf->Line(20, $pdf->GetY(), 190, $pdf->GetY());
        $pdf->Ln(4);
        $pdf->SetTextColor(17, 17, 17);
        $pdf->SetDrawColor(0, 0, 0);
        $pdf->SetLineWidth(0.2);
    }

    private function chapterTitle(\FPDF $pdf, string $num, string $text): void
    {
        $pdf->SetFillColor(224, 16, 32);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('Helvetica', 'B', 13);
        $pdf->Cell(170, 10, "  {$num}.  {$text}", 0, 1, 'L', true);
        $pdf->SetTextColor(17, 17, 17);
        $pdf->Ln(4);
    }

    private function subTitle(\FPDF $pdf, string $text): void
    {
        $pdf->Ln(2);
        $pdf->SetFont('Helvetica', 'B', 10);
        $pdf->SetTextColor(17, 17, 17);
        $pdf->SetFillColor(245, 245, 245);
        $pdf->Cell(170, 7, "  {$text}", 0, 1, 'L', true);
        $pdf->Ln(1);
    }

    private function para(\FPDF $pdf, string $text): void
    {
        $pdf->SetFont('Helvetica', '', 9);
        $pdf->SetTextColor(50, 50, 50);
        $pdf->SetX(20);
        $pdf->MultiCell(170, 5, $text, 0, 'L');
        $pdf->Ln(1);
    }

    private function bullet(\FPDF $pdf, string $text): void
    {
        $pdf->SetFont('Helvetica', '', 9);
        $pdf->SetTextColor(50, 50, 50);
        $pdf->SetX(24);
        $pdf->Cell(5, 5, chr(149), 0, 0);
        $pdf->MultiCell(161, 5, $text, 0, 'L');
    }

    private function codeBlock(\FPDF $pdf, string $code): void
    {
        $pdf->SetFillColor(30, 41, 59);
        $pdf->SetTextColor(148, 163, 184);
        $pdf->SetFont('Courier', '', 7.5);
        $pdf->SetX(20);
        $pdf->MultiCell(170, 4.5, $code, 0, 'L', true);
        $pdf->SetTextColor(17, 17, 17);
        $pdf->Ln(2);
    }

    private function infoBox(\FPDF $pdf, string $text): void
    {
        $pdf->SetFillColor(255, 248, 220);
        $pdf->SetDrawColor(230, 180, 0);
        $pdf->SetTextColor(100, 70, 0);
        $pdf->SetFont('Helvetica', 'BI', 8.5);
        $pdf->SetX(20);
        $pdf->MultiCell(170, 5, chr(9888) . '  ' . $text, 1, 'L', true);
        $pdf->SetTextColor(17, 17, 17);
        $pdf->SetDrawColor(0, 0, 0);
        $pdf->Ln(2);
    }

    private function table(\FPDF $pdf, array $rows): void
    {
        $isHeader = true;
        $cols     = count($rows[0]);
        $w        = (int) floor(170 / $cols);
        foreach ($rows as $row) {
            $pdf->SetX(20);
            if ($isHeader) {
                $pdf->SetFillColor(224, 16, 32);
                $pdf->SetTextColor(255, 255, 255);
                $pdf->SetFont('Helvetica', 'B', 8);
                $isHeader = false;
            } else {
                $pdf->SetFillColor(255, 255, 255);
                $pdf->SetTextColor(50, 50, 50);
                $pdf->SetFont('Helvetica', '', 8);
            }
            foreach ($row as $cell) {
                $pdf->Cell($w, 6, $cell, 1, 0, 'L', true);
            }
            $pdf->Ln();
        }
        $pdf->Ln(2);
    }

    private function apiTable(\FPDF $pdf, array $rows): void
    {
        $isHeader = true;
        $widths   = [15, 75, 12, 68];
        foreach ($rows as $row) {
            $pdf->SetX(20);
            if ($isHeader) {
                $pdf->SetFillColor(224, 16, 32);
                $pdf->SetTextColor(255, 255, 255);
                $pdf->SetFont('Helvetica', 'B', 8);
                $isHeader = false;
                foreach (array_values($row) as $i => $cell) {
                    $pdf->Cell($widths[$i] ?? 40, 6, $cell, 1, 0, 'L', true);
                }
            } else {
                $pdf->SetFillColor(255, 255, 255);
                $pdf->SetTextColor(50, 50, 50);
                $method = $row[0] ?? '';
                // Method colour
                if ($method === 'GET') {
                    $pdf->SetFillColor(20, 83, 45);
                    $pdf->SetTextColor(134, 239, 172);
                } elseif ($method === 'POST') {
                    $pdf->SetFillColor(30, 58, 138);
                    $pdf->SetTextColor(147, 197, 253);
                }
                $pdf->SetFont('Helvetica', 'B', 8);
                $pdf->Cell($widths[0], 6, $method, 1, 0, 'C', true);
                $pdf->SetFillColor(255, 255, 255);
                $pdf->SetTextColor(50, 50, 50);
                $pdf->SetFont('Courier', '', 7.5);
                $pdf->Cell($widths[1], 6, $row[1] ?? '', 1, 0, 'L', true);
                if (count($row) === 4) {
                    $pdf->SetFont('Helvetica', '', 8);
                    $pdf->Cell($widths[2], 6, $row[2] ?? '', 1, 0, 'C', true);
                    $pdf->Cell($widths[3], 6, $row[3] ?? '', 1, 0, 'L', true);
                } else {
                    $pdf->SetFont('Helvetica', '', 8);
                    $pdf->Cell($widths[1] + $widths[2], 6, $row[2] ?? '', 1, 0, 'L', true);
                }
            }
            $pdf->Ln();
        }
        $pdf->Ln(2);
    }
}
