<?php
$admin_title = 'Vehicle Consignments & Sell Requests';
require_once __DIR__ . '/admin-header.php';

$db = getDb();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_sell_status'])) {
    if (verify_csrf($_POST['csrf_token'] ?? '')) {
        $sid = (int)$_POST['sell_id'];
        $status = sanitize($_POST['status']);
        $notes = sanitize($_POST['admin_notes'] ?? '');

        if (in_array($status, ['Pending', 'Under Review', 'Approved', 'Rejected'])) {
            $stmt = $db->prepare("UPDATE sell_car_requests SET status = :status, admin_notes = :notes WHERE id = :id");
            $stmt->execute(['status' => $status, 'notes' => $notes, 'id' => $sid]);
            $msg = 'Consignment appraisal status updated to ' . $status . '.';
        }
    }
}

$requests = $db->query("SELECT * FROM sell_car_requests ORDER BY id DESC")->fetchAll();
?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h3 style="font-family: 'Space Grotesk'; font-size: 1.4rem; font-weight: 800; margin: 0; text-transform: uppercase;">
      Vehicle Consignment Submissions (<?php echo count($requests); ?>)
    </h3>
    <span style="font-size: 0.8rem; color: var(--admin-muted);">Appraise vehicles offered by private owners and trade-in clients in Bangladesh.</span>
  </div>
</div>

<?php if (!empty($msg)): ?>
  <div class="alert alert-success bg-opacity-10 border border-success text-success mb-4" style="font-size: 0.88rem;">
    <?php echo htmlspecialchars($msg); ?>
  </div>
<?php endif; ?>

<div class="admin-card p-0 overflow-hidden">
  <div class="table-responsive">
    <table class="table-dark-custom">
      <thead>
        <tr>
          <th>Ref #</th>
          <th>Owner Contact</th>
          <th>Vehicle Model &amp; Year</th>
          <th>Mileage / Condition</th>
          <th>Asking Price (BDT)</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($requests)): ?>
          <?php foreach ($requests as $r): ?>
            <tr>
              <td style="font-family: monospace; font-size: 0.82rem; color: var(--admin-gold);">
                <?php echo htmlspecialchars($r['reference_no']); ?>
                <div style="font-size: 0.72rem; color: var(--admin-muted); font-family: sans-serif;"><?php echo date('d M Y', strtotime($r['created_at'])); ?></div>
              </td>
              <td>
                <div class="fw-bold"><?php echo htmlspecialchars($r['owner_name']); ?></div>
                <a href="tel:<?php echo htmlspecialchars($r['phone']); ?>" class="text-gold" style="font-size: 0.8rem;">
                  <?php echo htmlspecialchars($r['phone']); ?>
                </a>
                <?php if ($r['email']): ?>
                  <div style="font-size: 0.75rem; color: var(--admin-muted);"><?php echo htmlspecialchars($r['email']); ?></div>
                <?php endif; ?>
              </td>
              <td>
                <div class="fw-bold"><?php echo htmlspecialchars($r['brand']); ?> <?php echo htmlspecialchars($r['model']); ?></div>
                <div style="font-size: 0.75rem; color: var(--admin-muted);">Mfg: <?php echo $r['year_manufacture']; ?> &bull; Reg: <?php echo $r['year_registration'] ?: 'N/A'; ?></div>
                <?php if ($r['description']): ?>
                  <div class="mt-1" style="font-size: 0.75rem; color: #D1D5DB;">"<?php echo htmlspecialchars($r['description']); ?>"</div>
                <?php endif; ?>
              </td>
              <td>
                <div><?php echo number_format($r['mileage_km']); ?> km</div>
                <span class="badge-status badge-confirmed" style="font-size: 0.7rem;"><?php echo htmlspecialchars($r['vehicle_condition']); ?></span>
              </td>
              <td style="font-family: 'Space Grotesk'; font-weight: 700; color: var(--admin-gold);">
                <?php echo formatBDT($r['asking_price_bdt']); ?>
              </td>
              <td>
                <span class="badge-status badge-<?php echo strtolower(str_replace(' ', '', $r['status'])); ?>">
                  <?php echo htmlspecialchars($r['status']); ?>
                </span>
                <?php if (!empty($r['admin_notes'])): ?>
                  <div class="mt-1" style="font-size: 0.72rem; color: #9CA3AF;">Note: <?php echo htmlspecialchars($r['admin_notes']); ?></div>
                <?php endif; ?>
              </td>
              <td style="min-width: 220px;">
                <form action="" method="POST" class="d-flex flex-column gap-2">
                  <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                  <input type="hidden" name="sell_id" value="<?php echo $r['id']; ?>">
                  
                  <div class="d-flex gap-2">
                    <select name="status" class="form-select-admin py-1" style="font-size: 0.78rem;">
                      <option value="Pending" <?php echo ($r['status'] === 'Pending') ? 'selected' : ''; ?>>Pending</option>
                      <option value="Under Review" <?php echo ($r['status'] === 'Under Review') ? 'selected' : ''; ?>>Under Review</option>
                      <option value="Approved" <?php echo ($r['status'] === 'Approved') ? 'selected' : ''; ?>>Approved</option>
                      <option value="Rejected" <?php echo ($r['status'] === 'Rejected') ? 'selected' : ''; ?>>Rejected</option>
                    </select>
                    <button type="submit" name="update_sell_status" class="btn-gold py-1 px-2" style="font-size: 0.75rem;">
                      Save
                    </button>
                  </div>
                  <input type="text" name="admin_notes" class="form-control-admin py-1" style="font-size: 0.75rem;" placeholder="Evaluation notes..." value="<?php echo htmlspecialchars($r['admin_notes'] ?? ''); ?>">
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="7" class="text-center py-5 text-muted">No vehicle consignment requests submitted yet.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/admin-footer.php'; ?>
