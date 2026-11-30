<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Bespoke Automotive Services';
$page_desc = 'Comprehensive luxury vehicle services in Dhaka, Bangladesh: direct Japanese auction bidding, BRTA fast-track registration, bank loan financing, and ceramic detailing.';

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container-autora">
    <nav class="breadcrumb-nav" aria-label="breadcrumb">
      <a href="<?php echo BASE_URL; ?>/index.php">Home</a>
      <span>/</span>
      <span class="text-gold">Services</span>
    </nav>
    <span class="eyebrow">End-to-End Automotive Mastery</span>
    <h1 class="page-hero-title">BESPOKE <span class="text-gradient-gold">SERVICES</span></h1>
    <p class="page-hero-subtitle">
      From live Tokyo auction bidding to swift Dhaka Metro BRTA registration and preferred automotive financing, we orchestrate every facet of ownership.
    </p>
  </div>
</section>

<section class="section-padding">
  <div class="container-autora">
    <div class="row g-4">
      
      <!-- Service 1 -->
      <div class="col-lg-4 col-md-6">
        <div class="why-card h-100">
          <div class="why-icon-box"><i data-lucide="plane-takeoff"></i></div>
          <h3 class="why-title">Live Tokyo Auction Bidding</h3>
          <p class="why-desc">
            Gain direct participation in Japan's most prestigious USS, TAA, and CAA auction sales. Handpick your exact exterior color, interior leather, Modellista body kits, and low-mileage auction grade 5.0 vehicles.
          </p>
          <a href="<?php echo BASE_URL; ?>/contact.php" class="text-gold fw-bold" style="font-size: 0.82rem;">Inquire Importation &rarr;</a>
        </div>
      </div>

      <!-- Service 2 -->
      <div class="col-lg-4 col-md-6">
        <div class="why-card h-100">
          <div class="why-icon-box"><i data-lucide="landmark"></i></div>
          <h3 class="why-title">BRTA Fast Registration Concierge</h3>
          <p class="why-desc">
            Eliminate governmental bureaucracy. Our institutional liaison desk manages Dhaka Metro vehicle registration, high-security digital number plate installation, biometric smart cards, and fitness tax tokens.
          </p>
          <a href="<?php echo BASE_URL; ?>/contact.php" class="text-gold fw-bold" style="font-size: 0.82rem;">Learn More &rarr;</a>
        </div>
      </div>

      <!-- Service 3 -->
      <div class="col-lg-4 col-md-6">
        <div class="why-card h-100">
          <div class="why-icon-box"><i data-lucide="badge-dollar-sign"></i></div>
          <h3 class="why-title">Bank Loan Financing Support</h3>
          <p class="why-desc">
            Direct institutional partnerships with leading commercial banks across Bangladesh (City Bank, BRAC Bank, Eastern Bank, Standard Chartered). Enjoy priority file approvals and loan financing of up to 70%.
          </p>
          <a href="<?php echo BASE_URL; ?>/contact.php" class="text-gold fw-bold" style="font-size: 0.82rem;">Finance Options &rarr;</a>
        </div>
      </div>

      <!-- Service 4 -->
      <div class="col-lg-4 col-md-6">
        <div class="why-card h-100">
          <div class="why-icon-box"><i data-lucide="file-check"></i></div>
          <h3 class="why-title">Auction Sheet Verification</h3>
          <p class="why-desc">
            Verify any Japanese vehicle’s chassis number against official Japanese auction database servers. We translate USS Japanese inspector notes and guarantee authentic odometer reading verification.
          </p>
          <a href="<?php echo BASE_URL; ?>/contact.php" class="text-gold fw-bold" style="font-size: 0.82rem;">Verify Sheet &rarr;</a>
        </div>
      </div>

      <!-- Service 5 -->
      <div class="col-lg-4 col-md-6">
        <div class="why-card h-100">
          <div class="why-icon-box"><i data-lucide="sparkles"></i></div>
          <h3 class="why-title">9H Ceramic Detailing Bay</h3>
          <p class="why-desc">
            Dhaka’s tropical humidity and road dust demand maximum paint protection. Our atelier technicians apply multi-stage machine paint correction, Gyeon quartz 9H ceramic coatings, and interior leather sealants.
          </p>
          <a href="<?php echo BASE_URL; ?>/contact.php" class="text-gold fw-bold" style="font-size: 0.82rem;">Book Detailing &rarr;</a>
        </div>
      </div>

      <!-- Service 6 -->
      <div class="col-lg-4 col-md-6">
        <div class="why-card h-100">
          <div class="why-icon-box"><i data-lucide="repeat"></i></div>
          <h3 class="why-title">Vehicle Consignment &amp; Trade-In</h3>
          <p class="why-desc">
            Ready to upgrade your collection? Showcase your vehicle within our climate-controlled Gulshan showroom, benefiting from our elite client network and professional photography marketing.
          </p>
          <a href="<?php echo BASE_URL; ?>/sell-your-car.php" class="text-gold fw-bold" style="font-size: 0.82rem;">Submit Vehicle &rarr;</a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Callout -->
<section class="section-padding bg-secondary-autora" style="background-color: var(--bg-secondary);">
  <div class="container-autora text-center">
    <span class="eyebrow">Personalized Attention</span>
    <h2 class="section-title">HAVE A CUSTOM AUTOMOTIVE <span class="text-gradient-gold">REQUEST?</span></h2>
    <p class="section-desc mb-4">
      Whether you are searching for a limited-production European supercar or a custom executive chauffeur lounge, our procurement specialists are at your command.
    </p>
    <a href="<?php echo BASE_URL; ?>/contact.php" class="btn-gold">
      <i data-lucide="mail"></i>
      <span>Consult with Our Concierge</span>
    </a>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
