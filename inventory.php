<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Showroom Inventory';
$page_desc = 'Explore our luxury automotive inventory in Dhaka, Bangladesh. Browse European exotics, luxury SUVs, and Japanese reconditioned vehicles.';

// Parse filters from GET
$filters = [
    'status' => 'Available',
    'keyword' => $_GET['q'] ?? $_GET['keyword'] ?? '',
    'brand' => $_GET['brand'] ?? '',
    'body_type' => $_GET['body_type'] ?? '',
    'condition' => $_GET['condition'] ?? '',
    'price_range' => $_GET['price_range'] ?? '',
    'sort' => $_GET['sort'] ?? 'newest'
];

// Clean empty filters
$activeFilters = array_filter($filters, fn($val) => $val !== '');

// Pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 9;
$totalVehicles = countVehicles($activeFilters);
$totalPages = ceil($totalVehicles / $perPage);
$offset = ($page - 1) * $perPage;

$vehicles = getVehicles($activeFilters, $perPage, $offset);
$allBrands = getAllBrands();

require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Hero Header -->
<section class="page-hero">
  <div class="container-autora">
    <nav class="breadcrumb-nav" aria-label="breadcrumb">
      <a href="<?php echo BASE_URL; ?>/index.php">Home</a>
      <span>/</span>
      <span class="text-gold">Inventory</span>
    </nav>
    <h1 class="page-hero-title">VEHICLE <span class="text-gradient-gold">INVENTORY</span></h1>
    <p class="page-hero-subtitle">
      Explore Bangladesh's most exclusive collection of reconditioned Japanese masterpieces and pristine European sports exotics.
    </p>
  </div>
</section>

