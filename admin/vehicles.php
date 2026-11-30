<?php
$admin_title = 'Vehicle Inventory Management';
require_once __DIR__ . '/admin-header.php';

$db = getDb();

// Delete Action
$actionMessage = '';
if (isset($_GET['action']) && $_GET['action'] === 'delete' && !empty($_GET['id'])) {
    if (verify_csrf($_GET['token'] ?? '')) {
        $delId = (int)$_GET['id'];
        $delStmt = $db->prepare("DELETE FROM vehicles WHERE id = :id");
        $delStmt->execute(['id' => $delId]);
        $actionMessage = 'Vehicle successfully removed from inventory.';
    }
}

// Toggle Featured
if (isset($_GET['action']) && $_GET['action'] === 'toggle_featured' && !empty($_GET['id'])) {
    if (verify_csrf($_GET['token'] ?? '')) {
        $featId = (int)$_GET['id'];
        $db->prepare("UPDATE vehicles SET is_featured = IF(is_featured=1, 0, 1) WHERE id = :id")->execute(['id' => $featId]);
        $actionMessage = 'Vehicle featured status updated.';
    }
}

// Change Status
if (isset($_GET['action']) && $_GET['action'] === 'status' && !empty($_GET['id']) && !empty($_GET['val'])) {
    if (verify_csrf($_GET['token'] ?? '')) {
        $statId = (int)$_GET['id'];
        $val = sanitize($_GET['val']);
        if (in_array($val, ['Available', 'Booked', 'Sold'])) {
            $db->prepare("UPDATE vehicles SET status = :val WHERE id = :id")->execute(['val' => $val, 'id' => $statId]);
            $actionMessage = 'Vehicle status updated to ' . $val . '.';
        }
    }
}

$allVehicles = getVehicles([], 100);
?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h3 style="font-family: 'Space Grotesk'; font-size: 1.4rem; font-weight: 800; margin: 0; text-transform: uppercase;">
      Showroom Inventory (<?php echo count($allVehicles); ?>)
    </h3>
    <span style="font-size: 0.8rem; color: var(--admin-muted);">Manage specifications, pricing in BDT, and showroom availability.</span>
  </div>
  <a href="<?php echo BASE_URL; ?>/admin/vehicle-add.php" class="btn-gold">
    <i data-lucide="plus-circle"></i>
    <span>Add New Vehicle</span>
  </a>
</div>

<?php if (!empty($actionMessage)): ?>
  <div class="alert alert-success bg-opacity-10 border border-success text-success mb-4" style="font-size: 0.88rem;">
    <?php echo htmlspecialchars($actionMessage); ?>
  </div>
<?php endif; ?>

<div class="admin-card p-0 overflow-hidden">
  <div class="table-responsive">
    <table class="table-dark-custom">
      <thead>
        <tr>
          <th>Vehicle / Make</th>
          <th>Condition</th>
          <th>Year</th>
          <th>Price (BDT)</th>
          <th>Mileage</th>
          <th>Status</th>
          <th>Featured</th>
          <th style="text-align: right;">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($allVehicles as $v): ?>
          <tr>
            <td>
              <div class="d-flex align-items-center gap-3">
                <img src="<?php echo get_vehicle_image_url($v['main_image']); ?>" alt="" style="width: 54px; height: 38px; object-fit: cover; border-radius: 4px;" onerror="this.src='<?php echo ASSETS_URL; ?>/images/cars/porsche-gt3rs.jpg';">
                <div>
                  <div class="fw-bold"><?php echo htmlspecialchars($v['title']); ?></div>
                  <div style="font-size: 0.75rem; color: var(--admin-gold);"><?php echo htmlspecialchars($v['brand_name'] ?? ''); ?> &bull; <?php echo htmlspecialchars($v['body_type']); ?></div>
                </div>
              </div>
            </td>
            <td>
              <span class="badge-status badge-confirmed"><?php echo htmlspecialchars($v['vehicle_condition']); ?></span>
            </td>
            <td><?php echo $v['year_manufacture']; ?></td>
            <td style="font-family: 'Space Grotesk'; font-weight: 700; color: var(--admin-gold);">
              <?php echo formatBDT($v['price_bdt']); ?>
            </td>
            <td><?php echo number_format($v['mileage_km']); ?> km</td>
            <td>
              <div class="dropdown d-inline-block">
                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" style="font-size: 0.75rem; color: #fff;">
                  <?php echo $v['status']; ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-dark" style="font-size: 0.8rem;">
                  <li><a class="dropdown-item" href="?action=status&id=<?php echo $v['id']; ?>&val=Available&token=<?php echo csrf_token(); ?>">Available</a></li>
                  <li><a class="dropdown-item" href="?action=status&id=<?php echo $v['id']; ?>&val=Booked&token=<?php echo csrf_token(); ?>">Booked</a></li>
                  <li><a class="dropdown-item" href="?action=status&id=<?php echo $v['id']; ?>&val=Sold&token=<?php echo csrf_token(); ?>">Sold</a></li>
                </ul>
              </div>
            </td>
            <td>
              <a href="?action=toggle_featured&id=<?php echo $v['id']; ?>&token=<?php echo csrf_token(); ?>" class="text-decoration-none">
                <?php if ($v['is_featured']): ?>
                  <span class="badge bg-warning text-dark"><i data-lucide="star" style="width: 12px; height: 12px;"></i> Featured</span>
                <?php else: ?>
                  <span class="text-muted" style="font-size: 0.8rem;">Standard</span>
                <?php endif; ?>
              </a>
            </td>
            <td style="text-align: right;">
              <a href="<?php echo BASE_URL; ?>/vehicle-details.php?slug=<?php echo urlencode($v['slug']); ?>" target="_blank" class="btn-outline-custom" style="padding: 0.35rem 0.65rem;" title="View Live">
                <i data-lucide="eye" style="width: 14px; height: 14px;"></i>
              </a>
              <a href="<?php echo BASE_URL; ?>/admin/vehicle-edit.php?id=<?php echo $v['id']; ?>" class="btn-outline-custom" style="padding: 0.35rem 0.65rem;" title="Edit Vehicle">
                <i data-lucide="edit-3" style="width: 14px; height: 14px;"></i>
              </a>
              <a href="?action=delete&id=<?php echo $v['id']; ?>&token=<?php echo csrf_token(); ?>" onclick="return confirm('Are you sure you want to permanently delete this vehicle?');" class="btn-outline-custom text-danger" style="padding: 0.35rem 0.65rem;" title="Delete">
                <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/admin-footer.php'; ?>
