<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Vehicle Categories';
$page_desc = 'Browse our luxury and reconditioned vehicle inventory by class and category: Luxury Sedans, Premium SUVs, Sports Cars, VIP MPVs, and Electric Vehicles.';

$categories = getAllCategories();

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container-autora">
    <nav class="breadcrumb-nav" aria-label="breadcrumb">
      <a href="<?php echo BASE_URL; ?>/index.php">Home</a>
      <span>/</span>
      <span class="text-gold">Categories</span>
    </nav>
    <h1 class="page-hero-title">VEHICLE <span class="text-gradient-gold">CATEGORIES</span></h1>
    <p class="page-hero-subtitle">
      Explore vehicles categorized by architectural class, performance profile, and chauffeur elegance.
    </p>
  </div>
</section>

<section class="section-padding">
  <div class="container-autora">
    <div class="row g-4">
      <?php foreach ($categories as $c): ?>
        <div class="col-lg-4 col-md-6">
          <div class="autora-form-card h-100 d-flex flex-column justify-content-between">
            <div>
              <div class="why-icon-box mb-3">
                <i data-lucide="<?php echo htmlspecialchars($c['icon'] ?? 'car'); ?>"></i>
              </div>
              <h2 class="font-heading mb-2" style="font-size: 1.4rem; text-transform: uppercase;">
                <?php echo htmlspecialchars($c['name']); ?>
              </h2>
              <p class="text-secondary mb-4" style="font-size: 0.88rem; line-height: 1.6;">
                <?php echo htmlspecialchars($c['description']); ?>
              </p>
            </div>
            
            <div class="d-flex align-items-center justify-content-between pt-3 border-top border-secondary border-opacity-25">
              <span class="text-gold font-heading fw-bold" style="font-size: 0.88rem;">
                <?php echo $c['vehicle_count']; ?> Vehicles Available
              </span>
              <a href="<?php echo BASE_URL; ?>/inventory.php?category=<?php echo urlencode($c['slug']); ?>" class="btn-card-details">
                <span>Explore</span>
                <i data-lucide="arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
