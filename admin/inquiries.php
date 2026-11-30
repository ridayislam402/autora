<?php
$admin_title = 'Customer Leads & Inquiries';
require_once __DIR__ . '/admin-header.php';

$db = getDb();
$msg = '';

if (isset($_GET['action']) && $_GET['action'] === 'status' && !empty($_GET['id']) && !empty($_GET['val'])) {
    if (verify_csrf($_GET['token'] ?? '')) {
        $iid = (int)$_GET['id'];
        $val = sanitize($_GET['val']);
        $db->prepare("UPDATE inquiries SET status = :val WHERE id = :id")->execute(['val' => $val, 'id' => $iid]);
        $msg = 'Inquiry status updated.';
    }
}

$inquiries = $db->query("SELECT i.*, v.title AS vehicle_title 
                         FROM inquiries i 
                         LEFT JOIN vehicles v ON i.vehicle_id = v.id 
                         ORDER BY i.id DESC")->fetchAll();
?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h3 style="font-family: 'Space Grotesk'; font-size: 1.4rem; font-weight: 800; margin: 0; text-transform: uppercase;">
      Customer Leads (<?php echo count($inquiries); ?>)
    </h3>
    <span style="font-size: 0.8rem; color: var(--admin-muted);">Direct vehicle inquiries and general showroom correspondence.</span>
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
          <th>Customer Info</th>
          <th>Subject / Vehicle</th>
          <th>Message Content</th>
          <th>Date</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($inquiries)): ?>
          <?php foreach ($inquiries as $inq): ?>
            <tr>
              <td style="font-family: monospace; font-size: 0.82rem; color: var(--admin-gold);">
                <?php echo htmlspecialchars($inq['reference_no']); ?>
              </td>
              <td>
                <div class="fw-bold"><?php echo htmlspecialchars($inq['name']); ?></div>
                <a href="tel:<?php echo htmlspecialchars($inq['phone']); ?>" class="text-gold" style="font-size: 0.8rem;">
                  <?php echo htmlspecialchars($inq['phone']); ?>
                </a>
                <?php if ($inq['email']): ?>
                  <div style="font-size: 0.75rem; color: var(--admin-muted);"><?php echo htmlspecialchars($inq['email']); ?></div>
                <?php endif; ?>
              </td>
              <td>
                <div class="fw-bold"><?php echo htmlspecialchars($inq['subject']); ?></div>
                <?php if ($inq['vehicle_title']): ?>
                  <div style="font-size: 0.75rem; color: var(--admin-gold);">Car: <?php echo htmlspecialchars($inq['vehicle_title']); ?></div>
                <?php endif; ?>
              </td>
              <td style="max-width: 320px;">
                <div style="font-size: 0.85rem; color: #D1D5DB; line-height: 1.5;">
                  <?php echo nl2br(htmlspecialchars($inq['message'])); ?>
                </div>
              </td>
              <td style="font-size: 0.78rem; color: var(--admin-muted);">
                <?php echo date('d M Y, h:i A', strtotime($inq['created_at'])); ?>
              </td>
              <td>
                <span class="badge-status badge-<?php echo ($inq['status'] === 'New') ? 'pending' : (($inq['status'] === 'Responded') ? 'confirmed' : 'completed'); ?>">
                  <?php echo htmlspecialchars($inq['status']); ?>
                </span>
              </td>
              <td>
                <div class="dropdown">
                  <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" style="font-size: 0.75rem; color: #fff;">
                    Update
                  </button>
                  <ul class="dropdown-menu dropdown-menu-dark" style="font-size: 0.8rem;">
                    <li><a class="dropdown-item" href="?action=status&id=<?php echo $inq['id']; ?>&val=New&token=<?php echo csrf_token(); ?>">New</a></li>
                    <li><a class="dropdown-item" href="?action=status&id=<?php echo $inq['id']; ?>&val=Read&token=<?php echo csrf_token(); ?>">Read</a></li>
                    <li><a class="dropdown-item" href="?action=status&id=<?php echo $inq['id']; ?>&val=Responded&token=<?php echo csrf_token(); ?>">Responded</a></li>
                  </ul>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="7" class="text-center py-5 text-muted">No customer inquiries logged yet.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/admin-footer.php'; ?>
