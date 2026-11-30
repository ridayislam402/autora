<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$admin_current_page = basename($_SERVER['PHP_SELF'], '.php');
$admin_name = $_SESSION['admin_name'] ?? 'Administrator';
$admin_role = $_SESSION['admin_role'] ?? 'Superadmin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $admin_title ?? 'Admin Console'; ?> | AUTORA Showroom</title>
  <meta name="robots" content="noindex, nofollow">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@500;600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    :root {
      --admin-bg: #090B0F;
      --admin-sidebar: #11151C;
      --admin-card: #171D26;
      --admin-border: rgba(255, 255, 255, 0.08);
      --admin-gold: #D6AD60;
      --admin-text: #FFFFFF;
      --admin-muted: #A5AAB4;
    }
    body {
      background-color: var(--admin-bg);
      color: var(--admin-text);
      font-family: 'Inter', sans-serif;
      margin: 0;
      display: flex;
      min-height: 100vh;
    }
    .admin-sidebar {
      width: 260px;
      background-color: var(--admin-sidebar);
      border-right: 1px solid var(--admin-border);
      display: flex;
      flex-direction: column;
      flex-shrink: 0;
      position: fixed;
      top: 0;
      bottom: 0;
      left: 0;
      z-index: 100;
    }
    .admin-main {
      margin-left: 260px;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      min-width: 0;
      background: var(--admin-bg);
    }
    .admin-topbar {
      height: 70px;
      background: var(--admin-sidebar);
      border-bottom: 1px solid var(--admin-border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 2rem;
      position: sticky;
      top: 0;
      z-index: 90;
    }
    .admin-content {
      padding: 2.25rem 2rem;
      flex-grow: 1;
    }
    .admin-nav {
      list-style: none;
      padding: 1.25rem 0.85rem;
      margin: 0;
      overflow-y: auto;
      flex-grow: 1;
    }
    .admin-nav-item {
      margin-bottom: 0.35rem;
    }
    .admin-nav-link {
      display: flex;
      align-items: center;
      gap: 0.85rem;
      padding: 0.75rem 1rem;
      border-radius: 8px;
      color: var(--admin-muted);
      font-size: 0.88rem;
      font-weight: 500;
      text-decoration: none;
      transition: 0.2s ease;
    }
    .admin-nav-link:hover {
      background: rgba(255, 255, 255, 0.05);
      color: #FFFFFF;
    }
    .admin-nav-link.active {
      background: rgba(214, 173, 96, 0.12);
      color: var(--admin-gold);
      border: 1px solid rgba(214, 173, 96, 0.25);
      font-weight: 600;
    }
    .admin-card {
      background: var(--admin-card);
      border: 1px solid var(--admin-border);
      border-radius: 12px;
      padding: 1.75rem;
      margin-bottom: 1.75rem;
    }
    .stat-card {
      background: var(--admin-card);
      border: 1px solid var(--admin-border);
      border-radius: 12px;
      padding: 1.5rem;
      display: flex;
      align-items: center;
      gap: 1.25rem;
      transition: transform 0.2s ease;
    }
    .stat-card:hover {
      transform: translateY(-3px);
      border-color: rgba(214, 173, 96, 0.3);
    }
    .stat-icon {
      width: 52px;
      height: 52px;
      border-radius: 10px;
      background: rgba(214, 173, 96, 0.12);
      color: var(--admin-gold);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
    }
    .table-dark-custom {
      width: 100%;
      border-collapse: collapse;
      color: #E5E7EB;
    }
    .table-dark-custom th {
      background: rgba(255, 255, 255, 0.03);
      padding: 0.95rem 1rem;
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: var(--admin-gold);
      border-bottom: 1px solid var(--admin-border);
      text-align: left;
    }
    .table-dark-custom td {
      padding: 1rem;
      border-bottom: 1px solid rgba(255, 255, 255, 0.05);
      font-size: 0.88rem;
    }
    .badge-status {
      padding: 0.3rem 0.65rem;
      border-radius: 4px;
      font-size: 0.72rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }
    .badge-pending { background: rgba(245, 158, 11, 0.15); color: #F59E0B; border: 1px solid rgba(245, 158, 11, 0.3); }
    .badge-confirmed { background: rgba(37, 211, 102, 0.15); color: #25D366; border: 1px solid rgba(37, 211, 102, 0.3); }
    .badge-completed { background: rgba(59, 130, 246, 0.15); color: #3B82F6; border: 1px solid rgba(59, 130, 246, 0.3); }
    .badge-cancelled, .badge-rejected { background: rgba(239, 68, 68, 0.15); color: #EF4444; border: 1px solid rgba(239, 68, 68, 0.3); }
    
    .btn-gold {
      background: linear-gradient(135deg, #E6BF75 0%, #D6AD60 100%);
      color: #090B0F;
      font-weight: 700;
      border: none;
      padding: 0.55rem 1.15rem;
      border-radius: 6px;
      text-decoration: none;
      font-size: 0.85rem;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      cursor: pointer;
    }
    .btn-gold:hover { color: #090B0F; opacity: 0.9; }
    .btn-outline-custom {
      background: rgba(255,255,255,0.05);
      border: 1px solid var(--admin-border);
      color: #FFFFFF;
      padding: 0.55rem 1.15rem;
      border-radius: 6px;
      text-decoration: none;
      font-size: 0.85rem;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
    }
    .btn-outline-custom:hover { background: rgba(255,255,255,0.1); color: var(--admin-gold); }
    
    .form-control-admin, .form-select-admin {
      background: #11151C;
      border: 1px solid var(--admin-border);
      color: #FFFFFF;
      padding: 0.75rem 1rem;
      border-radius: 6px;
      font-size: 0.88rem;
      width: 100%;
    }
    .form-control-admin:focus, .form-select-admin:focus {
      outline: none;
      border-color: var(--admin-gold);
      box-shadow: 0 0 0 3px rgba(214, 173, 96, 0.15);
    }
  </style>
</head>
<body>

  <!-- Admin Sidebar -->
  <aside class="admin-sidebar">
    <div style="height: 70px; display: flex; align-items: center; padding: 0 1.5rem; border-bottom: 1px solid var(--admin-border);">
      <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" style="display: flex; align-items: center; gap: 0.75rem; text-decoration: none;">
        <div style="width: 34px; height: 34px; background: rgba(214,173,96,0.15); border: 1px solid var(--admin-gold); border-radius: 6px; display: flex; align-items: center; justify-content: center;">
          <i data-lucide="shield" style="color: var(--admin-gold); width: 18px; height: 18px;"></i>
        </div>
        <div>
          <span style="font-family: 'Space Grotesk', sans-serif; font-weight: 800; font-size: 1.15rem; color: #FFFFFF; letter-spacing: 0.15em;">AUTORA</span>
          <span style="display: block; font-size: 0.6rem; color: var(--admin-gold); letter-spacing: 0.15em; text-transform: uppercase;">ADMIN CONSOLE</span>
        </div>
      </a>
    </div>

    <ul class="admin-nav">
      <li class="admin-nav-item">
        <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" class="admin-nav-link <?php echo ($admin_current_page == 'dashboard') ? 'active' : ''; ?>">
          <i data-lucide="layout-dashboard"></i>
          <span>Dashboard</span>
        </a>
      </li>
      <li class="admin-nav-item">
        <a href="<?php echo BASE_URL; ?>/admin/vehicles.php" class="admin-nav-link <?php echo (in_array($admin_current_page, ['vehicles', 'vehicle-add', 'vehicle-edit'])) ? 'active' : ''; ?>">
          <i data-lucide="car"></i>
          <span>Vehicle Inventory</span>
        </a>
      </li>
      <li class="admin-nav-item">
        <a href="<?php echo BASE_URL; ?>/admin/bookings.php" class="admin-nav-link <?php echo ($admin_current_page == 'bookings') ? 'active' : ''; ?>">
          <i data-lucide="calendar"></i>
          <span>Test Drive Bookings</span>
        </a>
      </li>
      <li class="admin-nav-item">
        <a href="<?php echo BASE_URL; ?>/admin/sell-requests.php" class="admin-nav-link <?php echo ($admin_current_page == 'sell-requests') ? 'active' : ''; ?>">
          <i data-lucide="banknote"></i>
          <span>Sell / Consignments</span>
        </a>
      </li>
      <li class="admin-nav-item">
        <a href="<?php echo BASE_URL; ?>/admin/inquiries.php" class="admin-nav-link <?php echo ($admin_current_page == 'inquiries') ? 'active' : ''; ?>">
          <i data-lucide="inbox"></i>
          <span>Customer Inquiries</span>
        </a>
      </li>
      <li class="admin-nav-item">
        <a href="<?php echo BASE_URL; ?>/admin/brands.php" class="admin-nav-link <?php echo ($admin_current_page == 'brands') ? 'active' : ''; ?>">
          <i data-lucide="shield-check"></i>
          <span>Automotive Brands</span>
        </a>
      </li>
      <li class="admin-nav-item">
        <a href="<?php echo BASE_URL; ?>/admin/categories.php" class="admin-nav-link <?php echo ($admin_current_page == 'categories') ? 'active' : ''; ?>">
          <i data-lucide="grid"></i>
          <span>Vehicle Categories</span>
        </a>
      </li>
      <li class="admin-nav-item">
        <a href="<?php echo BASE_URL; ?>/admin/settings.php" class="admin-nav-link <?php echo ($admin_current_page == 'settings') ? 'active' : ''; ?>">
          <i data-lucide="settings"></i>
          <span>Website Settings</span>
        </a>
      </li>
    </ul>

    <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--admin-border);">
      <a href="<?php echo BASE_URL; ?>/index.php" target="_blank" class="admin-nav-link" style="color: var(--admin-gold); font-size: 0.8rem;">
        <i data-lucide="external-link"></i>
        <span>Live Showroom Site</span>
      </a>
      <a href="<?php echo BASE_URL; ?>/admin/logout.php" class="admin-nav-link" style="color: #EF4444; font-size: 0.8rem;">
        <i data-lucide="log-out"></i>
        <span>Log Out</span>
      </a>
    </div>
  </aside>

  <!-- Admin Main Body -->
  <main class="admin-main">
    <header class="admin-topbar">
      <div>
        <h4 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.15rem; font-weight: 700; margin: 0;">
          <?php echo $admin_title ?? 'Dashboard Overview'; ?>
        </h4>
      </div>
      <div style="display: flex; align-items: center; gap: 1.5rem;">
        <span style="font-size: 0.8rem; color: var(--admin-muted);">
          Dhaka, Bangladesh &bull; <?php echo date('d M Y'); ?>
        </span>
        <div style="display: flex; align-items: center; gap: 0.75rem;">
          <div style="width: 36px; height: 36px; border-radius: 50%; background: var(--admin-gold); color: #090B0F; display: flex; align-items: center; justify-content: center; font-weight: 700;">
            A
          </div>
          <div>
            <div style="font-size: 0.85rem; font-weight: 600;"><?php echo htmlspecialchars($admin_name); ?></div>
            <div style="font-size: 0.7rem; color: var(--admin-gold); text-transform: uppercase;"><?php echo htmlspecialchars($admin_role); ?></div>
          </div>
        </div>
      </div>
    </header>

    <div class="admin-content">
