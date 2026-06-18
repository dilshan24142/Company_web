<?php
// ========================================================
// AwesomeSoftware.lk — Database & App Configuration
// ========================================================
// For InfinityFree: set DB_HOST to "sql" + your assigned host
// ========================================================

define('DB_HOST', 'localhost');          // InfinityFree: e.g. sql305.infinityfree.com
define('DB_NAME', 'awesomesoftware_db'); // Your DB name on InfinityFree panel
define('DB_USER', 'root');               // Your DB username
define('DB_PASS', '');                   // Your DB password

define('SITE_NAME', 'AwesomeSoftware.lk');
define('SITE_URL',  'http://localhost/awesomesoftware'); // Change to your domain

// Gmail SMTP (for PHPMailer) — set your Gmail App Password
define('MAIL_HOST',     'smtp.gmail.com');
define('MAIL_PORT',     587);
define('MAIL_USER',     'awesomesoftware@gmail.com');
define('MAIL_PASS',     'YOUR_GMAIL_APP_PASSWORD');  // Gmail App Password
define('MAIL_FROM',     'awesomesoftware@gmail.com');
define('MAIL_FROM_NAME','AwesomeSoftware.lk Careers');
define('MAIL_TO',       'awesomesoftware@gmail.com'); // Applications arrive here

// Upload settings
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

// Timezone
date_default_timezone_set('Asia/Colombo');

// ── PDO Connection ──────────────────────────────────────
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER, DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            die('<h2 style="font-family:sans-serif;color:#c00;padding:2rem">Database connection failed. Please check config.php.<br><small>' . htmlspecialchars($e->getMessage()) . '</small></h2>');
        }
    }
    return $pdo;
}

// ── Helpers ─────────────────────────────────────────────
function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

function sanitize(string $s): string { return trim(strip_tags($s)); }

function redirect(string $url): void { header("Location: $url"); exit; }

function formatSalary(int $min, int $max): string {
    return 'LKR ' . number_format($min) . ' – ' . number_format($max) . ' /month';
}

// Start session
if (session_status() === PHP_SESSION_NONE) session_start();
