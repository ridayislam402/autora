<?php
$admin_title = 'Vehicle Categories';
require_once __DIR__ . '/admin-header.php';

$db = getDb();
$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_cat'])) {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $err = 'Invalid security session.';
    } else {
        $name = sanitize($_POST['name'] ?? '');
        $icon = sanitize($_POST['icon'] ?? 'car');
        $desc = sanitize($_POST['description'] ?? '');

        if (empty($name)) {
            $err = 'Category name is required.';
        } else {
            $slug = slugify($name);
            try {
                $stmt = $db->prepare("INSERT INTO categories (name, slug, icon, description, display_order)
                                      VALUES (:name, :slug, :icon, :desc, 1)");
                $stmt->execute(['name' => $name, 'slug' => $slug, 'icon' => $icon, 'desc' => $desc]);
                $msg = 'Category added successfully.';
            } catch (Exception $e) {
                $err = 'Category exists or error: ' . $e->getMessage();
            }
        }
    }
}

$categories = getAllCategories();
?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h3 style="font-family: 'Space Grotesk'; font-size: 1.4rem; font-weight: 800; margin: 0; text-transform: uppercase;">
      Vehicle Categories (<?php echo count($categories); ?>)
    </h3>
    <span style="font-size: 0.8rem; color: var(--admin-muted);">Manage showroom classes and body types.</span>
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
  <div class="col-lg-8">
    <div class="admin-card p-0 overflow-hidden">
      <div class="table-responsive">
        <table class="table-dark-custom">
          <thead>
            <tr>
              <th>Category Name</th>
              <th>Icon</th>
              <th>Description</th>
              <th>Vehicles</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($categories as $c): ?>
              <tr>
                <td><strong class="text-white"><?php echo htmlspecialchars($c['name']); ?></strong></td>
                <td><i data-lucide="<?php echo htmlspecialchars($c['icon'] ?? 'car'); ?>" class="text-gold" style="width: 18px; height: 18px;"></i></td>
                <td style="font-size: 0.82rem; color: var(--admin-muted);"><?php echo htmlspecialchars($c['description']); ?></td>
                <td style="color: var(--admin-gold); font-weight: 700;"><?php echo $c['vehicle_count']; ?> vehicles</td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="admin-card">
      <h4 style="font-family: 'Space Grotesk'; font-size: 1.1rem; font-weight: 700; margin-bottom: 1.25rem; text-transform: uppercase;">
        Add New Category
      </h4>
      <form action="" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

        <div class="mb-3">
          <label class="form-label" style="font-size: 0.75rem;">Category Title *</label>
          <input type="text" name="name" class="form-control-admin" required placeholder="e.g. Hypercars">
        </div>

        <div class="mb-3">
          <label class="form-label" style="font-size: 0.75rem;">Lucide Icon Name</label>
          <input type="text" name="icon" class="form-control-admin" value="zap" placeholder="e.g. zap, shield, car, sparkles">
        </div>

        <div class="mb-3">
          <label class="form-label" style="font-size: 0.75rem;">Description</label>
          <textarea name="description" class="form-control-admin" rows="3" placeholder="Category bio..."></textarea>
        </div>

        <button type="submit" name="add_cat" class="btn-gold w-100 py-2">
          <i data-lucide="plus"></i>
          <span>Save Category</span>
        </button>
      </form>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/admin-footer.php'; ?>
