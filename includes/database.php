<?php
/**
 * AUTORA - Database Connection Handler (PDO MySQL + Fallback)
 * Hostinger Shared Hosting & Local Ready
 */

require_once __DIR__ . '/../config/config.php';

// Database Credentials
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'autora_db');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');

function getDb(): PDO {
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    try {
        // Attempt MySQL connection
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => true,
        ];
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        // If database doesn't exist, try to create it automatically on MySQL
        if (strpos($e->getMessage(), 'Unknown database') !== false || $e->getCode() == 1049) {
            try {
                $rootPdo = new PDO("mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";charset=utf8mb4", DB_USER, DB_PASS);
                $rootPdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                
                // Reconnect to newly created database
                $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
                $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => true,
                ]);

                // Run database.sql
                $sqlFile = dirname(__DIR__) . '/database.sql';
                if (file_exists($sqlFile)) {
                    $sql = file_get_contents($sqlFile);
                    $pdo->exec($sql);
                }
                return $pdo;
            } catch (Exception $inner) {
                // fall through to sqlite fallback
            }
        }

        // SQLite fallback for standalone zero-config preview
        $sqliteDir = dirname(__DIR__) . '/data';
        if (!is_dir($sqliteDir)) {
            @mkdir($sqliteDir, 0777, true);
        }
        $sqliteFile = $sqliteDir . '/autora.sqlite';
        $pdo = new PDO("sqlite:" . $sqliteFile);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        
        // Initialize SQLite schema if empty
        initSqliteFallback($pdo);
        return $pdo;
    }
}

/**
 * Initializes SQLite fallback if MySQL is unavailable
 */
function initSqliteFallback(PDO $pdo) {
    $check = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='vehicles'")->fetch();
    if ($check) return;

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS admins (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT UNIQUE,
            password_hash TEXT,
            full_name TEXT,
            email TEXT,
            role TEXT DEFAULT 'admin',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
        CREATE TABLE IF NOT EXISTS brands (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT,
            slug TEXT UNIQUE,
            country TEXT,
            established INTEGER,
            description TEXT,
            is_featured INTEGER DEFAULT 1
        );
        CREATE TABLE IF NOT EXISTS categories (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT,
            slug TEXT UNIQUE,
            icon TEXT,
            description TEXT,
            display_order INTEGER DEFAULT 0
        );
        CREATE TABLE IF NOT EXISTS vehicles (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT,
            slug TEXT UNIQUE,
            brand_id INTEGER,
            category_id INTEGER,
            model TEXT,
            variant TEXT,
            year_manufacture INTEGER,
            year_registration INTEGER,
            price_bdt INTEGER,
            mileage_km INTEGER,
            fuel_type TEXT,
            transmission TEXT,
            engine_cc INTEGER,
            body_type TEXT,
            exterior_color TEXT,
            interior_color TEXT,
            drive_type TEXT,
            vehicle_condition TEXT,
            auction_grade TEXT,
            chassis_no TEXT,
            description TEXT,
            features TEXT,
            main_image TEXT,
            is_featured INTEGER DEFAULT 0,
            is_popular INTEGER DEFAULT 0,
            status TEXT DEFAULT 'Available',
            views INTEGER DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
        CREATE TABLE IF NOT EXISTS test_drive_requests (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            reference_no TEXT UNIQUE,
            customer_name TEXT,
            phone TEXT,
            email TEXT,
            vehicle_id INTEGER,
            preferred_date TEXT,
            preferred_time TEXT,
            notes TEXT,
            status TEXT DEFAULT 'Pending',
            admin_notes TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
        CREATE TABLE IF NOT EXISTS sell_car_requests (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            reference_no TEXT UNIQUE,
            owner_name TEXT,
            phone TEXT,
            email TEXT,
            brand TEXT,
            model TEXT,
            year_manufacture INTEGER,
            year_registration INTEGER,
            mileage_km INTEGER,
            asking_price_bdt INTEGER,
            vehicle_condition TEXT,
            description TEXT,
            photos TEXT,
            status TEXT DEFAULT 'Pending',
            admin_notes TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
        CREATE TABLE IF NOT EXISTS inquiries (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            reference_no TEXT UNIQUE,
            name TEXT,
            phone TEXT,
            email TEXT,
            subject TEXT,
            message TEXT,
            vehicle_id INTEGER,
            status TEXT DEFAULT 'New',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
        CREATE TABLE IF NOT EXISTS testimonials (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            customer_name TEXT,
            vehicle_name TEXT,
            rating INTEGER DEFAULT 5,
            review_text TEXT,
            avatar_url TEXT,
            location TEXT,
            is_featured INTEGER DEFAULT 1
        );
        CREATE TABLE IF NOT EXISTS blog_posts (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT,
            slug TEXT UNIQUE,
            category TEXT,
            excerpt TEXT,
            content TEXT,
            featured_image TEXT,
            author TEXT,
            views INTEGER DEFAULT 0,
            published_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
        CREATE TABLE IF NOT EXISTS website_settings (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            setting_key TEXT UNIQUE,
            setting_value TEXT
        );
    ");

    // Insert Default admin in SQLite
    $pdo->exec("INSERT OR IGNORE INTO admins (id, username, password_hash, full_name, email, role)
        VALUES (1, 'admin', '$2y$10\$mAy1LwWqUrh0ICeUt4TDXe8EIEnJxITJgwH5.hNwyBl76ys3hjy16', 'AUTORA Director', 'admin@autora-bd.com', 'superadmin')");
}
