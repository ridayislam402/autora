<?php
/**
 * AUTORA - Premium Automotive & Car Showroom Website
 * Configuration File
 */

// Start Output Buffering early to prevent "headers already sent"
if (!ob_get_level()) {
    ob_start();
}

// Start Session early before any output
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}

// Prevent direct script access if needed
if (!defined('AUTORA_ROOT')) {
    define('AUTORA_ROOT', dirname(__DIR__));
}

// Environment & Base URL
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
$script_name = $_SERVER['SCRIPT_NAME'] ?? '';
$raw_dir = dirname($script_name);
$clean_dir = str_replace('\\', '/', $raw_dir);
// Strip any /admin segment from the end of script path so BASE_URL always points to the project root
$clean_dir = preg_replace('#/admin(/.*)?$#i', '', $clean_dir);
$clean_dir = preg_replace('#^\.+/#', '', $clean_dir);
if ($clean_dir === '.' || $clean_dir === '/' || $clean_dir === '') {
    $clean_dir = '';
} else {
    $clean_dir = '/' . trim($clean_dir, '/');
}
$base_url = rtrim($protocol . $host . $clean_dir, '/');

define('BASE_URL', $base_url);
define('ASSETS_URL', BASE_URL . '/assets');

// Brand & Showroom Information
define('SITE_NAME', 'AUTORA');
define('SITE_TAGLINE', 'Drive Beyond Ordinary');
define('SITE_TITLE', 'AUTORA — Luxury Automotive & Car Showroom');
define('SITE_DESCRIPTION', 'Bangladesh\'s premier automotive destination for bespoke luxury, reconditioned, and exotic vehicles. Experience timeless design and refined performance in Dhaka.');

// Contact Details (Dhaka, Bangladesh)
define('SHOWROOM_HOTLINE', '+880 1765-571602');
define('SHOWROOM_HOTLINE_TEL', '+8801765571602');
define('SHOWROOM_WHATSAPP', '+880 1765-571602');
define('SHOWROOM_WHATSAPP_LINK', 'https://wa.me/8801765571602?text=' . urlencode('Hello AUTORA, I am interested in inquiring about a vehicle.'));
define('SHOWROOM_EMAIL', 'concierge@autora-bd.com');
define('SHOWROOM_ADDRESS_GULSHAN', 'Road 11, Block D, Gulshan-2, Dhaka 1212, Bangladesh');
define('SHOWROOM_ADDRESS_TEJGAON', '248/A Tejgaon Industrial Area, Dhaka 1208, Bangladesh');
define('SHOWROOM_HOURS', 'Sat – Thu: 10:00 AM – 9:00 PM | Fri: 3:00 PM – 9:00 PM');

// Portfolio Credit
define('PORTFOLIO_CREDIT_TEXT', 'Designed & Developed by Webmaker');
define('PORTFOLIO_CREDIT_URL', 'https://trywebmaker.com/');

// Currency
define('CURRENCY_SYMBOL', '৳');
define('CURRENCY_CODE', 'BDT');

/**
 * Format price in Bangladeshi style (Crore / Lakh or comma format)
 */
function formatBDT($amount, $full = false) {
    if ($amount >= 10000000) {
        $crore = $amount / 10000000;
        return CURRENCY_SYMBOL . ' ' . number_format($crore, 2) . ' Crore';
    } elseif ($amount >= 100000) {
        $lakh = $amount / 100000;
        return CURRENCY_SYMBOL . ' ' . number_format($lakh, 2) . ' Lakh';
    } else {
        return CURRENCY_SYMBOL . ' ' . number_format($amount);
    }
}