<!-- Inventory Main Layout -->
<section class="section-padding">
  <div class="container-autora">
    <div class="inventory-layout">
      
      <!-- Filters Sidebar -->
      <aside class="filter-sidebar">
        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom border-secondary border-opacity-25">
          <span class="font-heading fw-bold" style="letter-spacing: 0.1em; text-transform: uppercase;">Filter Search</span>
          <a href="<?php echo BASE_URL; ?>/inventory.php" class="text-gold" style="font-size: 0.75rem;">Reset All</a>
        </div>

        <form action="<?php echo BASE_URL; ?>/inventory.php" method="GET">
          <!-- Keyword -->
          <div class="filter-group">
            <label class="filter-title">Search Keyword</label>
            <div class="search-input-wrap">
              <i data-lucide="search"></i>
              <input type="text" name="q" value="<?php echo htmlspecialchars($filters['keyword']); ?>" placeholder="Model, year, chassis...">
            </div>
          </div>

          <!-- Brand -->
          <div class="filter-group">
            <label class="filter-title">Automotive Brand</label>
            <select name="brand" class="form-select custom-select">
              <option value="">All Brands</option>
              <?php foreach ($allBrands as $b): ?>
                <option value="<?php echo htmlspecialchars($b['name']); ?>" <?php echo ($filters['brand'] === $b['name']) ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($b['name']); ?> (<?php echo $b['vehicle_count']; ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Body Type -->
          <div class="filter-group">
            <label class="filter-title">Body Type</label>
            <select name="body_type" class="form-select custom-select">
              <option value="">All Body Types</option>
              <?php 
              $bodyTypes = ['SUV', 'Sedan', 'Coupe', 'Sports', 'VIP MPV', 'Hybrid', 'Electric'];
              foreach ($bodyTypes as $bt): ?>
                <option value="<?php echo $bt; ?>" <?php echo ($filters['body_type'] === $bt) ? 'selected' : ''; ?>><?php echo $bt; ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Vehicle Condition -->
          <div class="filter-group">
            <label class="filter-title">Condition</label>
            <select name="condition" class="form-select custom-select">
              <option value="">Any Condition</option>
              <option value="Brand New" <?php echo ($filters['condition'] === 'Brand New') ? 'selected' : ''; ?>>Brand New</option>
              <option value="Reconditioned" <?php echo ($filters['condition'] === 'Reconditioned') ? 'selected' : ''; ?>>Reconditioned (Japan Import)</option>
              <option value="Pre-Owned" <?php echo ($filters['condition'] === 'Pre-Owned') ? 'selected' : ''; ?>>Certified Pre-Owned</option>
            </select>
          </div>

          <!-- Price Range (BDT) -->
          <div class="filter-group">
            <label class="filter-title">Price Budget</label>
            <select name="price_range" class="form-select custom-select">
              <option value="">Any Budget</option>
              <option value="under_50l" <?php echo ($filters['price_range'] === 'under_50l') ? 'selected' : ''; ?>>Under ৳ 50 Lakh</option>
              <option value="50l_1cr" <?php echo ($filters['price_range'] === '50l_1cr') ? 'selected' : ''; ?>>৳ 50 Lakh – ৳ 1.00 Crore</option>
              <option value="1cr_3cr" <?php echo ($filters['price_range'] === '1cr_3cr') ? 'selected' : ''; ?>>৳ 1.00 Crore – ৳ 3.00 Crore</option>
              <option value="above_3cr" <?php echo ($filters['price_range'] === 'above_3cr') ? 'selected' : ''; ?>>Above ৳ 3.00 Crore</option>
            </select>
          </div>

          <!-- Sorting -->
          <input type="hidden" name="sort" value="<?php echo htmlspecialchars($filters['sort']); ?>">

          <button type="submit" class="btn-gold w-100 mt-2">
            <i data-lucide="filter"></i>
            <span>Apply Filters</span>
          </button>
        </form>
      </aside>

      <!-- Inventory Grid & Results -->
      <div>
        
        <!-- Toolbar -->
        <div class="inventory-toolbar">
          <div class="text-secondary" style="font-size: 0.88rem;">
            Showing <strong class="text-white"><?php echo count($vehicles); ?></strong> of <strong class="text-gold"><?php echo $totalVehicles; ?></strong> vehicles available
          </div>

          <form action="<?php echo BASE_URL; ?>/inventory.php" method="GET" class="d-flex align-items-center gap-2">
            <!-- Retain current filters -->
            <?php foreach ($activeFilters as $k => $v): if ($k === 'sort') continue; ?>
              <input type="hidden" name="<?php echo htmlspecialchars($k); ?>" value="<?php echo htmlspecialchars($v); ?>">
            <?php endforeach; ?>

            <label for="sort-select" style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase;">Sort By:</label>
            <select name="sort" id="sort-select" class="form-select custom-select" style="width: auto; padding: 0.45rem 2rem 0.45rem 1rem;" onchange="this.form.submit()">
              <option value="newest" <?php echo ($filters['sort'] === 'newest') ? 'selected' : ''; ?>>Newest Arrivals</option>
              <option value="price_asc" <?php echo ($filters['sort'] === 'price_asc') ? 'selected' : ''; ?>>Price: Low to High</option>
              <option value="price_desc" <?php echo ($filters['sort'] === 'price_desc') ? 'selected' : ''; ?>>Price: High to Low</option>
              <option value="year_desc" <?php echo ($filters['sort'] === 'year_desc') ? 'selected' : ''; ?>>Model Year: Newest</option>
              <option value="mileage_asc" <?php echo ($filters['sort'] === 'mileage_asc') ? 'selected' : ''; ?>>Lowest Mileage</option>
            </select>
          </form>
        </div>

        <!-- Vehicles Grid -->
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

          <!-- Pagination -->
          <?php if ($totalPages > 1): ?>
            <div class="d-flex align-items-center justify-content-center gap-2 mt-5">
              <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php 
                $queryParams = array_merge($_GET, ['page' => $i]);
                $pageUrl = BASE_URL . '/inventory.php?' . http_build_query($queryParams);
                ?>
                <a href="<?php echo $pageUrl; ?>" class="btn-ghost <?php echo ($i === $page) ? 'btn-gold' : ''; ?>" style="min-width: 44px; padding: 0.6rem 1rem;">
                  <?php echo $i; ?>
                </a>
              <?php endfor; ?>
            </div>
          <?php endif; ?>

        <?php else: 
          $fallbackVehicles = getVehicles(['status' => 'Available'], 6);
        ?>
          <div class="autora-form-card text-center py-5 mb-5">
            <i data-lucide="search-x" class="text-gold mb-3" style="width: 48px; height: 48px;"></i>
            <h3 class="font-heading text-uppercase mb-2">No Vehicles Matched Your Exact Filter</h3>
            <p class="text-secondary mb-4" style="max-width: 500px; margin: 0 auto 1.5rem;">
              No vehicles matched all selected filter criteria simultaneously. Try resetting filters or expanding your budget.
            </p>
            <a href="<?php echo BASE_URL; ?>/inventory.php" class="btn-gold py-2 px-4">
              <i data-lucide="rotate-ccw"></i>
              <span>Clear Filters &amp; View All (<?php echo countVehicles(['status' => 'Available']); ?> Vehicles)</span>
            </a>
          </div>

          <?php if (!empty($fallbackVehicles)): ?>
            <div>
              <h4 class="font-heading text-gold mb-4 text-uppercase" style="font-size: 1.1rem; letter-spacing: 0.1em;">
                Available Showroom Highlights
              </h4>
              <div class="vehicles-grid">
                <?php foreach ($fallbackVehicles as $v): ?>
                  <article class="vehicle-card">
                    <div class="vehicle-media">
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
                      <div class="vehicle-footer mt-auto">
                        <div class="vehicle-price-col">
                          <span class="price-unit">Price in BDT</span>
                          <span class="price-val"><?php echo formatBDT($v['price_bdt']); ?></span>
                        </div>
                        <a href="<?php echo BASE_URL; ?>/vehicle-details.php?slug=<?php echo urlencode($v['slug']); ?>" class="btn-card-details">
                          <span>Details</span>
                        </a>
                      </div>
                    </div>
                  </article>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>
        <?php endif; ?>

      </div>

    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
