<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
$id = $_GET['id'] ?? '';

$vehicle = null;
if (!empty($slug)) {
    $vehicle = getVehicle($slug);
} elseif (!empty($id)) {
    $vehicle = getVehicle((int)$id);
}

if (!$vehicle) {
    header("Location: " . BASE_URL . "/inventory.php");
    exit;
}

// Increment view count
incrementVehicleViews($vehicle['id']);

$page_title = $vehicle['title'];
$page_desc = substr(strip_tags($vehicle['description']), 0, 160);

// Features decode
$featuresList = [];
if (!empty($vehicle['features'])) {
    $featuresList = json_decode($vehicle['features'], true) ?: [];
}

// Fetch similar vehicles
$similarVehicles = getVehicles([
    'category_id' => $vehicle['category_id'],
    'status' => 'Available'
], 3);

// Inquire Form Processing
$inquirySuccess = false;
$inquiryError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_inquiry'])) {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $inquiryError = 'Security verification failed. Please try again.';
    } else {
        $name = sanitize($_POST['name'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $message = sanitize($_POST['message'] ?? '');

        if (empty($name) || empty($phone)) {
            $inquiryError = 'Please provide your name and phone number.';
        } else {
            try {
                $db = getDb();
                $ref = generateReference('INQ');
                $stmt = $db->prepare("INSERT INTO inquiries (reference_no, name, phone, email, subject, message, vehicle_id, status)
                                      VALUES (:ref, :name, :phone, :email, :subject, :msg, :vid, 'New')");
                $stmt->execute([
                    'ref' => $ref,
                    'name' => $name,
                    'phone' => $phone,
                    'email' => $email,
                    'subject' => 'Inquiry for ' . $vehicle['title'],
                    'msg' => $message,
                    'vid' => $vehicle['id']
                ]);
                $inquirySuccess = true;
            } catch (Exception $e) {
                $inquiryError = 'Failed to submit inquiry. Please call our hotline directly.';
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Hero / Breadcrumb -->
<section class="page-hero">
  <div class="container-autora">
    <nav class="breadcrumb-nav" aria-label="breadcrumb">
      <a href="<?php echo BASE_URL; ?>/index.php">Home</a>
      <span>/</span>
      <a href="<?php echo BASE_URL; ?>/inventory.php">Inventory</a>
      <span>/</span>
      <span class="text-gold"><?php echo htmlspecialchars($vehicle['title']); ?></span>
    </nav>
    <div class="d-flex align-items-center gap-3 mb-2">
      <span class="badge-gold"><?php echo htmlspecialchars($vehicle['brand_name'] ?? 'PRESTIGE'); ?></span>
      <span class="badge-gold" style="background: rgba(255,255,255,0.06); color: #fff; border-color: rgba(255,255,255,0.1);">
        <?php echo htmlspecialchars($vehicle['vehicle_condition']); ?>
      </span>
      <span class="badge-gold" style="background: rgba(255,255,255,0.06); color: #fff; border-color: rgba(255,255,255,0.1);">
        Auction Grade <?php echo htmlspecialchars($vehicle['auction_grade'] ?? '5.0'); ?>
      </span>
    </div>
    <h1 class="page-hero-title mb-2"><?php echo htmlspecialchars($vehicle['title']); ?></h1>
    <div class="d-flex align-items-baseline gap-3">
      <span class="text-muted" style="font-size: 0.9rem; text-transform: uppercase;">Showroom Price:</span>
      <span class="text-gradient-gold font-heading" style="font-size: 2.2rem; font-weight: 800;"><?php echo formatBDT($vehicle['price_bdt']); ?></span>
    </div>
  </div>
</section>

<!-- Vehicle Details Content -->
<section class="section-padding">
  <div class="container-autora">
    <div class="row g-5">
      
      <!-- Left Column: Gallery, Specs & Features -->
      <div class="col-lg-8">
        
        <!-- Main Image Gallery -->
        <div class="details-gallery">
          <img src="<?php echo get_vehicle_image_url($vehicle['main_image']); ?>" alt="<?php echo htmlspecialchars($vehicle['title']); ?>" class="details-main-img" id="mainVehicleImage" onerror="this.src='<?php echo ASSETS_URL; ?>/images/cars/porsche-gt3rs.jpg';">
        </div>

        <!-- Vehicle Description -->
        <div class="autora-form-card mb-5">
          <h2 class="font-heading mb-3" style="font-size: 1.35rem; text-transform: uppercase;">Vehicle Overview</h2>
          <p class="text-secondary" style="line-height: 1.8; font-size: 0.95rem;">
            <?php echo nl2br(htmlspecialchars($vehicle['description'])); ?>
          </p>
        </div>

        <!-- Technical Specifications Table -->
        <div class="autora-form-card mb-5">
          <h2 class="font-heading mb-4" style="font-size: 1.35rem; text-transform: uppercase;">Technical Specifications</h2>
          <table class="details-specs-table">
            <tbody>
              <tr>
                <td>Brand &amp; Make</td>
                <td><?php echo htmlspecialchars($vehicle['brand_name'] ?? 'N/A'); ?></td>
              </tr>
              <tr>
                <td>Model / Variant</td>
                <td><?php echo htmlspecialchars($vehicle['model']); ?> <?php echo htmlspecialchars($vehicle['variant'] ?? ''); ?></td>
              </tr>
              <tr>
                <td>Manufacturing Year</td>
                <td><?php echo htmlspecialchars($vehicle['year_manufacture']); ?></td>
              </tr>
              <tr>
                <td>Registration Year</td>
                <td><?php echo htmlspecialchars($vehicle['year_registration'] ?? 'Unregistered / Ready for BRTA'); ?></td>
              </tr>
              <tr>
                <td>Mileage</td>
                <td><?php echo number_format($vehicle['mileage_km']); ?> km (Verified)</td>
              </tr>
              <tr>
                <td>Engine Capacity (CC)</td>
                <td><?php echo $vehicle['engine_cc'] ? number_format($vehicle['engine_cc']) . ' cc' : 'Dual Electric Motors'; ?></td>
              </tr>
              <tr>
                <td>Fuel Type</td>
                <td><?php echo htmlspecialchars($vehicle['fuel_type']); ?></td>
              </tr>
              <tr>
                <td>Transmission</td>
                <td><?php echo htmlspecialchars($vehicle['transmission']); ?></td>
              </tr>
              <tr>
                <td>Drivetrain</td>
                <td><?php echo htmlspecialchars($vehicle['drive_type']); ?></td>
              </tr>
              <tr>
                <td>Body Type</td>
                <td><?php echo htmlspecialchars($vehicle['body_type']); ?></td>
              </tr>
              <tr>
                <td>Exterior Color</td>
                <td><?php echo htmlspecialchars($vehicle['exterior_color']); ?></td>
              </tr>
              <tr>
                <td>Interior Trim</td>
                <td><?php echo htmlspecialchars($vehicle['interior_color']); ?></td>
              </tr>
              <tr>
                <td>Auction Sheet Grade</td>
                <td>Grade <?php echo htmlspecialchars($vehicle['auction_grade'] ?? '5.0'); ?> (100% Verifiable)</td>
              </tr>
              <tr>
                <td>Chassis / VIN</td>
                <td><?php echo htmlspecialchars($vehicle['chassis_no'] ?? 'Available on Request'); ?></td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Features & Equipment Checklist -->
        <?php if (!empty($featuresList)): ?>
          <div class="autora-form-card mb-5">
            <h2 class="font-heading mb-4" style="font-size: 1.35rem; text-transform: uppercase;">Features &amp; Equipment</h2>
            <div class="row g-3">
              <?php foreach ($featuresList as $feat): ?>
                <div class="col-md-6 d-flex align-items-center gap-2">
                  <i data-lucide="check" class="text-gold" style="width: 18px; height: 18px; flex-shrink: 0;"></i>
                  <span style="font-size: 0.9rem; color: #E5E7EB;"><?php echo htmlspecialchars($feat); ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <!-- Showroom Trust Guarantee -->
        <div class="p-4 rounded-3 border border-secondary border-opacity-25" style="background: rgba(214, 173, 96, 0.04);">
          <div class="d-flex align-items-center gap-3 mb-2">
            <i data-lucide="shield-check" class="text-gold" style="width: 28px; height: 28px;"></i>
            <h4 class="font-heading m-0" style="font-size: 1.1rem; text-transform: uppercase;">AUTORA Certified Assurance</h4>
          </div>
          <p class="text-secondary mb-0" style="font-size: 0.85rem; line-height: 1.6;">
            Every vehicle sold through AUTORA comes with genuine auction verification documentation, verified Japanese export certificates, fast BRTA registration assistance, and up to 2 years of scheduled complimentary servicing.
          </p>
        </div>

      </div>

      <!-- Right Column: Floating Inquiry Panel -->
      <div class="col-lg-4">
        <aside class="floating-inquiry-box">
          <div class="mb-4">
            <span class="text-muted" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em;">Showroom Asking Price</span>
            <div class="text-gradient-gold font-heading" style="font-size: 2rem; font-weight: 800; line-height: 1.1;">
              <?php echo formatBDT($vehicle['price_bdt']); ?>
            </div>
            <div class="text-secondary" style="font-size: 0.8rem; margin-top: 4px;">
              Includes customs clearance &amp; import taxes in Dhaka.
            </div>
          </div>

          <!-- Direct CTAs -->
          <div class="d-flex flex-column gap-2 mb-4">
            <a href="<?php echo BASE_URL; ?>/test-drive.php?vehicle_id=<?php echo $vehicle['id']; ?>" class="btn-gold w-100">
              <i data-lucide="calendar"></i>
              <span>Book a Test Drive</span>
            </a>
            
            <?php 
            $waText = "Hello AUTORA Concierge, I am interested in inquiring about the " . $vehicle['title'] . " (Price: " . formatBDT($vehicle['price_bdt']) . ").";
            $waUrl = "https://wa.me/" . preg_replace('/[^0-9]/', '', SHOWROOM_HOTLINE_TEL) . "?text=" . urlencode($waText);
            ?>
            <a href="<?php echo $waUrl; ?>" target="_blank" rel="noopener" class="btn-ghost w-100" style="border-color: rgba(37, 211, 102, 0.5); color: #25D366;">
              <i data-lucide="message-circle"></i>
              <span>WhatsApp Inquiry</span>
            </a>

            <a href="tel:<?php echo SHOWROOM_HOTLINE_TEL; ?>" class="btn-ghost w-100">
              <i data-lucide="phone"></i>
              <span>Call Showroom Concierge</span>
            </a>
          </div>

          <!-- Quick Message Form -->
          <div class="border-top border-secondary border-opacity-25 pt-4">
            <h4 class="font-heading mb-3" style="font-size: 1rem; text-transform: uppercase;">Quick Vehicle Inquiry</h4>

            <?php if ($inquirySuccess): ?>
              <div class="alert-autora-success">
                Thank you! Your inquiry has been logged. Our concierge specialist will call you shortly.
              </div>
            <?php endif; ?>

            <?php if (!empty($inquiryError)): ?>
              <div class="alert alert-danger" style="font-size: 0.85rem;">
                <?php echo htmlspecialchars($inquiryError); ?>
              </div>
            <?php endif; ?>

            <form action="" method="POST">
              <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

              <div class="mb-3">
                <label class="form-label">Your Full Name *</label>
                <input type="text" name="name" class="form-control" required placeholder="e.g. Tariq Mahmud">
              </div>

              <div class="mb-3">
                <label class="form-label">Phone Number (+880) *</label>
                <input type="tel" name="phone" class="form-control" required placeholder="e.g. 01765-XXXXXX">
              </div>

              <div class="mb-3">
                <label class="form-label">Email Address (Optional)</label>
                <input type="email" name="email" class="form-control" placeholder="name@domain.com">
              </div>

              <div class="mb-3">
                <label class="form-label">Message / Questions</label>
                <textarea name="message" class="form-control" rows="3" placeholder="I would like to inquire about auction sheet and viewing availability..."></textarea>
              </div>

              <button type="submit" name="submit_inquiry" class="btn-gold w-100">
                <i data-lucide="send"></i>
                <span>Send Inquiry</span>
              </button>
            </form>
          </div>

          <!-- Showroom Locations Preview -->
          <div class="mt-4 pt-3 border-top border-secondary border-opacity-25" style="font-size: 0.78rem; color: var(--text-muted);">
            <div><strong>Viewing Locations:</strong> Gulshan-2 &amp; Tejgaon, Dhaka</div>
            <div><strong>Hours:</strong> <?php echo SHOWROOM_HOURS; ?></div>
          </div>
        </aside>
      </div>

    </div>

    <!-- Similar Vehicles Row -->
    <?php if (!empty($similarVehicles)): ?>
      <div class="mt-5 pt-5 border-top border-secondary border-opacity-25">
        <h2 class="section-title mb-4">SIMILAR <span class="text-gradient-gold">VEHICLES</span></h2>
        <div class="vehicles-grid">
          <?php foreach ($similarVehicles as $sv): if ($sv['id'] === $vehicle['id']) continue; ?>
            <article class="vehicle-card">
              <div class="vehicle-media">
                <span class="vehicle-condition-badge"><?php echo htmlspecialchars($sv['vehicle_condition']); ?></span>
                <img src="<?php echo get_vehicle_image_url($sv['main_image']); ?>" alt="<?php echo htmlspecialchars($sv['title']); ?>" class="vehicle-img" loading="lazy" onerror="this.src='<?php echo ASSETS_URL; ?>/images/cars/porsche-gt3rs.jpg';">
              </div>
              <div class="vehicle-body">
                <div class="vehicle-brand-tag"><?php echo htmlspecialchars($sv['brand_name'] ?? 'PRESTIGE'); ?> &bull; <?php echo $sv['year_manufacture']; ?></div>
                <h3 class="vehicle-title">
                  <a href="<?php echo BASE_URL; ?>/vehicle-details.php?slug=<?php echo urlencode($sv['slug']); ?>">
                    <?php echo htmlspecialchars($sv['title']); ?>
                  </a>
                </h3>
                <div class="vehicle-footer mt-auto">
                  <div class="vehicle-price-col">
                    <span class="price-val"><?php echo formatBDT($sv['price_bdt']); ?></span>
                  </div>
                  <a href="<?php echo BASE_URL; ?>/vehicle-details.php?slug=<?php echo urlencode($sv['slug']); ?>" class="btn-card-details">
                    <span>View Details</span>
                  </a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
