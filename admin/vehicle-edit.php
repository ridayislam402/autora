<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$db = getDb();
$id = (int)($_GET['id'] ?? 0);
$vehicle = getVehicle($id);

if (!$vehicle) {
    header("Location: " . BASE_URL . "/admin/vehicles.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_vehicle'])) {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Security token invalid.';
    } else {
        $brandId = (int)($_POST['brand_id'] ?? 0);
        $catId = (int)($_POST['category_id'] ?? 0);
        $title = sanitize($_POST['title'] ?? '');
        $model = sanitize($_POST['model'] ?? '');
        $variant = sanitize($_POST['variant'] ?? '');
        $yearMfg = (int)($_POST['year_manufacture'] ?? 2024);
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

        $featuresArr = array_filter(array_map('trim', explode("\n", $_POST['features'] ?? '')));

        // Image Update
        $mainImage = $vehicle['main_image'];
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
                        $error = 'Failed to upload vehicle image to server.';
                    }
                } else {
                    $error = 'Invalid image format. Please upload JPG, PNG, or WebP.';
                }
            } else {
                $error = 'Image upload error code: ' . $_FILES['main_image']['error'];
            }
        }

        try {
            $stmt = $db->prepare("UPDATE vehicles SET
                brand_id = :bid, category_id = :cid, title = :title, model = :model, variant = :variant,
                year_manufacture = :ymfg, year_registration = :yreg, price_bdt = :price, mileage_km = :mileage,
                fuel_type = :fuel, transmission = :trans, engine_cc = :cc, body_type = :btype,
                exterior_color = :extc, interior_color = :intc, drive_type = :drive, vehicle_condition = :cond,
                auction_grade = :grade, chassis_no = :chassis, description = :descr, features = :feat,
                main_image = :img, is_featured = :feat_stat, status = :status
                WHERE id = :id");

            $stmt->execute([
                'bid' => $brandId,
                'cid' => $catId,
                'title' => $title,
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
                'status' => $status,
                'id' => $id
            ]);

            $success = 'Vehicle details updated successfully.';
            $vehicle = getVehicle($id); // refresh
        } catch (Exception $e) {
            $error = 'Update failed: ' . $e->getMessage();
        }
    }
}

// Decode existing features
$existingFeatures = [];
if (!empty($vehicle['features'])) {
    $existingFeatures = json_decode($vehicle['features'], true) ?: [];
}

$admin_title = 'Edit Vehicle: ' . ($vehicle['title'] ?? '');
$allBrands = getAllBrands();
$allCategories = getAllCategories();
require_once __DIR__ . '/admin-header.php';
?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h3 style="font-family: 'Space Grotesk'; font-size: 1.4rem; font-weight: 800; margin: 0; text-transform: uppercase;">
      Edit Vehicle: <?php echo htmlspecialchars($vehicle['title']); ?>
    </h3>
    <span style="font-size: 0.8rem; color: var(--admin-muted);">Update specifications, price, or vehicle status.</span>
  </div>
  <div class="d-flex gap-2">
    <a href="<?php echo BASE_URL; ?>/vehicle-details.php?slug=<?php echo urlencode($vehicle['slug']); ?>" target="_blank" class="btn-outline-custom">
      <i data-lucide="eye"></i>
      <span>Preview Live</span>
    </a>
    <a href="<?php echo BASE_URL; ?>/admin/vehicles.php" class="btn-outline-custom">
      <i data-lucide="arrow-left"></i>
      <span>Inventory</span>
    </a>
  </div>
</div>

<?php if (!empty($success)): ?>
  <div class="alert alert-success bg-opacity-10 border border-success text-success mb-4" style="font-size: 0.88rem;">
    <?php echo htmlspecialchars($success); ?>
  </div>
