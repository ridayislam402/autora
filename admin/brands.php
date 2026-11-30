<?php
$admin_title = 'Automotive Brands';
require_once __DIR__ . '/admin-header.php';

$db = getDb();
$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_brand'])) {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $err = 'Invalid security session.';
    } else {
        $name = sanitize($_POST['name'] ?? '');
        $country = sanitize($_POST['country'] ?? 'Germany');
        $established = (int)($_POST['established'] ?? 1900);
        $desc = sanitize($_POST['description'] ?? '');

        if (empty($name)) {
            $err = 'Brand name is required.';
        } else {
            $slug = slugify($name);
            try {
                $stmt = $db->prepare("INSERT INTO brands (name, slug, country, established, description, is_featured)
                                      VALUES (:name, :slug, :country, :est, :desc, 1)");
                $stmt->execute(['name' => $name, 'slug' => $slug, 'country' => $country, 'est' => $established, 'desc' => $desc]);
                $msg = 'New brand added successfully.';
            } catch (Exception $e) {
                $err = 'Brand already exists or database error: ' . $e->getMessage();
            }
        }
    }
}

$brands = getAllBrands();
?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h3 style="font-family: 'Space Grotesk'; font-size: 1.4rem; font-weight: 800; margin: 0; text-transform: uppercase;">
      Automotive Brands (<?php echo count($brands); ?>)
    </h3>
    <span style="font-size: 0.8rem; color: var(--admin-muted);">Manage prestige marques and brand descriptions.</span>
  </div>
</div>

<?php if (!empty($msg)): ?>
  <div class="alert alert-success bg-opacity-10 border border-success text-success mb-4" style="font-size: 0.88rem;">
    <?php echo htmlspecialchars($msg); ?>
  </div>
<?php endif; ?>

<?php if (!empty($err)): ?>
  <div class="alert alert-danger mb-4" style="font-size: 0.88rem;">
    <?php echo htmlspecialchars($err); ?>
  </div>
<?php endif; ?>

<div class="row g-4">
  <!-- Brands Table -->
  <div class="col-lg-8">
    <div class="admin-card p-0 overflow-hidden">
      <div class="table-responsive">
        <table class="table-dark-custom">
          <thead>
            <tr>
              <th>Brand Name</th>
              <th>Country</th>
              <th>Established</th>
              <th>Stock Count</th>
              <th style="text-align: right;">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($brands as $b): ?>
              <tr>
                <td>
                  <strong class="text-white"><?php echo htmlspecialchars($b['name']); ?></strong>
                  <div style="font-size: 0.75rem; color: var(--admin-muted);"><?php echo htmlspecialchars(substr($b['description'] ?? '', 0, 60)); ?>...</div>
                </td>
                <td><span class="badge-status badge-confirmed"><?php echo htmlspecialchars($b['country']); ?></span></td>
                <td><?php echo $b['established']; ?></td>
                <td style="color: var(--admin-gold); font-weight: 700;"><?php echo $b['vehicle_count']; ?> vehicles</td>
                <td style="text-align: right;">
                  <a href="<?php echo BASE_URL; ?>/brand-details.php?slug=<?php echo urlencode($b['slug']); ?>" target="_blank" class="btn-outline-custom" style="padding: 0.35rem 0.65rem;">
                    <i data-lucide="eye" style="width: 14px; height: 14px;"></i>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Add Brand Form -->
  <div class="col-lg-4">
    <div class="admin-card">
      <h4 style="font-family: 'Space Grotesk'; font-size: 1.1rem; font-weight: 700; margin-bottom: 1.25rem; text-transform: uppercase;">
        Add New Brand
      </h4>
      <form action="" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

        <div class="mb-3">
          <label class="form-label" style="font-size: 0.75rem;">Brand Name *</label>
          <input type="text" name="name" class="form-control-admin" required placeholder="e.g. Lamborghini">
        </div>

        <div class="mb-3">
          <label class="form-label" style="font-size: 0.75rem;">Country of Origin</label>
          <input type="text" name="country" class="form-control-admin" value="Germany" placeholder="e.g. Italy, Japan, UK">
        </div>

        <div class="mb-3">
          <label class="form-label" style="font-size: 0.75rem;">Year Established</label>
          <input type="number" name="established" class="form-control-admin" value="1963">
        </div>

        <div class="mb-3">
          <label class="form-label" style="font-size: 0.75rem;">Heritage Bio</label>
          <textarea name="description" class="form-control-admin" rows="3" placeholder="Brief heritage description..."></textarea>
        </div>

        <button type="submit" name="add_brand" class="btn-gold w-100 py-2">
          <i data-lucide="plus"></i>
          <span>Save Brand</span>
        </button>
      </form>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/admin-footer.php'; ?>
