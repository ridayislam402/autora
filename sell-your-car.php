<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Sell Your Car | Consignment Atelier';
$page_desc = 'Consign or sell your luxury or reconditioned vehicle through AUTORA in Dhaka. Benefit from our verified buyer network and maximum valuation.';

$submissionRef = '';
$isSubmitted = false;
$errorMessage = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['submit_sell'])) {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errorMessage = 'Security session expired. Please reload and submit again.';
    } else {
        $ownerName = sanitize($_POST['owner_name'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $brand = sanitize($_POST['brand'] ?? '');
        $model = sanitize($_POST['model'] ?? '');
        $yearMfg = (int)($_POST['year_manufacture'] ?? 0);
        $yearReg = (int)($_POST['year_registration'] ?? 0);
        $mileage = (int)($_POST['mileage_km'] ?? 0);
        $askingPrice = (int)($_POST['asking_price_bdt'] ?? 0);
        $condition = sanitize($_POST['vehicle_condition'] ?? 'Used');
        $desc = sanitize($_POST['description'] ?? '');

        // Bangladeshi Phone Validation
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        $isValidBdPhone = preg_match('/^(?:8801|01)[3-9]\d{8}$/', $cleanPhone);

        if (empty($ownerName) || empty($phone) || empty($brand) || empty($model) || !$yearMfg || !$askingPrice) {
            $errorMessage = 'Please complete all required fields marked with an asterisk (*).';
        } elseif (!$isValidBdPhone) {
            $errorMessage = 'Please provide a valid Bangladeshi phone number (e.g. 01765-XXXXXX).';
        } else {
            // Handle Photo Upload (if uploaded)
            $uploadedPhotos = [];
            if (!empty($_FILES['photos']['name'][0])) {
                $uploadDir = __DIR__ . '/uploads/vehicles/';
                if (!is_dir($uploadDir)) {
                    @mkdir($uploadDir, 0777, true);
                }

                $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
                $totalFiles = count($_FILES['photos']['name']);

                for ($i = 0; $i < min($totalFiles, 5); $i++) {
                    if ($_FILES['photos']['error'][$i] === UPLOAD_ERR_OK) {
                        $tmpName = $_FILES['photos']['tmp_name'][$i];
                        $mime = mime_content_type($tmpName);
                        $ext = strtolower(pathinfo($_FILES['photos']['name'][$i], PATHINFO_EXTENSION));

                        if (in_array($mime, $allowedMimes) && in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                            $safeFilename = 'sell_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                            if (move_uploaded_file($tmpName, $uploadDir . $safeFilename)) {
                                $uploadedPhotos[] = 'uploads/vehicles/' . $safeFilename;
                            }
                        }
                    }
                }
            }

            try {
                $db = getDb();
                $submissionRef = generateReference('SELL');
                $stmt = $db->prepare("INSERT INTO sell_car_requests 
                    (reference_no, owner_name, phone, email, brand, model, year_manufacture, year_registration, mileage_km, asking_price_bdt, vehicle_condition, description, photos, status)
                    VALUES (:ref, :name, :phone, :email, :brand, :model, :ymfg, :yreg, :mileage, :price, :cond, :descr, :photos, 'Pending')");
                $stmt->execute([
                    'ref' => $submissionRef,
                    'name' => $ownerName,
                    'phone' => $phone,
                    'email' => $email,
                    'brand' => $brand,
                    'model' => $model,
                    'ymfg' => $yearMfg,
                    'yreg' => $yearReg ?: null,
                    'mileage' => $mileage,
                    'price' => $askingPrice,
                    'cond' => $condition,
                    'descr' => $desc,
                    'photos' => json_encode($uploadedPhotos)
                ]);
                $isSubmitted = true;
            } catch (Exception $e) {
                $errorMessage = 'Failed to record your submission. Please reach our acquisition manager directly at ' . SHOWROOM_HOTLINE;
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container-autora">
    <nav class="breadcrumb-nav" aria-label="breadcrumb">
      <a href="<?php echo BASE_URL; ?>/index.php">Home</a>
      <span>/</span>
      <span class="text-gold">Sell Your Car</span>
    </nav>
    <span class="eyebrow">Premier Consignment Desk</span>
    <h1 class="page-hero-title">SELL OR CONSIGN <span class="text-gradient-gold">YOUR VEHICLE</span></h1>
    <p class="page-hero-subtitle">
      Benefit from our vetted high-net-worth buyer clientele in Dhaka. Receive realistic market valuations, immediate bank wire settlement, or private showroom consignment.
    </p>
  </div>
</section>

<section class="section-padding">
  <div class="container-autora">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        
        <?php if ($isSubmitted): ?>
          <div class="autora-form-card text-center py-5">
            <div class="why-icon-box mx-auto mb-4" style="width: 70px; height: 70px;">
              <i data-lucide="check-circle" style="width: 36px; height: 36px;"></i>
            </div>
            <h2 class="font-heading mb-2">VEHICLE DETAILS SUBMITTED</h2>
            <p class="text-gold font-heading fw-bold mb-3" style="font-size: 1.15rem; letter-spacing: 0.1em;">
              CONSIGNMENT TRACKING ID: <?php echo htmlspecialchars($submissionRef); ?>
            </p>
            <div class="p-3 mb-4 rounded-2 bg-dark border border-secondary border-opacity-25" style="max-width: 500px; margin: 0 auto; font-size: 0.88rem; color: var(--text-secondary);">
              <div class="text-warning mb-1 fw-bold"><i data-lucide="clock" style="width: 14px; height: 14px; vertical-align: middle;"></i> STATUS: UNDER ACQUISITION APPRAISAL</div>
              Our vehicle procurement specialists will inspect the chassis specifications, market demand, and BRTA paper records to deliver an official purchase offer or consignment proposal.
            </div>
            <p class="text-secondary mb-4" style="max-width: 540px; margin: 0 auto;">
              Our evaluation desk will connect with you via phone within 24 business hours.
            </p>
            <div class="d-flex align-items-center justify-content-center gap-3">
              <a href="<?php echo BASE_URL; ?>/index.php" class="btn-ghost">Return to Home</a>
              <a href="<?php echo SHOWROOM_WHATSAPP_LINK; ?>" target="_blank" rel="noopener" class="btn-gold">
                <i data-lucide="message-circle"></i>
                <span>Notify Procurement on WhatsApp</span>
              </a>
            </div>
          </div>
        <?php else: ?>

          <div class="autora-form-card">
            <?php if (!empty($errorMessage)): ?>
              <div class="alert alert-danger mb-4" style="font-size: 0.88rem;">
                <i data-lucide="alert-triangle" style="width: 16px; height: 16px; vertical-align: middle;"></i>
                <?php echo htmlspecialchars($errorMessage); ?>
              </div>
            <?php endif; ?>

            <form action="" method="POST" enctype="multipart/form-data">
              <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

              <h4 class="font-heading text-gold mb-3" style="font-size: 0.95rem; text-transform: uppercase;">1. Owner Information</h4>
              <div class="row g-3 mb-4">
                <div class="col-md-6">
                  <label class="form-label">Full Name of Owner *</label>
                  <input type="text" name="owner_name" class="form-control" required placeholder="e.g. Asif Chowdhury">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Mobile Number (+880) *</label>
                  <input type="tel" name="phone" class="form-control" required placeholder="01765-XXXXXX">
                </div>
                <div class="col-12">
                  <label class="form-label">Email Address (Optional)</label>
                  <input type="email" name="email" class="form-control" placeholder="owner@domain.com">
                </div>
              </div>

              <h4 class="font-heading text-gold mb-3" style="font-size: 0.95rem; text-transform: uppercase;">2. Vehicle Specifications</h4>
              <div class="row g-3 mb-4">
                <div class="col-md-6">
                  <label class="form-label">Vehicle Brand *</label>
                  <input type="text" name="brand" class="form-control" required placeholder="e.g. Toyota, Mercedes, BMW, Porsche">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Exact Model &amp; Grade *</label>
                  <input type="text" name="model" class="form-control" required placeholder="e.g. Harrier Z Leather / Prado TX-L">
                </div>
                <div class="col-md-4">
                  <label class="form-label">Manufacturing Year *</label>
                  <input type="number" name="year_manufacture" class="form-control" required min="1990" max="<?php echo date('Y'); ?>" placeholder="e.g. 2021">
                </div>
                <div class="col-md-4">
                  <label class="form-label">Registration Year (BRTA)</label>
                  <input type="number" name="year_registration" class="form-control" min="1990" max="<?php echo date('Y'); ?>" placeholder="e.g. 2022">
                </div>
                <div class="col-md-4">
                  <label class="form-label">Mileage (km) *</label>
                  <input type="number" name="mileage_km" class="form-control" required placeholder="e.g. 18500">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Vehicle Condition *</label>
                  <select name="vehicle_condition" class="form-select custom-select">
                    <option value="Pre-Owned">Used / Pre-Owned</option>
                    <option value="Reconditioned">Japanese Reconditioned</option>
                    <option value="Brand New">Brand New (Showroom Stock)</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Asking Price in BDT (৳) *</label>
                  <input type="number" name="asking_price_bdt" class="form-control" required placeholder="e.g. 8500000 (85 Lakh)">
                </div>
                <div class="col-12">
                  <label class="form-label">Condition &amp; Equipment Description</label>
                  <textarea name="description" class="form-control" rows="3" placeholder="Describe options, package, Modellista body kits, sunroof, service history..."></textarea>
                </div>
              </div>

              <h4 class="font-heading text-gold mb-3" style="font-size: 0.95rem; text-transform: uppercase;">3. Vehicle Photographs (Optional)</h4>
              <div class="mb-4">
                <label class="form-label">Upload Exterior / Interior Images (Max 5 photos)</label>
                <input type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp" class="form-control">
                <span class="text-muted" style="font-size: 0.75rem;">Supported formats: JPG, PNG, WEBP (Max 5MB each).</span>
              </div>

              <button type="submit" name="submit_sell" class="btn-gold w-100 py-3" style="font-size: 0.95rem;">
                <i data-lucide="upload"></i>
                <span>Submit Vehicle for Consignment Appraisal</span>
              </button>
            </form>
          </div>

        <?php endif; ?>

      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
