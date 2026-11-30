<?php
$admin_title = 'Test Drive Bookings';
require_once __DIR__ . '/admin-header.php';

$db = getDb();
$msg = '';

// Update Status / Notes
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_booking_status'])) {
    if (verify_csrf($_POST['csrf_token'] ?? '')) {
        $bid = (int)$_POST['booking_id'];
        $status = sanitize($_POST['status']);
        $notes = sanitize($_POST['admin_notes'] ?? '');

        if (in_array($status, ['Pending', 'Confirmed', 'Completed', 'Cancelled'])) {
            $stmt = $db->prepare("UPDATE test_drive_requests SET status = :status, admin_notes = :notes WHERE id = :id");
            $stmt->execute(['status' => $status, 'notes' => $notes, 'id' => $bid]);
            $msg = 'Booking reference updated to ' . $status . '.';
        }
    }
}

// Fetch all bookings
$bookings = $db->query("SELECT t.*, v.title AS vehicle_title, v.price_bdt 
                        FROM test_drive_requests t 
                        LEFT JOIN vehicles v ON t.vehicle_id = v.id 
                        ORDER BY t.id DESC")->fetchAll();
?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h3 style="font-family: 'Space Grotesk'; font-size: 1.4rem; font-weight: 800; margin: 0; text-transform: uppercase;">
      Test Drive Bookings (<?php echo count($bookings); ?>)
    </h3>
    <span style="font-size: 0.8rem; color: var(--admin-muted);">Review customer appointment slots, update status, and coordinate private viewing bays.</span>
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
          <th>Reference #</th>
          <th>Customer Name &amp; Contact</th>
          <th>Requested Vehicle</th>
          <th>Requested Date &amp; Slot</th>
          <th>Current Status</th>
          <th>Update Status &amp; Notes</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($bookings)): ?>
          <?php foreach ($bookings as $b): ?>
            <tr>
              <td style="font-family: monospace; font-size: 0.82rem; color: var(--admin-gold);">
                <?php echo htmlspecialchars($b['reference_no']); ?>
                <div style="font-size: 0.72rem; color: var(--admin-muted); font-family: sans-serif;"><?php echo date('d M Y, h:i A', strtotime($b['created_at'])); ?></div>
              </td>
              <td>
                <div class="fw-bold"><?php echo htmlspecialchars($b['customer_name']); ?></div>
                <div>
                  <a href="tel:<?php echo htmlspecialchars($b['phone']); ?>" class="text-gold" style="font-size: 0.8rem;">
                    <i data-lucide="phone" style="width: 12px; height: 12px;"></i> <?php echo htmlspecialchars($b['phone']); ?>
                  </a>
                </div>
                <?php if ($b['email']): ?>
                  <div style="font-size: 0.75rem; color: var(--admin-muted);"><?php echo htmlspecialchars($b['email']); ?></div>
                <?php endif; ?>
                <?php if ($b['notes']): ?>
                  <div class="mt-2 p-2 rounded bg-black border border-secondary border-opacity-25" style="font-size: 0.75rem; color: #D1D5DB;">
                    <em>"<?php echo htmlspecialchars($b['notes']); ?>"</em>
                  </div>
                <?php endif; ?>
              </td>
              <td>
                <div class="fw-bold"><?php echo htmlspecialchars($b['vehicle_title'] ?? 'General Showroom Visit'); ?></div>
                <?php if ($b['price_bdt']): ?>
                  <div style="font-size: 0.78rem; color: var(--admin-gold);"><?php echo formatBDT($b['price_bdt']); ?></div>
                <?php endif; ?>
              </td>
              <td>
                <div><?php echo date('D, d M Y', strtotime($b['preferred_date'])); ?></div>
                <div style="font-size: 0.75rem; color: var(--admin-muted);"><?php echo htmlspecialchars($b['preferred_time']); ?></div>
              </td>
              <td>
                <span class="badge-status badge-<?php echo strtolower($b['status']); ?>">
                  <?php echo htmlspecialchars($b['status']); ?>
                </span>
                <?php if (!empty($b['admin_notes'])): ?>
                  <div class="mt-1" style="font-size: 0.72rem; color: #9CA3AF;">Note: <?php echo htmlspecialchars($b['admin_notes']); ?></div>
                <?php endif; ?>
              </td>
              <td style="min-width: 220px;">
                <form action="" method="POST" class="d-flex flex-column gap-2">
                  <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                  <input type="hidden" name="booking_id" value="<?php echo $b['id']; ?>">
                  
                  <div class="d-flex gap-2">
                    <select name="status" class="form-select-admin py-1" style="font-size: 0.78rem;">
                      <option value="Pending" <?php echo ($b['status'] === 'Pending') ? 'selected' : ''; ?>>Pending</option>
                      <option value="Confirmed" <?php echo ($b['status'] === 'Confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                      <option value="Completed" <?php echo ($b['status'] === 'Completed') ? 'selected' : ''; ?>>Completed</option>
                      <option value="Cancelled" <?php echo ($b['status'] === 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                    <button type="submit" name="update_booking_status" class="btn-gold py-1 px-2" style="font-size: 0.75rem;">
                      Save
                    </button>
                  </div>
                  <input type="text" name="admin_notes" class="form-control-admin py-1" style="font-size: 0.75rem;" placeholder="Internal admin note..." value="<?php echo htmlspecialchars($b['admin_notes'] ?? ''); ?>">
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center py-5 text-muted">No test drive requests in record.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/admin-footer.php'; ?>
