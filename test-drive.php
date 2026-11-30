<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Book a Private Test Drive';
$page_desc = 'Schedule an exclusive, private test-drive experience at our Gulshan-2 or Tejgaon showroom in Dhaka, Bangladesh.';

$allVehicles = getVehicles(['status' => 'Available'], 50);
$preselectedId = (int)($_GET['vehicle_id'] ?? 0);

$bookingRef = '';
$isSubmitted = false;
$errorMessage = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['submit_booking'])) {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errorMessage = 'Security validation failed. Please refresh and try again.';
    } else {
        $customerName = sanitize($_POST['customer_name'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $vehicleId = (int)($_POST['vehicle_id'] ?? 0);
        $prefDate = sanitize($_POST['preferred_date'] ?? '');
        $prefTime = sanitize($_POST['preferred_time'] ?? '');
        $notes = sanitize($_POST['notes'] ?? '');

        // Bangladeshi Phone Number Validation
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        $isValidBdPhone = preg_match('/^(?:8801|01)[3-9]\d{8}$/', $cleanPhone);

        if (empty($customerName) || empty($phone) || empty($prefDate) || empty($prefTime) || !$vehicleId) {
            $errorMessage = 'Please complete all required fields (Name, Phone, Vehicle, Date, and Time).';
        } elseif (!$isValidBdPhone) {
            $errorMessage = 'Please enter a valid Bangladeshi mobile number (e.g., 01765-XXXXXX or +8801765XXXXXX).';
        } else {
            try {
                $db = getDb();
                $bookingRef = generateReference('TD');
                $stmt = $db->prepare("INSERT INTO test_drive_requests 
                    (reference_no, customer_name, phone, email, vehicle_id, preferred_date, preferred_time, notes, status)
                    VALUES (:ref, :name, :phone, :email, :vid, :pdate, :ptime, :notes, 'Pending')");
                $stmt->execute([
                    'ref' => $bookingRef,
                    'name' => $customerName,
                    'phone' => $phone,
                    'email' => $email,
                    'vid' => $vehicleId,
                    'pdate' => $prefDate,
                    'ptime' => $prefTime,
                    'notes' => $notes
                ]);
                $isSubmitted = true;
            } catch (Exception $e) {
                $errorMessage = 'Database submission error. Please call our hotline directly at ' . SHOWROOM_HOTLINE;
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
      <span class="text-gold">Test Drive</span>
    </nav>
    <span class="eyebrow">VIP Road Consultation</span>
    <h1 class="page-hero-title">BOOK A PRIVATE <span class="text-gradient-gold">TEST DRIVE</span></h1>
    <p class="page-hero-subtitle">
      Experience the refined acoustics, effortless acceleration, and majestic poise of your chosen automobile with our senior chauffeur specialist in Dhaka.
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
            <h2 class="font-heading mb-2">REQUEST SUBMITTED SUCCESSFULLY</h2>
            <p class="text-gold font-heading fw-bold mb-3" style="font-size: 1.15rem; letter-spacing: 0.1em;">
              BOOKING REFERENCE: <?php echo htmlspecialchars($bookingRef); ?>
            </p>
            <div class="p-3 mb-4 rounded-2 bg-dark border border-secondary border-opacity-25" style="max-width: 500px; margin: 0 auto; font-size: 0.88rem; color: var(--text-secondary);">
              <div class="text-warning mb-1 fw-bold"><i data-lucide="clock" style="width: 14px; height: 14px; vertical-align: middle;"></i> STATUS: PENDING CONCIERGE CONFIRMATION</div>
              As per AUTORA policy, test-drive reservations remain <strong>Pending</strong> until an authorized concierge confirms vehicle readiness, trade registration plate availability, and schedules your private viewing bay.
            </div>
            <p class="text-secondary mb-4" style="max-width: 540px; margin: 0 auto;">
              Our senior automotive advisor will contact you within 2 business hours via your provided telephone number (+880).
            </p>
            <div class="d-flex align-items-center justify-content-center gap-3">
              <a href="<?php echo BASE_URL; ?>/inventory.php" class="btn-ghost">Browse Other Cars</a>
              <a href="<?php echo SHOWROOM_WHATSAPP_LINK; ?>" target="_blank" rel="noopener" class="btn-gold">
                <i data-lucide="message-circle"></i>
                <span>Notify via WhatsApp</span>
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

            <form action="" method="POST">
              <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

              <div class="row g-4">
                <!-- Vehicle Selector -->
                <div class="col-12">
                  <label class="form-label">Select Desired Vehicle *</label>
                  <select name="vehicle_id" class="form-select custom-select" required>
                    <option value="">-- Choose a Vehicle from Stock --</option>
                    <?php foreach ($allVehicles as $v): ?>
                      <option value="<?php echo $v['id']; ?>" <?php echo ($v['id'] == $preselectedId) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($v['title']); ?> (<?php echo formatBDT($v['price_bdt']); ?> &bull; <?php echo $v['vehicle_condition']; ?>)
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <!-- Customer Name -->
                <div class="col-md-6">
                  <label class="form-label">Customer Full Name *</label>
                  <input type="text" name="customer_name" class="form-control" required placeholder="e.g. Barrister Rafiqul Islam">
                </div>

                <!-- Phone -->
                <div class="col-md-6">
                  <label class="form-label">Bangladeshi Mobile Number *</label>
                  <input type="tel" name="phone" class="form-control" required placeholder="01765-XXXXXX or +8801765XXXXXX">
                </div>

                <!-- Email -->
                <div class="col-12">
                  <label class="form-label">Email Address (Optional)</label>
                  <input type="email" name="email" class="form-control" placeholder="client@domain.com">
                </div>

                <!-- Preferred Date -->
                <div class="col-md-6">
                  <label class="form-label">Preferred Date *</label>
                  <input type="date" name="preferred_date" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                </div>

                <!-- Preferred Time Slot -->
                <div class="col-md-6">
                  <label class="form-label">Preferred Time Slot *</label>
                  <select name="preferred_time" class="form-select custom-select" required>
                    <option value="">-- Select Time Slot --</option>
                    <option value="Morning (11:00 AM - 1:00 PM)">Morning (11:00 AM – 1:00 PM)</option>
                    <option value="Afternoon (2:00 PM - 4:00 PM)">Afternoon (2:00 PM – 4:00 PM)</option>
                    <option value="Evening (5:00 PM - 7:00 PM)">Evening (5:00 PM – 7:00 PM)</option>
                    <option value="Night (7:00 PM - 8:30 PM)">Night (7:00 PM – 8:30 PM)</option>
                  </select>
                </div>

                <!-- Notes -->
                <div class="col-12">
                  <label class="form-label">Special Requests or Instructions (Optional)</label>
                  <textarea name="notes" class="form-control" rows="3" placeholder="Specify showroom location preference (Gulshan or Tejgaon), trade-in interest, etc."></textarea>
                </div>

                <div class="col-12 mt-4">
                  <button type="submit" name="submit_booking" class="btn-gold w-100 py-3" style="font-size: 0.95rem;">
                    <i data-lucide="calendar-check"></i>
                    <span>Submit Private Test-Drive Request</span>
                  </button>
                  <p class="text-center text-muted mt-2" style="font-size: 0.75rem;">
                    * All test-drives require valid driving license presentation upon arrival at the showroom.
                  </p>
                </div>
              </div>
            </form>
          </div>

        <?php endif; ?>

      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
