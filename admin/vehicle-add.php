<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$db = getDb();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_vehicle'])) {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Security verification failed.';
    } else {
        $brandId = (int)($_POST['brand_id'] ?? 0);
        $catId = (int)($_POST['category_id'] ?? 0);
        $title = sanitize($_POST['title'] ?? '');
        $model = sanitize($_POST['model'] ?? '');
        $variant = sanitize($_POST['variant'] ?? '');
        $yearMfg = (int)($_POST['year_manufacture'] ?? date('Y'));
        $yearReg = (int)($_POST['year_registration'] ?? 0);
        $price = (int)($_POST['price_bdt'] ?? 0);
        $mileage = (int)($_POST['mileage_km'] ?? 0);
        $fuel = sanitize($_POST['fuel_type'] ?? 'Petrol');
        $trans = sanitize($_POST['transmission'] ?? 'Automatic');
        $engineCc = (int)($_POST['engine_cc'] ?? 3000);
        $bodyType = sanitize($_POST['body_type'] ?? 'SUV');
        $extColor = sanitize($_POST['exterior_color'] ?? '');
        $intColor = sanitize($_POST['interior_color'] ?? '');
        $driveType = sanitize($_POST['drive_type'] ?? 'AWD');
        $condition = sanitize($_POST['vehicle_condition'] ?? 'Reconditioned');
        $auctionGrade = sanitize($_POST['auction_grade'] ?? '5.0');
        $chassis = sanitize($_POST['chassis_no'] ?? '');
        $desc = sanitize($_POST['description'] ?? '');
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
        $status = sanitize($_POST['status'] ?? 'Available');

        // Features list
        $featuresArr = array_filter(array_map('trim', explode("\n", $_POST['features'] ?? '')));

        // Image Handling
        $mainImage = 'assets/images/cars/porsche-gt3rs.jpg'; // default placeholder
        if (!empty($_FILES['main_image']['name'])) {
            if ($_FILES['main_image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = dirname(__DIR__) . '/uploads/vehicles/';
                if (!is_dir($uploadDir)) @mkdir($uploadDir, 0777, true);

                $mime = '';
                if (function_exists('mime_content_type')) {
                    $mime = @mime_content_type($_FILES['main_image']['tmp_name']);
                }
                if (empty($mime) && function_exists('getimagesize')) {
                    $imgSize = @getimagesize($_FILES['main_image']['tmp_name']);
                    if ($imgSize && !empty($imgSize['mime'])) {
                        $mime = $imgSize['mime'];
                    }
                }

                $ext = strtolower(pathinfo($_FILES['main_image']['name'], PATHINFO_EXTENSION));
                $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'avif'];
                $allowedMimes = ['image/jpeg', 'image/pjpeg', 'image/png', 'image/x-png', 'image/webp', 'image/avif'];

                if (in_array($ext, $allowedExts) && (empty($mime) || in_array($mime, $allowedMimes))) {
                    $filename = 'car_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                    if (move_uploaded_file($_FILES['main_image']['tmp_name'], $uploadDir . $filename)) {
                        $mainImage = 'uploads/vehicles/' . $filename;
                    } else {
                        $error = 'Failed to save uploaded image to server storage.';
                    }
                } else {
                    $error = 'Invalid image format. Please upload JPG, PNG, or WebP format.';
                }
            } else {
                $error = 'Image upload error code: ' . $_FILES['main_image']['error'];
            }
        }

        if (empty($title) || empty($model) || !$price || !$brandId || !$catId) {
            $error = 'Please fill in all mandatory fields: Brand, Category, Title, Model, and Price.';
        } else {
            $slug = slugify($title) . '-' . time();
            try {
                $stmt = $db->prepare("INSERT INTO vehicles 
                    (title, slug, brand_id, category_id, model, variant, year_manufacture, year_registration, price_bdt, mileage_km, fuel_type, transmission, engine_cc, body_type, exterior_color, interior_color, drive_type, vehicle_condition, auction_grade, chassis_no, description, features, main_image, is_featured, status)
                    VALUES (:title, :slug, :bid, :cid, :model, :variant, :ymfg, :yreg, :price, :mileage, :fuel, :trans, :cc, :btype, :extc, :intc, :drive, :cond, :grade, :chassis, :descr, :feat, :img, :feat_stat, :status)");
                
                $stmt->execute([
                    'title' => $title,
                    'slug' => $slug,
                    'bid' => $brandId,
                    'cid' => $catId,
                    'model' => $model,
                    'variant' => $variant,
                    'ymfg' => $yearMfg,
                    'yreg' => $yearReg ?: null,
                    'price' => $price,
                    'mileage' => $mileage,
                    'fuel' => $fuel,
                    'trans' => $trans,
                    'cc' => $engineCc,
                    'btype' => $bodyType,
                    'extc' => $extColor,
                    'intc' => $intColor,
                    'drive' => $driveType,
                    'cond' => $condition,
                    'grade' => $auctionGrade,
                    'chassis' => $chassis,
                    'descr' => $desc,
                    'feat' => json_encode(array_values($featuresArr)),
                    'img' => $mainImage,
                    'feat_stat' => $isFeatured,
                    'status' => $status
                ]);

                header("Location: " . BASE_URL . "/admin/vehicles.php");
                exit;
            } catch (Exception $e) {
                $error = 'Error saving vehicle: ' . $e->getMessage();
            }
        }
    }
}