<?php endif; ?>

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
        <label class="form-label" style="font-size: 0.75rem;">Brand *</label>
        <select name="brand_id" class="form-select-admin" required>
          <?php foreach ($allBrands as $b): ?>
            <option value="<?php echo $b['id']; ?>" <?php echo ($b['id'] == $vehicle['brand_id']) ? 'selected' : ''; ?>>
              <?php echo htmlspecialchars($b['name']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label" style="font-size: 0.75rem;">Category *</label>
        <select name="category_id" class="form-select-admin" required>
          <?php foreach ($allCategories as $c): ?>
            <option value="<?php echo $c['id']; ?>" <?php echo ($c['id'] == $vehicle['category_id']) ? 'selected' : ''; ?>>
              <?php echo htmlspecialchars($c['name']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-8">
        <label class="form-label" style="font-size: 0.75rem;">Full Title *</label>
        <input type="text" name="title" class="form-control-admin" required value="<?php echo htmlspecialchars($vehicle['title']); ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label" style="font-size: 0.75rem;">Model Name *</label>
        <input type="text" name="model" class="form-control-admin" required value="<?php echo htmlspecialchars($vehicle['model']); ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label" style="font-size: 0.75rem;">Variant</label>
        <input type="text" name="variant" class="form-control-admin" value="<?php echo htmlspecialchars($vehicle['variant'] ?? ''); ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label" style="font-size: 0.75rem;">Year of Manufacture *</label>
        <input type="number" name="year_manufacture" class="form-control-admin" required value="<?php echo $vehicle['year_manufacture']; ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label" style="font-size: 0.75rem;">Registration Year</label>
        <input type="number" name="year_registration" class="form-control-admin" value="<?php echo $vehicle['year_registration'] ?? ''; ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label" style="font-size: 0.75rem;">Price in BDT (৳) *</label>
        <input type="number" name="price_bdt" class="form-control-admin" required value="<?php echo $vehicle['price_bdt']; ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label" style="font-size: 0.75rem;">Mileage (km)</label>
        <input type="number" name="mileage_km" class="form-control-admin" value="<?php echo $vehicle['mileage_km']; ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label" style="font-size: 0.75rem;">Engine CC</label>
        <input type="number" name="engine_cc" class="form-control-admin" value="<?php echo $vehicle['engine_cc']; ?>">
      </div>

      <div class="col-md-3">
        <label class="form-label" style="font-size: 0.75rem;">Fuel</label>
        <input type="text" name="fuel_type" class="form-control-admin" value="<?php echo htmlspecialchars($vehicle['fuel_type']); ?>">
      </div>

      <div class="col-md-3">
        <label class="form-label" style="font-size: 0.75rem;">Transmission</label>
        <input type="text" name="transmission" class="form-control-admin" value="<?php echo htmlspecialchars($vehicle['transmission']); ?>">
      </div>

      <div class="col-md-3">
        <label class="form-label" style="font-size: 0.75rem;">Drivetrain</label>
        <input type="text" name="drive_type" class="form-control-admin" value="<?php echo htmlspecialchars($vehicle['drive_type']); ?>">
      </div>

      <div class="col-md-3">
        <label class="form-label" style="font-size: 0.75rem;">Body Type</label>
        <input type="text" name="body_type" class="form-control-admin" value="<?php echo htmlspecialchars($vehicle['body_type']); ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label" style="font-size: 0.75rem;">Condition</label>
        <select name="vehicle_condition" class="form-select-admin">
          <option value="Reconditioned" <?php echo ($vehicle['vehicle_condition'] === 'Reconditioned') ? 'selected' : ''; ?>>Reconditioned</option>
          <option value="Brand New" <?php echo ($vehicle['vehicle_condition'] === 'Brand New') ? 'selected' : ''; ?>>Brand New</option>
          <option value="Pre-Owned" <?php echo ($vehicle['vehicle_condition'] === 'Pre-Owned') ? 'selected' : ''; ?>>Pre-Owned</option>
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label" style="font-size: 0.75rem;">Auction Grade</label>
        <input type="text" name="auction_grade" class="form-control-admin" value="<?php echo htmlspecialchars($vehicle['auction_grade'] ?? ''); ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label" style="font-size: 0.75rem;">Chassis / VIN</label>
        <input type="text" name="chassis_no" class="form-control-admin" value="<?php echo htmlspecialchars($vehicle['chassis_no'] ?? ''); ?>">
      </div>

      <div class="col-md-6">
        <label class="form-label" style="font-size: 0.75rem;">Exterior Color</label>
        <input type="text" name="exterior_color" class="form-control-admin" value="<?php echo htmlspecialchars($vehicle['exterior_color']); ?>">
      </div>

      <div class="col-md-6">
        <label class="form-label" style="font-size: 0.75rem;">Interior Trim</label>
        <input type="text" name="interior_color" class="form-control-admin" value="<?php echo htmlspecialchars($vehicle['interior_color']); ?>">
      </div>

      <div class="col-md-6">
        <label class="form-label" style="font-size: 0.75rem;">Current Photo</label>
        <div class="d-flex align-items-center gap-3">
          <img src="<?php echo get_vehicle_image_url($vehicle['main_image']); ?>" alt="" style="width: 70px; height: 50px; object-fit: cover; border-radius: 6px;" onerror="this.src='<?php echo ASSETS_URL; ?>/images/cars/porsche-gt3rs.jpg';">
          <input type="file" name="main_image" class="form-control-admin" accept="image/jpeg,image/png,image/webp">
        </div>
      </div>

      <div class="col-md-3">
        <label class="form-label" style="font-size: 0.75rem;">Showroom Status</label>
        <select name="status" class="form-select-admin">
          <option value="Available" <?php echo ($vehicle['status'] === 'Available') ? 'selected' : ''; ?>>Available</option>
          <option value="Booked" <?php echo ($vehicle['status'] === 'Booked') ? 'selected' : ''; ?>>Booked</option>
          <option value="Sold" <?php echo ($vehicle['status'] === 'Sold') ? 'selected' : ''; ?>>Sold</option>
        </select>
      </div>

      <div class="col-md-3 d-flex align-items-center">
        <div class="form-check mt-4">
          <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" <?php echo $vehicle['is_featured'] ? 'checked' : ''; ?>>
          <label class="form-check-label" for="is_featured" style="font-size: 0.85rem; color: #FFFFFF;">
            Feature on Homepage
          </label>
        </div>
      </div>

      <div class="col-12">
        <label class="form-label" style="font-size: 0.75rem;">Detailed Vehicle Description</label>
        <textarea name="description" class="form-control-admin" rows="4"><?php echo htmlspecialchars($vehicle['description']); ?></textarea>
      </div>

      <div class="col-12">
        <label class="form-label" style="font-size: 0.75rem;">Features &amp; Equipment (One feature per line)</label>
        <textarea name="features" class="form-control-admin" rows="5"><?php echo htmlspecialchars(implode("\n", $existingFeatures)); ?></textarea>
      </div>

      <div class="col-12 mt-4">
        <button type="submit" name="update_vehicle" class="btn-gold py-3 px-5">
          <i data-lucide="check"></i>
          <span>Save Changes</span>
        </button>
      </div>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/admin-footer.php'; ?>
