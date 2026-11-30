<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Vehicle Comparison';
$page_desc = 'Compare up to 3 luxury and reconditioned vehicles side-by-side: specifications, BDT pricing, engine performance, and luxury features.';

$allVehicles = getVehicles(['status' => 'Available'], 50);

// Get compared vehicle IDs
$car1Id = (int)($_GET['car1'] ?? 1); // default Porsche GT3 RS
$car2Id = (int)($_GET['car2'] ?? 3); // default Land Cruiser 300
$car3Id = (int)($_GET['car3'] ?? 4); // default Mercedes G63

$car1 = getVehicle($car1Id);
$car2 = getVehicle($car2Id);
$car3 = $car3Id ? getVehicle($car3Id) : null;

$compared = array_filter([$car1, $car2, $car3]);

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container-autora">
    <nav class="breadcrumb-nav" aria-label="breadcrumb">
      <a href="<?php echo BASE_URL; ?>/index.php">Home</a>
      <span>/</span>
      <span class="text-gold">Compare</span>
    </nav>
    <h1 class="page-hero-title">VEHICLE <span class="text-gradient-gold">COMPARISON</span></h1>
    <p class="page-hero-subtitle">
      Select and evaluate up to 3 premier models side-by-side across horsepower, powertrain dynamics, Bangladesh showroom pricing, and luxury appointments.
    </p>
  </div>
</section>

<section class="section-padding">
  <div class="container-autora">
    
    <!-- Selectors Form -->
    <div class="autora-form-card mb-5">
      <form action="<?php echo BASE_URL; ?>/compare.php" method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
          <label class="form-label">Vehicle Slot 1</label>
          <select name="car1" class="form-select custom-select" onchange="this.form.submit()">
            <?php foreach ($allVehicles as $v): ?>
              <option value="<?php echo $v['id']; ?>" <?php echo ($v['id'] == $car1Id) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($v['title']); ?> (<?php echo formatBDT($v['price_bdt']); ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label">Vehicle Slot 2</label>
          <select name="car2" class="form-select custom-select" onchange="this.form.submit()">
            <?php foreach ($allVehicles as $v): ?>
              <option value="<?php echo $v['id']; ?>" <?php echo ($v['id'] == $car2Id) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($v['title']); ?> (<?php echo formatBDT($v['price_bdt']); ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label">Vehicle Slot 3 (Optional)</label>
          <select name="car3" class="form-select custom-select" onchange="this.form.submit()">
            <option value="">None (Compare 2)</option>
            <?php foreach ($allVehicles as $v): ?>
              <option value="<?php echo $v['id']; ?>" <?php echo ($v['id'] == $car3Id) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($v['title']); ?> (<?php echo formatBDT($v['price_bdt']); ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </form>
    </div>

    <!-- Comparison Table -->
    <div class="comparison-table-wrapper">
      <table class="comparison-table">
        <thead>
          <tr>
            <th style="width: 22%;">Metrics &amp; Spec</th>
            <?php foreach ($compared as $car): ?>
              <th style="width: <?php echo floor(78 / count($compared)); ?>%;">
                <div class="mb-2">
                  <img src="<?php echo get_vehicle_image_url($car['main_image']); ?>" alt="<?php echo htmlspecialchars($car['title']); ?>" style="width: 100%; height: 160px; object-fit: cover; border-radius: 6px;" onerror="this.src='<?php echo ASSETS_URL; ?>/images/cars/porsche-gt3rs.jpg';">
                </div>
                <div class="text-gold font-heading fw-bold" style="font-size: 0.85rem;"><?php echo htmlspecialchars($car['brand_name'] ?? ''); ?></div>
                <div class="text-white font-heading" style="font-size: 1.15rem;"><?php echo htmlspecialchars($car['model']); ?></div>
                <div class="text-gradient-gold font-heading" style="font-size: 1.35rem; font-weight: 800; margin-top: 4px;">
                  <?php echo formatBDT($car['price_bdt']); ?>
                </div>
                <div class="mt-2">
                  <a href="<?php echo BASE_URL; ?>/vehicle-details.php?slug=<?php echo urlencode($car['slug']); ?>" class="btn-card-details w-100 text-center">
                    <span>View Details</span>
                  </a>
                </div>
              </th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>Condition</strong></td>
            <?php foreach ($compared as $car): ?>
              <td><span class="badge-gold"><?php echo htmlspecialchars($car['vehicle_condition']); ?></span></td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td><strong>Auction Grade</strong></td>
            <?php foreach ($compared as $car): ?>
              <td>Grade <?php echo htmlspecialchars($car['auction_grade'] ?? '5.0'); ?></td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td><strong>Manufacturing Year</strong></td>
            <?php foreach ($compared as $car): ?>
              <td><?php echo $car['year_manufacture']; ?></td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td><strong>Registration Status</strong></td>
            <?php foreach ($compared as $car): ?>
              <td><?php echo $car['year_registration'] ? $car['year_registration'] . ' (Registered)' : 'Unregistered (Ready for BRTA)'; ?></td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td><strong>Engine Displacement (CC)</strong></td>
            <?php foreach ($compared as $car): ?>
              <td><?php echo $car['engine_cc'] ? number_format($car['engine_cc']) . ' cc' : 'Dual Electric Motors (0 cc)'; ?></td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td><strong>Fuel Powertrain</strong></td>
            <?php foreach ($compared as $car): ?>
              <td><?php echo htmlspecialchars($car['fuel_type']); ?></td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td><strong>Transmission</strong></td>
            <?php foreach ($compared as $car): ?>
              <td><?php echo htmlspecialchars($car['transmission']); ?></td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td><strong>Drivetrain</strong></td>
            <?php foreach ($compared as $car): ?>
              <td><?php echo htmlspecialchars($car['drive_type']); ?></td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td><strong>Verified Mileage</strong></td>
            <?php foreach ($compared as $car): ?>
              <td><?php echo number_format($car['mileage_km']); ?> km</td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td><strong>Body Type</strong></td>
            <?php foreach ($compared as $car): ?>
              <td><?php echo htmlspecialchars($car['body_type']); ?></td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td><strong>Exterior &amp; Interior</strong></td>
            <?php foreach ($compared as $car): ?>
              <td>
                <div>Ext: <?php echo htmlspecialchars($car['exterior_color']); ?></div>
                <div class="text-secondary" style="font-size: 0.8rem;">Int: <?php echo htmlspecialchars($car['interior_color']); ?></div>
              </td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td><strong>Chassis / VIN</strong></td>
            <?php foreach ($compared as $car): ?>
              <td style="font-family: monospace; font-size: 0.82rem;"><?php echo htmlspecialchars($car['chassis_no'] ?? 'N/A'); ?></td>
            <?php endforeach; ?>
          </tr>
        </tbody>
      </table>
    </div>

  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
