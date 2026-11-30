<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Automotive Brands';
$page_desc = 'Explore the prestigious automotive marquees represented by AUTORA in Bangladesh, including Porsche, Rolls-Royce, Toyota, Mercedes-Benz, BMW, and Lexus.';

$brands = getAllBrands();

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container-autora">
    <nav class="breadcrumb-nav" aria-label="breadcrumb">
      <a href="<?php echo BASE_URL; ?>/index.php">Home</a>
      <span>/</span>
      <span class="text-gold">Brands</span>
    </nav>
    <h1 class="page-hero-title">AUTOMOTIVE <span class="text-gradient-gold">BRANDS</span></h1>
    <p class="page-hero-subtitle">
      Representing the world’s most venerable automotive creators, from high-precision German sports cars to iconic Japanese flagship off-roaders.
    </p>
  </div>
</section>

<section class="section-padding">
  <div class="container-autora">
    <div class="row g-4">
      <?php foreach ($brands as $b): ?>
        <div class="col-lg-4 col-md-6">
          <div class="autora-form-card h-100 d-flex flex-column justify-content-between">
            <div>
              <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="badge-gold"><?php echo htmlspecialchars($b['country']); ?></span>
                <span class="text-muted" style="font-size: 0.8rem;">Est. <?php echo $b['established']; ?></span>
              </div>
              <h2 class="font-heading mb-2" style="font-size: 1.45rem; text-transform: uppercase;">
                <?php echo htmlspecialchars($b['name']); ?>
              </h2>
              <p class="text-secondary mb-4" style="font-size: 0.88rem; line-height: 1.6;">
                <?php echo htmlspecialchars($b['description']); ?>
              </p>
            </div>
            
            <div class="d-flex align-items-center justify-content-between pt-3 border-top border-secondary border-opacity-25">
              <span class="text-gold font-heading fw-bold" style="font-size: 0.88rem;">
                <?php echo $b['vehicle_count']; ?> Vehicles Available
              </span>
              <a href="<?php echo BASE_URL; ?>/brand-details.php?slug=<?php echo urlencode($b['slug']); ?>" class="btn-card-details">
                <span>View Models</span>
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
