<?php
/**
 * AUTORA - Master Helper Functions
 */

if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/database.php';

/**
 * CSRF Protection
 */
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool {
    if (empty($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Sanitize string input
 */
function sanitize($data): string {
    return htmlspecialchars(trim((string)$data), ENT_QUOTES, 'UTF-8');
}

/**
 * Generate human-readable URL slug
 */
function slugify(string $text): string {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    return strtolower($text ?: 'n-a');
}

/**
 * Generate unique inquiry/booking reference number
 */
function generateReference(string $prefix = 'REF'): string {
    return $prefix . '-' . date('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
}

/**
 * Retrieve Website Setting from DB with fallback
 */
function getSetting(string $key, string $default = ''): string {
    static $settingsCache = null;
    if ($settingsCache === null) {
        try {
            $db = getDb();
            $stmt = $db->query("SELECT setting_key, setting_value FROM website_settings");
            $settingsCache = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
        } catch (Exception $e) {
            $settingsCache = [];
        }
    }
    return $settingsCache[$key] ?? $default;
}

/**
 * Query Vehicles with Advanced Dynamic Filters
 */
function getVehicles(array $filters = [], ?int $limit = null, int $offset = 0): array {
    $db = getDb();
    $sql = "SELECT v.*, b.name AS brand_name, b.slug AS brand_slug, c.name AS category_name, c.slug AS category_slug 
            FROM vehicles v
            LEFT JOIN brands b ON v.brand_id = b.id
            LEFT JOIN categories c ON v.category_id = c.id
            WHERE 1=1";
    $params = [];

    if (!empty($filters['status'])) {
        $sql .= " AND v.status = :status";
        $params['status'] = $filters['status'];
    }

    if (!empty($filters['brand_id'])) {
        $sql .= " AND v.brand_id = :brand_id";
        $params['brand_id'] = (int)$filters['brand_id'];
    } elseif (!empty($filters['brand'])) {
        $sql .= " AND (b.slug = :brand_slug OR b.name = :brand_name)";
        $params['brand_slug'] = $filters['brand'];
        $params['brand_name'] = $filters['brand'];
    }

    if (!empty($filters['category_id'])) {
        $sql .= " AND v.category_id = :category_id";
        $params['category_id'] = (int)$filters['category_id'];
    } elseif (!empty($filters['category'])) {
        $sql .= " AND (c.slug = :cat_slug OR c.name = :cat_name)";
        $params['cat_slug'] = $filters['category'];
        $params['cat_name'] = $filters['category'];
    }

    if (!empty($filters['body_type'])) {
        if ($filters['body_type'] === 'Hybrid') {
            $sql .= " AND (v.body_type = 'Hybrid' OR v.fuel_type LIKE '%Hybrid%')";
        } elseif ($filters['body_type'] === 'Electric') {
            $sql .= " AND (v.body_type = 'Electric' OR v.fuel_type LIKE '%Electric%' OR v.fuel_type LIKE '%EV%')";
        } else {
            $sql .= " AND v.body_type = :body_type";
            $params['body_type'] = $filters['body_type'];
        }
    }

    if (!empty($filters['condition'])) {
        $sql .= " AND v.vehicle_condition = :condition";
        $params['condition'] = $filters['condition'];
    }

    if (!empty($filters['keyword'])) {
        $sql .= " AND (v.title LIKE :kw1 OR v.model LIKE :kw2 OR v.variant LIKE :kw3 OR b.name LIKE :kw4)";
        $kwVal = '%' . $filters['keyword'] . '%';
        $params['kw1'] = $kwVal;
        $params['kw2'] = $kwVal;
        $params['kw3'] = $kwVal;
        $params['kw4'] = $kwVal;
    }

    // Price Range Filter (in BDT)
    if (!empty($filters['price_range'])) {
        switch ($filters['price_range']) {
            case 'under_50l':
                $sql .= " AND v.price_bdt < 5000000";
                break;
            case '50l_1cr':
                $sql .= " AND v.price_bdt >= 5000000 AND v.price_bdt <= 10000000";
                break;
            case '1cr_3cr':
                $sql .= " AND v.price_bdt > 10000000 AND v.price_bdt <= 30000000";
                break;
            case 'above_3cr':
                $sql .= " AND v.price_bdt > 30000000";
                break;
        }
    }

    if (isset($filters['min_price']) && is_numeric($filters['min_price'])) {
        $sql .= " AND v.price_bdt >= :min_price";
        $params['min_price'] = (int)$filters['min_price'];
    }
    if (isset($filters['max_price']) && is_numeric($filters['max_price'])) {
        $sql .= " AND v.price_bdt <= :max_price";
        $params['max_price'] = (int)$filters['max_price'];
    }

    if (!empty($filters['year'])) {
        $sql .= " AND v.year_manufacture = :year";
        $params['year'] = (int)$filters['year'];
    }

    if (!empty($filters['is_featured'])) {
        $sql .= " AND v.is_featured = 1";
    }

    if (!empty($filters['is_popular'])) {
        $sql .= " AND v.is_popular = 1";
    }

    // Sorting
    $sort = $filters['sort'] ?? 'newest';
    switch ($sort) {
        case 'price_asc':
            $sql .= " ORDER BY v.price_bdt ASC";
            break;
        case 'price_desc':
            $sql .= " ORDER BY v.price_bdt DESC";
            break;
        case 'mileage_asc':
            $sql .= " ORDER BY v.mileage_km ASC";
            break;
        case 'year_desc':
            $sql .= " ORDER BY v.year_manufacture DESC";
            break;
        case 'views_desc':
            $sql .= " ORDER BY v.views DESC";
            break;
        default:
            $sql .= " ORDER BY v.is_featured DESC, v.id DESC";
            break;
    }

    if ($limit !== null) {
        $sql .= " LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
    }

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Count Total Vehicles matching filters (for pagination)
 */
function countVehicles(array $filters = []): int {
    $db = getDb();
    $sql = "SELECT COUNT(*) FROM vehicles v
            LEFT JOIN brands b ON v.brand_id = b.id
            LEFT JOIN categories c ON v.category_id = c.id
            WHERE 1=1";
    $params = [];

    if (!empty($filters['status'])) {
        $sql .= " AND v.status = :status";
        $params['status'] = $filters['status'];
    }
    if (!empty($filters['brand_id'])) {
        $sql .= " AND v.brand_id = :brand_id";
        $params['brand_id'] = (int)$filters['brand_id'];
    } elseif (!empty($filters['brand'])) {
        $sql .= " AND (b.slug = :brand_slug OR b.name = :brand_name)";
        $params['brand_slug'] = $filters['brand'];
        $params['brand_name'] = $filters['brand'];
    }
    if (!empty($filters['category_id'])) {
        $sql .= " AND v.category_id = :category_id";
        $params['category_id'] = (int)$filters['category_id'];
    } elseif (!empty($filters['category'])) {
        $sql .= " AND (c.slug = :cat_slug OR c.name = :cat_name)";
        $params['cat_slug'] = $filters['category'];
        $params['cat_name'] = $filters['category'];
    }
    if (!empty($filters['body_type'])) {
        if ($filters['body_type'] === 'Hybrid') {
            $sql .= " AND (v.body_type = 'Hybrid' OR v.fuel_type LIKE '%Hybrid%')";
        } elseif ($filters['body_type'] === 'Electric') {
            $sql .= " AND (v.body_type = 'Electric' OR v.fuel_type LIKE '%Electric%' OR v.fuel_type LIKE '%EV%')";
        } else {
            $sql .= " AND v.body_type = :body_type";
            $params['body_type'] = $filters['body_type'];
        }
    }
    if (!empty($filters['condition'])) {
        $sql .= " AND v.vehicle_condition = :condition";
        $params['condition'] = $filters['condition'];
    }
    if (!empty($filters['keyword'])) {
        $sql .= " AND (v.title LIKE :kw1 OR v.model LIKE :kw2 OR b.name LIKE :kw3)";
        $kwVal = '%' . $filters['keyword'] . '%';
        $params['kw1'] = $kwVal;
        $params['kw2'] = $kwVal;
        $params['kw3'] = $kwVal;
    }
    if (!empty($filters['price_range'])) {
        switch ($filters['price_range']) {
            case 'under_50l': $sql .= " AND v.price_bdt < 5000000"; break;
            case '50l_1cr': $sql .= " AND v.price_bdt >= 5000000 AND v.price_bdt <= 10000000"; break;
            case '1cr_3cr': $sql .= " AND v.price_bdt > 10000000 AND v.price_bdt <= 30000000"; break;
            case 'above_3cr': $sql .= " AND v.price_bdt > 30000000"; break;
        }
    }

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return (int)$stmt->fetchColumn();
}

/**
 * Fetch Single Vehicle by ID or Slug
 */
function getVehicle($identifier) {
    $db = getDb();
    if (is_numeric($identifier)) {
        $stmt = $db->prepare("SELECT v.*, b.name AS brand_name, b.slug AS brand_slug, c.name AS category_name, c.slug AS category_slug 
                              FROM vehicles v
                              LEFT JOIN brands b ON v.brand_id = b.id
                              LEFT JOIN categories c ON v.category_id = c.id
                              WHERE v.id = :id LIMIT 1");
        $stmt->execute(['id' => (int)$identifier]);
    } else {
        $stmt = $db->prepare("SELECT v.*, b.name AS brand_name, b.slug AS brand_slug, c.name AS category_name, c.slug AS category_slug 
                              FROM vehicles v
                              LEFT JOIN brands b ON v.brand_id = b.id
                              LEFT JOIN categories c ON v.category_id = c.id
                              WHERE v.slug = :slug LIMIT 1");
        $stmt->execute(['slug' => $identifier]);
    }
    return $stmt->fetch();
}

/**
 * Increment Vehicle View Count
 */
function incrementVehicleViews(int $id) {
    try {
        $db = getDb();
        $stmt = $db->prepare("UPDATE vehicles SET views = views + 1 WHERE id = :id");
        $stmt->execute(['id' => $id]);
    } catch (Exception $e) {}
}

/**
 * Get Brands List
 */
function getAllBrands(): array {
    $db = getDb();
    $stmt = $db->query("SELECT b.*, COUNT(v.id) AS vehicle_count 
                        FROM brands b
                        LEFT JOIN vehicles v ON b.id = v.brand_id AND v.status = 'Available'
                        GROUP BY b.id
                        ORDER BY b.name ASC");
    return $stmt->fetchAll();
}

/**
 * Get Categories List
 */
function getAllCategories(): array {
    $db = getDb();
    $stmt = $db->query("SELECT c.*, COUNT(v.id) AS vehicle_count 
                        FROM categories c
                        LEFT JOIN vehicles v ON c.id = v.category_id AND v.status = 'Available'
                        GROUP BY c.id
                        ORDER BY c.display_order ASC, c.name ASC");
    return $stmt->fetchAll();
}

/**
 * Get Testimonials
 */
function getTestimonials(int $limit = 6): array {
    $db = getDb();
    $stmt = $db->prepare("SELECT * FROM testimonials WHERE is_featured = 1 ORDER BY id DESC LIMIT :limit");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * Get Blog Posts
 */
function getBlogPosts(int $limit = 6, ?string $category = null): array {
    $db = getDb();
    $sql = "SELECT * FROM blog_posts WHERE 1=1";
    $params = [];
    if ($category) {
        $sql .= " AND category = :cat";
        $params['cat'] = $category;
    }
    $sql .= " ORDER BY published_at DESC LIMIT " . (int)$limit;
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getBlogPostBySlug(string $slug) {
    $db = getDb();
    $stmt = $db->prepare("SELECT * FROM blog_posts WHERE slug = :slug LIMIT 1");
    $stmt->execute(['slug' => $slug]);
    return $stmt->fetch();
}

/**
 * Admin Authentication Helpers
 */
function isAdminLoggedIn(): bool {
    return !empty($_SESSION['admin_id']);
}

function requireAdmin() {
    if (!isAdminLoggedIn()) {
        header("Location: " . BASE_URL . "/admin/login.php");
        exit;
    }
}

/**
 * Resolve Vehicle Image URL properly for both seeded assets and user uploads
 */
function get_vehicle_image_url(?string $path): string {
    if (empty($path)) {
        return ASSETS_URL . '/images/cars/porsche-gt3rs.jpg';
    }

    // Full absolute URL
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }

    $cleanPath = ltrim(str_replace('\\', '/', $path), '/');

    // If starts with uploads/
    if (strpos($cleanPath, 'uploads/') === 0) {
        return BASE_URL . '/' . $cleanPath;
    }

    // If starts with assets/
    if (strpos($cleanPath, 'assets/') === 0) {
        return BASE_URL . '/' . $cleanPath;
    }

    // Check if file exists directly in uploads/vehicles/
    if (defined('AUTORA_ROOT') && file_exists(AUTORA_ROOT . '/uploads/vehicles/' . basename($cleanPath))) {
        return BASE_URL . '/uploads/vehicles/' . basename($cleanPath);
    }

    // Check if file exists in assets/images/cars/
    if (defined('AUTORA_ROOT') && file_exists(AUTORA_ROOT . '/assets/images/cars/' . basename($cleanPath))) {
        return ASSETS_URL . '/images/cars/' . basename($cleanPath);
    }

    // Default fallback
    return ASSETS_URL . '/images/cars/' . basename($cleanPath);
}