$admin_title = 'Add New Vehicle';
$allBrands = getAllBrands();
$allCategories = getAllCategories();
require_once __DIR__ . '/admin-header.php';
?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h3 style="font-family: 'Space Grotesk'; font-size: 1.4rem; font-weight: 800; margin: 0; text-transform: uppercase;">
      Add New Vehicle to Stock
    </h3>
    <span style="font-size: 0.8rem; color: var(--admin-muted);">Catalog a new luxury import or showroom acquisition.</span>
  </div>
  <a href="<?php echo BASE_URL; ?>/admin/vehicles.php" class="btn-outline-custom">
    <i data-lucide="arrow-left"></i>
    <span>Back to Inventory</span>
  </a>
</div>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger mb-4" style="font-size: 0.88rem;">
    <?php echo htmlspecialchars($error); ?>
  </div>
<?php endif; ?>

<div class="admin-card">
  <form action="" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

    <div class="row g-4">
      <div class="col-md-6">
        <label class="form-label" style="font-size: 0.75rem;">Automotive Brand *</label>
        <select name="brand_id" class="form-select-admin" required>
          <option value="">-- Select Brand --</option>
          <?php foreach ($allBrands as $b): ?>
            <option value="<?php echo $b['id']; ?>"><?php echo htmlspecialchars($b['name']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label" style="font-size: 0.75rem;">Vehicle Category / Class *</label>
        <select name="category_id" class="form-select-admin" required>
          <option value="">-- Select Category --</option>
          <?php foreach ($allCategories as $c): ?>
            <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-8">
        <label class="form-label" style="font-size: 0.75rem;">Full Vehicle Title *</label>
        <input type="text" name="title" class="form-control-admin" required placeholder="e.g. Toyota Land Cruiser 300 ZX Modellista Aero">
      </div>

      <div class="col-md-4">
        <label class="form-label" style="font-size: 0.75rem;">Model Name *</label>
        <input type="text" name="model" class="form-control-admin" required placeholder="e.g. Land Cruiser 300">
      </div>

      <div class="col-md-4">
        <label class="form-label" style="font-size: 0.75rem;">Variant / Package</label>
        <input type="text" name="variant" class="form-control-admin" placeholder="e.g. ZX Modellista Aero">
      </div>

      <div class="col-md-4">
        <label class="form-label" style="font-size: 0.75rem;">Manufacturing Year *</label>
        <input type="number" name="year_manufacture" class="form-control-admin" required value="<?php echo date('Y'); ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label" style="font-size: 0.75rem;">Registration Year (BRTA)</label>
        <input type="number" name="year_registration" class="form-control-admin" placeholder="Leave empty if unregistered">
      </div>

      <div class="col-md-4">
        <label class="form-label" style="font-size: 0.75rem;">Showroom Price in BDT (৳) *</label>
        <input type="number" name="price_bdt" class="form-control-admin" required placeholder="e.g. 48500000">
      </div>

      <div class="col-md-4">
        <label class="form-label" style="font-size: 0.75rem;">Mileage (km)</label>
        <input type="number" name="mileage_km" class="form-control-admin" value="0">
      </div>

      <div class="col-md-4">
        <label class="form-label" style="font-size: 0.75rem;">Engine CC</label>
        <input type="number" name="engine_cc" class="form-control-admin" value="3000">
      </div>

      <div class="col-md-3">
        <label class="form-label" style="font-size: 0.75rem;">Fuel Type</label>
        <select name="fuel_type" class="form-select-admin">
          <option value="Octane / Petrol">Octane / Petrol</option>
          <option value="Hybrid (Self-Charging)">Hybrid (Self-Charging)</option>
          <option value="Plug-in Hybrid (PHEV)">Plug-in Hybrid (PHEV)</option>
          <option value="100% Electric">100% Electric (EV)</option>
          <option value="Diesel Turbo">Diesel Turbo</option>
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label" style="font-size: 0.75rem;">Transmission</label>
        <select name="transmission" class="form-select-admin">
          <option value="Automatic">Automatic</option>
          <option value="Direct Shift (PDK / DCT)">Direct Shift (PDK / DCT)</option>
          <option value="e-CVT">e-CVT</option>
          <option value="Manual">Manual</option>
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label" style="font-size: 0.75rem;">Drivetrain</label>
        <select name="drive_type" class="form-select-admin">
          <option value="All-Wheel Drive (AWD)">All-Wheel Drive (AWD)</option>
          <option value="Full-Time 4WD">Full-Time 4WD</option>
          <option value="Rear-Wheel Drive (RWD)">Rear-Wheel Drive (RWD)</option>
          <option value="Front-Wheel Drive (FWD)">Front-Wheel Drive (FWD)</option>
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label" style="font-size: 0.75rem;">Body Type</label>
        <select name="body_type" class="form-select-admin">
          <option value="SUV">SUV / 4x4</option>
          <option value="Sedan">Sedan / Saloon</option>
          <option value="Coupe">Coupe</option>
          <option value="Sports">Sports / Exotic</option>
          <option value="VIP MPV">VIP MPV &amp; Van</option>
          <option value="Hybrid">Hybrid</option>
          <option value="Electric">Electric (EV)</option>
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label" style="font-size: 0.75rem;">Vehicle Condition</label>
        <select name="vehicle_condition" class="form-select-admin">
          <option value="Reconditioned">Japanese Reconditioned</option>
          <option value="Brand New">Brand New</option>
          <option value="Pre-Owned">Certified Pre-Owned</option>
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label" style="font-size: 0.75rem;">Auction Grade</label>
        <input type="text" name="auction_grade" class="form-control-admin" value="5.0" placeholder="e.g. 5.0, 4.5, S">
      </div>

      <div class="col-md-4">
        <label class="form-label" style="font-size: 0.75rem;">Chassis / VIN Number</label>
        <input type="text" name="chassis_no" class="form-control-admin" placeholder="e.g. WP0AF2A97RS129841">
      </div>

      <div class="col-md-6">
        <label class="form-label" style="font-size: 0.75rem;">Exterior Color</label>
        <input type="text" name="exterior_color" class="form-control-admin" placeholder="e.g. Pearl White Crystal Shine">
      </div>

      <div class="col-md-6">
        <label class="form-label" style="font-size: 0.75rem;">Interior Trim</label>
        <input type="text" name="interior_color" class="form-control-admin" placeholder="e.g. Saddle Tan Smooth Leather">
      </div>

      <div class="col-md-6">
        <label class="form-label" style="font-size: 0.75rem;">Primary Vehicle Photograph</label>
        <input type="file" name="main_image" class="form-control-admin" accept="image/jpeg,image/png,image/webp">
      </div>

      <div class="col-md-3">
        <label class="form-label" style="font-size: 0.75rem;">Showroom Status</label>
        <select name="status" class="form-select-admin">
          <option value="Available">Available</option>
          <option value="Booked">Booked</option>
          <option value="Sold">Sold</option>
        </select>
      </div>

      <div class="col-md-3 d-flex align-items-center">
        <div class="form-check mt-4">
          <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" checked>
          <label class="form-check-label" for="is_featured" style="font-size: 0.85rem; color: #FFFFFF;">
            Feature on Homepage
          </label>
        </div>
      </div>

      <div class="col-12">
        <label class="form-label" style="font-size: 0.75rem;">Detailed Vehicle Description</label>
        <textarea name="description" class="form-control-admin" rows="4" placeholder="Comprehensive vehicle overview..."></textarea>
      </div>

      <div class="col-12">
        <label class="form-label" style="font-size: 0.75rem;">Features &amp; Equipment (One feature per line)</label>
        <textarea name="features" class="form-control-admin" rows="5" placeholder="Modellista Aero Body Kit&#10;JBL 14-Speaker Audio&#10;Dual Rear Cinema Displays&#10;Cooler Box Refrigerator"></textarea>
      </div>

      <div class="col-12 mt-4">
        <button type="submit" name="save_vehicle" class="btn-gold py-3 px-5">
          <i data-lucide="check"></i>
          <span>Save &amp; Publish Vehicle</span>
        </button>
      </div>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/admin-footer.php'; ?>
