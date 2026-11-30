<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Privacy Policy & Terms';
$page_desc = 'Privacy policy, client confidentiality commitments, and vehicle acquisition terms for AUTORA showroom in Dhaka, Bangladesh.';

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container-autora">
    <nav class="breadcrumb-nav" aria-label="breadcrumb">
      <a href="<?php echo BASE_URL; ?>/index.php">Home</a>
      <span>/</span>
      <span class="text-gold">Privacy Policy</span>
    </nav>
    <h1 class="page-hero-title">PRIVACY &amp; <span class="text-gradient-gold">CONFIDENTIALITY</span></h1>
    <p class="page-hero-subtitle">
      Our commitment to safeguarding the financial, personal, and vehicular privacy of our clientele across Bangladesh.
    </p>
  </div>
</section>

<section class="section-padding">
  <div class="container-autora">
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <div class="autora-form-card" style="line-height: 1.85; font-size: 0.95rem; color: var(--text-secondary);">
          <h2 class="font-heading text-white mb-3" style="font-size: 1.35rem;">1. Institutional Privacy Statement</h2>
          <p>
            AUTORA Dealership respects and protects the confidentiality of all visitors, consignors, and vehicle purchasers. Personal identifying data provided during test-drive requests, consignment submissions, or telephone consultations is strictly held under institutional discretion.
          </p>

          <h2 class="font-heading text-white mb-3 mt-4" style="font-size: 1.35rem;">2. Information Collection &amp; Use</h2>
          <p>
            When utilizing our website services (including test-drive booking, vehicle inquiry, or sell-your-car consignment), we collect necessary contact parameters such as your name, mobile phone number, and vehicle specifications to facilitate official showroom advisory. We never monetize or sell client data to third-party telemarketers.
          </p>

          <h2 class="font-heading text-white mb-3 mt-4" style="font-size: 1.35rem;">3. Verifiable Auction Transparency</h2>
          <p>
            Every vehicle represented under our catalogue comes with full disclosure of chassis numbers, Japanese export certificates, and genuine USS/TAA auction inspection grades. We guarantee zero meter-tampering and provide raw auction sheets upon request.
          </p>

          <h2 class="font-heading text-white mb-3 mt-4" style="font-size: 1.35rem;">4. Bangladesh Jurisdiction</h2>
          <p>
            All vehicular commercial terms, sales contracts, and bank financing arrangements are administered under the laws of Bangladesh and the Bangladesh Road Transport Authority (BRTA) regulatory framework.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
