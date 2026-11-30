<?php
require_once __DIR__ . '/../config/config.php';
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' | ' . SITE_NAME : SITE_TITLE; ?></title>
  <meta name="description" content="<?php echo isset($page_desc) ? htmlspecialchars($page_desc) : SITE_DESCRIPTION; ?>">
  <meta name="theme-color" content="#090B0F">

  <!-- OpenGraph / Social Meta -->
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?php echo isset($page_title) ? htmlspecialchars($page_title) . ' | ' . SITE_NAME : SITE_TITLE; ?>">
  <meta property="og:description" content="<?php echo SITE_DESCRIPTION; ?>">
  <meta property="og:image" content="<?php echo ASSETS_URL; ?>/images/cars/porsche-gt3rs.jpg">

  <!-- Google Fonts: Space Grotesk + Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Master Luxury Stylesheet -->
  <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>/css/style.css?v=2.3">
</head>
<body>

  <!-- 1. Discrete Top Announcement Bar -->
  <div class="top-bar">
    <div class="container-autora">
      <div class="top-bar-inner">
        <div class="top-bar-left">
          <div class="top-bar-item">
            <span class="pulse-dot"></span>
            <span>Gulshan-2 &amp; Tejgaon Showrooms, Dhaka</span>
          </div>
          <div class="top-bar-item">
            <i data-lucide="clock"></i>
            <span><?php echo SHOWROOM_HOURS; ?></span>
          </div>
        </div>
        <div class="top-bar-right">
          <div class="top-bar-item">
            <span class="top-bar-badge">OFFICIAL DEMO</span>
            <span>By Webmaker</span>
          </div>
          <div class="top-bar-item">
            <i data-lucide="message-square"></i>
            <a href="<?php echo SHOWROOM_WHATSAPP_LINK; ?>" target="_blank" rel="noopener">WhatsApp Concierge</a>
          </div>
          <div class="top-bar-item">
            <i data-lucide="phone"></i>
            <a href="tel:<?php echo SHOWROOM_HOTLINE_TEL; ?>"><?php echo SHOWROOM_HOTLINE; ?></a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- 2. Sticky Glassmorphism Navigation -->
  <header class="site-header">
    <div class="container-autora h-100">
      <div class="navbar-container">
        
        <!-- Brand Logo -->
        <a href="<?php echo BASE_URL; ?>/index.php" class="brand-logo" aria-label="AUTORA Home">
          <div class="brand-emblem">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 2L3 7V17L12 22L21 17V7L12 2Z" stroke="#D6AD60" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M12 6L6 10V14L12 18L18 14V10L12 6Z" fill="rgba(214, 173, 96, 0.2)" stroke="#F4D590" stroke-width="1.2"/>
              <path d="M12 2V22" stroke="#D6AD60" stroke-width="1.2" stroke-dasharray="2 2"/>
            </svg>
          </div>
          <div class="brand-text">
            <span class="brand-name">AUTORA</span>
            <span class="brand-tagline">Drive Beyond Ordinary</span>
          </div>
        </a>

        <!-- Main Navigation Links -->
        <nav aria-label="Main Navigation">
          <ul class="nav-menu">
            <li><a href="<?php echo BASE_URL; ?>/index.php" class="nav-link <?php echo ($current_page == 'index' || $current_page == '') ? 'active' : ''; ?>">Home</a></li>
            <li><a href="<?php echo BASE_URL; ?>/inventory.php" class="nav-link <?php echo ($current_page == 'inventory') ? 'active' : ''; ?>">Inventory</a></li>
            <li><a href="<?php echo BASE_URL; ?>/brands.php" class="nav-link <?php echo ($current_page == 'brands' || $current_page == 'brand-details') ? 'active' : ''; ?>">Brands</a></li>
            <li><a href="<?php echo BASE_URL; ?>/about.php" class="nav-link <?php echo ($current_page == 'about') ? 'active' : ''; ?>">About Us</a></li>
            <li><a href="<?php echo BASE_URL; ?>/services.php" class="nav-link <?php echo ($current_page == 'services') ? 'active' : ''; ?>">Services</a></li>
            <li><a href="<?php echo BASE_URL; ?>/contact.php" class="nav-link <?php echo ($current_page == 'contact') ? 'active' : ''; ?>">Contact</a></li>
          </ul>
        </nav>

        <!-- Right Side Nav Actions -->
        <div class="nav-actions">
          <a href="<?php echo BASE_URL; ?>/inventory.php" class="nav-icon-btn" aria-label="Search Vehicles" title="Quick Search">
            <i data-lucide="search"></i>
          </a>

          <div class="nav-hotline">
            <span class="nav-hotline-label">Showroom Hotline</span>
            <a href="tel:<?php echo SHOWROOM_HOTLINE_TEL; ?>" class="nav-hotline-val"><?php echo SHOWROOM_HOTLINE; ?></a>
          </div>

          <a href="<?php echo BASE_URL; ?>/inventory.php" class="btn-gold">
            <span>Explore Cars</span>
            <i data-lucide="arrow-right"></i>
          </a>

          <!-- Mobile Hamburger Toggle -->
          <button class="menu-toggle" type="button" aria-label="Toggle navigation menu">
            <span></span>
            <span></span>
            <span></span>
          </button>
        </div>

      </div>
    </div>
  </header>

  <!-- Mobile Drawer Backdrop -->
  <div class="drawer-backdrop"></div>

  <!-- Mobile Navigation Drawer -->
  <aside class="mobile-drawer" aria-label="Mobile Menu">
    <div>
      <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom border-secondary border-opacity-25">
        <a href="<?php echo BASE_URL; ?>/index.php" class="brand-logo">
          <div class="brand-emblem">
            <svg viewBox="0 0 24 24" fill="none">
              <path d="M12 2L3 7V17L12 22L21 17V7L12 2Z" stroke="#D6AD60" stroke-width="1.6"/>
              <path d="M12 6L6 10V14L12 18L18 14V10L12 6Z" fill="rgba(214, 173, 96, 0.2)" stroke="#F4D590" stroke-width="1.2"/>
            </svg>
          </div>
          <div class="brand-text">
            <span class="brand-name">AUTORA</span>
            <span class="brand-tagline">Drive Beyond Ordinary</span>
          </div>
        </a>
        <button class="nav-icon-btn mobile-close-btn" aria-label="Close menu">
          <i data-lucide="x"></i>
        </button>
      </div>

      <ul class="mobile-nav-list">
        <li><a href="<?php echo BASE_URL; ?>/index.php" class="mobile-nav-link <?php echo ($current_page == 'index' || $current_page == '') ? 'active' : ''; ?>">Home <i data-lucide="chevron-right"></i></a></li>
        <li><a href="<?php echo BASE_URL; ?>/inventory.php" class="mobile-nav-link <?php echo ($current_page == 'inventory') ? 'active' : ''; ?>">Inventory <i data-lucide="chevron-right"></i></a></li>
        <li><a href="<?php echo BASE_URL; ?>/brands.php" class="mobile-nav-link <?php echo ($current_page == 'brands') ? 'active' : ''; ?>">Brands <i data-lucide="chevron-right"></i></a></li>
        <li><a href="<?php echo BASE_URL; ?>/about.php" class="mobile-nav-link <?php echo ($current_page == 'about') ? 'active' : ''; ?>">About Us <i data-lucide="chevron-right"></i></a></li>
        <li><a href="<?php echo BASE_URL; ?>/services.php" class="mobile-nav-link <?php echo ($current_page == 'services') ? 'active' : ''; ?>">Services <i data-lucide="chevron-right"></i></a></li>
        <li><a href="<?php echo BASE_URL; ?>/contact.php" class="mobile-nav-link <?php echo ($current_page == 'contact') ? 'active' : ''; ?>">Contact <i data-lucide="chevron-right"></i></a></li>
      </ul>
    </div>

    <div class="mobile-drawer-footer">
      <div class="mobile-contact-card">
        <p><strong>Hotline:</strong> <?php echo SHOWROOM_HOTLINE; ?></p>
        <p><strong>Location:</strong> Gulshan-2 &amp; Tejgaon, Dhaka</p>
        <p class="mb-0"><strong>Hours:</strong> <?php echo SHOWROOM_HOURS; ?></p>
      </div>
      <a href="<?php echo SHOWROOM_WHATSAPP_LINK; ?>" target="_blank" rel="noopener" class="btn-gold w-100">
        <i data-lucide="message-circle"></i>
        <span>Chat on WhatsApp</span>
      </a>
    </div>
  </aside>
