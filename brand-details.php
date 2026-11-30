<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
$db = getDb();
$stmt = $db->prepare("SELECT * FROM brands WHERE slug = :slug LIMIT 1");
$stmt->execute(['slug' => $slug]);
$brand = $stmt->fetch();

if (!$brand) {
    header("Location: " . BASE_URL . "/brands.php");
    exit;
}

$page_title = $brand['name'] . ' Showroom';
$page_desc = 'Explore all ' . $brand['name'] . ' luxury and reconditioned vehicles available at AUTORA in Dhaka, Bangladesh.';

// Fetch brand vehicles
$vehicles = getVehicles(['brand_id' => $brand['id'], 'status' => 'Available']);

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container-autora">
    <nav class="breadcrumb-nav" aria-label="breadcrumb">
      <a href="<?php echo BASE_URL; ?>/index.php">Home</a>
      <span>/</span>
      <a href="<?php echo BASE_URL; ?>/brands.php">Brands</a>
      <span>/</span>
      <span class="text-gold"><?php echo htmlspecialchars($brand['name']); ?></span>
    </nav>
    <div class="d-flex align-items-center gap-3 mb-2">
      <span class="badge-gold"><?php echo htmlspecialchars($brand['country']); ?></span>
      <span class="text-muted" style="font-size: 0.85rem;">Founded <?php echo $brand['established']; ?></span>
    </div>
    <h1 class="page-hero-title"><?php echo htmlspecialchars($brand['name']); ?> <span class="text-gradient-gold">ATELIER</span></h1>
    <p class="page-hero-subtitle"><?php echo htmlspecialchars($brand['description']); ?></p>
  </div>
</section>

<section class="section-padding">
  <div class="container-autora">
    <div class="d-flex align-items-center justify-content-between mb-4">
      <h2 class="font-heading m-0" style="font-size: 1.35rem; text-transform: uppercase;">
        Available <?php echo htmlspecialchars($brand['name']); ?> Inventory (<?php echo count($vehicles); ?>)
      </h2>
      <a href="<?php echo BASE_URL; ?>/brands.php" class="btn-ghost" style="padding: 0.45rem 1rem; font-size: 0.8rem;">
        <i data-lucide="arrow-left"></i> All Brands
      </a>
    </div>

    <?php if (!empty($vehicles)): ?>
      <div class="vehicles-grid">
        <?php foreach ($vehicles as $v): ?>
          <article class="vehicle-card">
            <div class="vehicle-media">
              <?php if ($v['is_featured']): ?>
                <span class="vehicle-card-badge">FEATURED</span>
              <?php endif; ?>
              <span class="vehicle-condition-badge"><?php echo htmlspecialchars($v['vehicle_condition']); ?></span>
              <img src="<?php echo get_vehicle_image_url($v['main_image']); ?>" alt="<?php echo htmlspecialchars($v['title']); ?>" class="vehicle-img" loading="lazy" onerror="this.src='<?php echo ASSETS_URL; ?>/images/cars/porsche-gt3rs.jpg';">
            </div>

            <div class="vehicle-body">
              <div class="vehicle-brand-tag"><?php echo htmlspecialchars($v['brand_name'] ?? 'PRESTIGE'); ?> &bull; <?php echo $v['year_manufacture']; ?></div>
              <h3 class="vehicle-title">
                <a href="<?php echo BASE_URL; ?>/vehicle-details.php?slug=<?php echo urlencode($v['slug']); ?>">
                  <?php echo htmlspecialchars($v['title']); ?>
                </a>
              </h3>

              <div class="vehicle-specs-row">
                <div class="spec-cell">
                  <i data-lucide="gauge"></i>
                  <span class="spec-cell-val"><?php echo number_format($v['mileage_km']); ?> km</span>
                  <span class="spec-cell-lbl">Mileage</span>
                </div>
                <div class="spec-cell">
                  <i data-lucide="fuel"></i>
                  <span class="spec-cell-val"><?php echo htmlspecialchars($v['fuel_type']); ?></span>
                  <span class="spec-cell-lbl">Fuel</span>
                </div>
                <div class="spec-cell">
                  <i data-lucide="activity"></i>
                  <span class="spec-cell-val"><?php echo htmlspecialchars($v['transmission']); ?></span>
                  <span class="spec-cell-lbl">Gearbox</span>
                </div>
              </div>

              <div class="vehicle-footer">
                <div class="vehicle-price-col">
                  <span class="price-unit">Price in BDT</span>
                  <span class="price-val"><?php echo formatBDT($v['price_bdt']); ?></span>
                </div>
                <a href="<?php echo BASE_URL; ?>/vehicle-details.php?slug=<?php echo urlencode($v['slug']); ?>" class="btn-card-details">
                  <span>Details</span>
                  <i data-lucide="arrow-up-right"></i>
                </a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="autora-form-card text-center py-5">
        <i data-lucide="car" class="text-gold mb-3" style="width: 44px; height: 44px;"></i>
        <h3>No <?php echo htmlspecialchars($brand['name']); ?> in Current Stock</h3>
        <p class="text-secondary mb-4">We import custom units directly from Tokyo &amp; European auctions on order.</p>
        <a href="<?php echo BASE_URL; ?>/contact.php" class="btn-gold">Request Custom Import</a>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
