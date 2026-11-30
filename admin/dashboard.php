<?php
$admin_title = 'Dashboard Overview';
require_once __DIR__ . '/admin-header.php';

$db = getDb();

// Statistics Queries
$totalVehicles = $db->query("SELECT COUNT(*) FROM vehicles")->fetchColumn();
$availableVehicles = $db->query("SELECT COUNT(*) FROM vehicles WHERE status = 'Available'")->fetchColumn();
$featuredVehicles = $db->query("SELECT COUNT(*) FROM vehicles WHERE is_featured = 1")->fetchColumn();
$totalBrands = $db->query("SELECT COUNT(*) FROM brands")->fetchColumn();
$totalTestDrives = $db->query("SELECT COUNT(*) FROM test_drive_requests")->fetchColumn();
$pendingTestDrives = $db->query("SELECT COUNT(*) FROM test_drive_requests WHERE status = 'Pending'")->fetchColumn();
$totalSellRequests = $db->query("SELECT COUNT(*) FROM sell_car_requests")->fetchColumn();
$totalInquiries = $db->query("SELECT COUNT(*) FROM inquiries")->fetchColumn();

// Brand Distribution for Chart
$brandStats = $db->query("SELECT b.name, COUNT(v.id) AS v_count 
                          FROM brands b 
                          JOIN vehicles v ON b.id = v.brand_id 
                          GROUP BY b.id 
                          ORDER BY v_count DESC LIMIT 6")->fetchAll();
$chartBrandLabels = array_column($brandStats, 'name');
$chartBrandData = array_column($brandStats, 'v_count');

// Recent Test Drive Requests
$recentTestDrives = $db->query("SELECT t.*, v.title AS vehicle_title 
                                FROM test_drive_requests t 
                                LEFT JOIN vehicles v ON t.vehicle_id = v.id 
                                ORDER BY t.id DESC LIMIT 5")->fetchAll();

// Recent Inquiries
$recentInquiries = $db->query("SELECT * FROM inquiries ORDER BY id DESC LIMIT 5")->fetchAll();
?>

<!-- Statistics Metric Cards -->
<div class="row g-4 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-icon"><i data-lucide="car"></i></div>
      <div>
        <div style="font-size: 0.72rem; color: var(--admin-muted); text-transform: uppercase; letter-spacing: 0.1em;">Total Inventory</div>
        <div style="font-family: 'Space Grotesk'; font-size: 1.85rem; font-weight: 800; color: #FFFFFF;"><?php echo $totalVehicles; ?></div>
        <div style="font-size: 0.75rem; color: #25D366;"><?php echo $availableVehicles; ?> Active in Dhaka</div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-icon"><i data-lucide="calendar"></i></div>
      <div>
        <div style="font-size: 0.72rem; color: var(--admin-muted); text-transform: uppercase; letter-spacing: 0.1em;">Test Drive Requests</div>
        <div style="font-family: 'Space Grotesk'; font-size: 1.85rem; font-weight: 800; color: #FFFFFF;"><?php echo $totalTestDrives; ?></div>
        <div style="font-size: 0.75rem; color: #F59E0B;"><?php echo $pendingTestDrives; ?> Awaiting Review</div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-icon"><i data-lucide="banknote"></i></div>
      <div>
        <div style="font-size: 0.72rem; color: var(--admin-muted); text-transform: uppercase; letter-spacing: 0.1em;">Sell / Consignments</div>
        <div style="font-family: 'Space Grotesk'; font-size: 1.85rem; font-weight: 800; color: #FFFFFF;"><?php echo $totalSellRequests; ?></div>
        <div style="font-size: 0.75rem; color: var(--admin-gold);">Direct Submissions</div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-icon"><i data-lucide="message-square"></i></div>
      <div>
        <div style="font-size: 0.72rem; color: var(--admin-muted); text-transform: uppercase; letter-spacing: 0.1em;">Customer Leads</div>
        <div style="font-family: 'Space Grotesk'; font-size: 1.85rem; font-weight: 800; color: #FFFFFF;"><?php echo $totalInquiries; ?></div>
        <div style="font-size: 0.75rem; color: #A5AAB4;">Direct Inquiries</div>
      </div>
    </div>
  </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
  <div class="col-lg-7">
    <div class="admin-card">
      <div class="d-flex align-items-center justify-content-between mb-4">
        <h4 style="font-family: 'Space Grotesk'; font-size: 1.05rem; font-weight: 700; text-transform: uppercase; margin: 0;">
          Inventory Composition by Brand
        </h4>
        <span style="font-size: 0.75rem; color: var(--admin-gold);">Top Marquees</span>
      </div>
      <div style="height: 260px;">
        <canvas id="brandChart"></canvas>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="admin-card h-100">
      <div class="d-flex align-items-center justify-content-between mb-4">
        <h4 style="font-family: 'Space Grotesk'; font-size: 1.05rem; font-weight: 700; text-transform: uppercase; margin: 0;">
          Quick Showroom Actions
        </h4>
      </div>
      <div class="d-flex flex-column gap-3">
        <a href="<?php echo BASE_URL; ?>/admin/vehicle-add.php" class="btn-gold justify-content-between py-3">
          <span><i data-lucide="plus-circle" style="vertical-align: middle;"></i> Add New Vehicle to Stock</span>
          <span>&rarr;</span>
        </a>
        <a href="<?php echo BASE_URL; ?>/admin/bookings.php" class="btn-outline-custom justify-content-between py-3">
          <span><i data-lucide="calendar" style="vertical-align: middle;"></i> Review Test Drive Bookings (<?php echo $pendingTestDrives; ?>)</span>
          <span>&rarr;</span>
        </a>
        <a href="<?php echo BASE_URL; ?>/admin/sell-requests.php" class="btn-outline-custom justify-content-between py-3">
          <span><i data-lucide="banknote" style="vertical-align: middle;"></i> Appraise Vehicle Consignments</span>
          <span>&rarr;</span>
        </a>
        <a href="<?php echo BASE_URL; ?>/admin/settings.php" class="btn-outline-custom justify-content-between py-3">
          <span><i data-lucide="settings" style="vertical-align: middle;"></i> Configure Showroom Hotlines &amp; Addresses</span>
          <span>&rarr;</span>
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Recent Test Drive Requests Table -->
<div class="admin-card">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h4 style="font-family: 'Space Grotesk'; font-size: 1.05rem; font-weight: 700; text-transform: uppercase; margin: 0;">
      Recent Test Drive Requests
    </h4>
    <a href="<?php echo BASE_URL; ?>/admin/bookings.php" class="text-gold" style="font-size: 0.82rem; text-decoration: none;">View All &rarr;</a>
  </div>

  <div class="table-responsive">
    <table class="table-dark-custom">
      <thead>
        <tr>
          <th>Ref #</th>
          <th>Customer</th>
          <th>Vehicle</th>
          <th>Preferred Slot</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($recentTestDrives)): ?>
          <?php foreach ($recentTestDrives as $req): ?>
            <tr>
              <td style="font-family: monospace; font-size: 0.8rem; color: var(--admin-gold);"><?php echo htmlspecialchars($req['reference_no']); ?></td>
              <td>
                <div class="fw-bold"><?php echo htmlspecialchars($req['customer_name']); ?></div>
                <div style="font-size: 0.75rem; color: var(--admin-muted);"><?php echo htmlspecialchars($req['phone']); ?></div>
              </td>
              <td><?php echo htmlspecialchars($req['vehicle_title'] ?? 'General Test Drive'); ?></td>
              <td>
                <div><?php echo date('d M Y', strtotime($req['preferred_date'])); ?></div>
                <div style="font-size: 0.72rem; color: var(--admin-muted);"><?php echo htmlspecialchars($req['preferred_time']); ?></div>
              </td>
              <td>
                <span class="badge-status badge-<?php echo strtolower($req['status']); ?>">
                  <?php echo htmlspecialchars($req['status']); ?>
                </span>
              </td>
              <td>
                <a href="<?php echo BASE_URL; ?>/admin/bookings.php" class="btn-outline-custom" style="padding: 0.35rem 0.75rem; font-size: 0.75rem;">Manage</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center py-4 text-muted">No test drive requests recorded yet.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('brandChart');
    if (ctx) {
      new Chart(ctx, {
        type: 'bar',
        data: {
          labels: <?php echo json_encode($chartBrandLabels); ?>,
          datasets: [{
            label: 'Vehicles in Stock',
            data: <?php echo json_encode($chartBrandData); ?>,
            backgroundColor: 'rgba(214, 173, 96, 0.75)',
            borderColor: '#D6AD60',
            borderWidth: 1,
            borderRadius: 6
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false }
          },
          scales: {
            y: {
              beginAtZero: true,
              grid: { color: 'rgba(255, 255, 255, 0.05)' },
              ticks: { color: '#A5AAB4', stepSize: 1 }
            },
            x: {
              grid: { display: false },
              ticks: { color: '#A5AAB4' }
            }
          }
        }
      });
    }
  });
</script>

<?php require_once __DIR__ . '/admin-footer.php'; ?>
