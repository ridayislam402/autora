<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Contact Showroom & Concierge';
$page_desc = 'Connect with AUTORA luxury car showroom in Dhaka, Bangladesh. Visit our Gulshan-2 or Tejgaon galleries or speak directly with our private client advisors.';

$isSent = false;
$errorMessage = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['submit_contact'])) {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errorMessage = 'Security token invalid. Please try again.';
    } else {
        $name = sanitize($_POST['name'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $subject = sanitize($_POST['subject'] ?? 'General Showroom Inquiry');
        $msg = sanitize($_POST['message'] ?? '');

        if (empty($name) || empty($phone) || empty($msg)) {
            $errorMessage = 'Please provide your name, phone number, and message.';
        } else {
            try {
                $db = getDb();
                $ref = generateReference('MSG');
                $stmt = $db->prepare("INSERT INTO inquiries (reference_no, name, phone, email, subject, message, status)
                                      VALUES (:ref, :name, :phone, :email, :subj, :msg, 'New')");
                $stmt->execute([
                    'ref' => $ref,
                    'name' => $name,
                    'phone' => $phone,
                    'email' => $email,
                    'subj' => $subject,
                    'msg' => $msg
                ]);
                $isSent = true;
            } catch (Exception $e) {
                $errorMessage = 'Failed to record message. Please call our hotline directly.';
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
      <span class="text-gold">Contact</span>
    </nav>
    <span class="eyebrow">Connect With Us</span>
    <h1 class="page-hero-title">SHOWROOM <span class="text-gradient-gold">CONCIERGE</span></h1>
    <p class="page-hero-subtitle">
      Our private client advisors are available 7 days a week across our Gulshan-2 gallery and Tejgaon delivery hub in Dhaka.
    </p>
  </div>
</section>

<section class="section-padding">
  <div class="container-autora">
    <div class="row g-5">
      
      <!-- Showroom Contact Info -->
      <div class="col-lg-5">
        <div class="d-flex flex-column gap-4">
          
          <div class="autora-form-card">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="why-icon-box m-0"><i data-lucide="map-pin"></i></div>
              <div>
                <span class="badge-gold">FLAGSHIP GALLERY</span>
                <h3 class="font-heading m-0" style="font-size: 1.15rem;">Gulshan-2 Showroom</h3>
              </div>
            </div>
            <p class="text-secondary mb-2" style="font-size: 0.88rem;">
              <?php echo SHOWROOM_ADDRESS_GULSHAN; ?>
            </p>
            <p class="text-muted mb-0" style="font-size: 0.8rem;">
              <strong>Hours:</strong> <?php echo SHOWROOM_HOURS; ?>
            </p>
          </div>

          <div class="autora-form-card">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="why-icon-box m-0"><i data-lucide="building-2"></i></div>
              <div>
                <span class="badge-gold">LOGISTICS &amp; DETAILING</span>
                <h3 class="font-heading m-0" style="font-size: 1.15rem;">Tejgaon Hub</h3>
              </div>
            </div>
            <p class="text-secondary mb-2" style="font-size: 0.88rem;">
              <?php echo SHOWROOM_ADDRESS_TEJGAON; ?>
            </p>
            <p class="text-muted mb-0" style="font-size: 0.8rem;">
              <strong>Hours:</strong> <?php echo SHOWROOM_HOURS; ?>
            </p>
          </div>

          <div class="autora-form-card">
            <h4 class="font-heading mb-3 text-gold" style="font-size: 0.95rem; text-transform: uppercase;">Direct Channels</h4>
            <div class="d-flex flex-column gap-3">
              <a href="tel:<?php echo SHOWROOM_HOTLINE_TEL; ?>" class="d-flex align-items-center gap-3 text-white">
                <i data-lucide="phone-call" class="text-gold"></i>
                <div>
                  <span class="d-block text-muted" style="font-size: 0.72rem; text-transform: uppercase;">Direct Line</span>
                  <strong><?php echo SHOWROOM_HOTLINE; ?></strong>
                </div>
              </a>

              <a href="<?php echo SHOWROOM_WHATSAPP_LINK; ?>" target="_blank" rel="noopener" class="d-flex align-items-center gap-3" style="color: #25D366;">
                <i data-lucide="message-circle"></i>
                <div>
                  <span class="d-block text-muted" style="font-size: 0.72rem; text-transform: uppercase;">WhatsApp Concierge</span>
                  <strong><?php echo SHOWROOM_WHATSAPP; ?> (Instant Response)</strong>
                </div>
              </a>

              <a href="mailto:<?php echo SHOWROOM_EMAIL; ?>" class="d-flex align-items-center gap-3 text-white">
                <i data-lucide="mail" class="text-gold"></i>
                <div>
                  <span class="d-block text-muted" style="font-size: 0.72rem; text-transform: uppercase;">Electronic Mail</span>
                  <strong><?php echo SHOWROOM_EMAIL; ?></strong>
                </div>
              </a>
            </div>
          </div>

        </div>
      </div>

      <!-- Contact Message Form -->
      <div class="col-lg-7">
        <div class="autora-form-card">
          <span class="eyebrow">Direct Inquiry</span>
          <h2 class="font-heading mb-4" style="font-size: 1.6rem; text-transform: uppercase;">Send A Message To Concierge</h2>

          <?php if ($isSent): ?>
            <div class="alert-autora-success text-center py-4 mb-4">
              <i data-lucide="check-circle" class="d-block mx-auto mb-2" style="width: 36px; height: 36px;"></i>
              <h4 class="font-heading mb-1 text-white">MESSAGE SENT SUCCESSFULLY</h4>
              <p class="mb-0" style="font-size: 0.88rem;">Our showroom manager will contact you promptly at your provided telephone number.</p>
            </div>
          <?php endif; ?>

          <?php if (!empty($errorMessage)): ?>
            <div class="alert alert-danger mb-4" style="font-size: 0.88rem;">
              <?php echo htmlspecialchars($errorMessage); ?>
            </div>
          <?php endif; ?>

          <form action="" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

            <div class="row g-4">
              <div class="col-md-6">
                <label class="form-label">Your Name *</label>
                <input type="text" name="name" class="form-control" required placeholder="e.g. Mahfuz Rahman">
              </div>

              <div class="col-md-6">
                <label class="form-label">Mobile Number (+880) *</label>
                <input type="tel" name="phone" class="form-control" required placeholder="01765-XXXXXX">
              </div>

              <div class="col-md-6">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="client@domain.com">
              </div>

              <div class="col-md-6">
                <label class="form-label">Subject / Purpose</label>
                <select name="subject" class="form-select custom-select">
                  <option value="Vehicle Purchase Inquiry">Vehicle Purchase Inquiry</option>
                  <option value="Japanese Auction Bidding">Japanese Auction Bidding</option>
                  <option value="Private Test Drive">Private Test Drive</option>
                  <option value="BRTA Registration Consultation">BRTA Registration Consultation</option>
                  <option value="Consignment & Trade-In">Consignment &amp; Trade-In</option>
                </select>
              </div>

              <div class="col-12">
                <label class="form-label">Message / Details *</label>
                <textarea name="message" class="form-control" rows="5" required placeholder="Please describe how we can assist you..."></textarea>
              </div>

              <div class="col-12">
                <button type="submit" name="submit_contact" class="btn-gold py-3 px-5">
                  <i data-lucide="send"></i>
                  <span>Transmit Inquiry</span>
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
