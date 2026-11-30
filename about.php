<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'About AUTORA | The Atelier';
$page_desc = 'Discover the ethos, heritage, and distinction of AUTORA, Bangladesh\'s premier luxury automotive dealership and direct importer in Dhaka.';

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container-autora">
    <nav class="breadcrumb-nav" aria-label="breadcrumb">
      <a href="<?php echo BASE_URL; ?>/index.php">Home</a>
      <span>/</span>
      <span class="text-gold">About Us</span>
    </nav>
    <span class="eyebrow">The Atelier &amp; Heritage</span>
    <h1 class="page-hero-title">REDEFINING AUTOMOTIVE <span class="text-gradient-gold">LUXURY IN BANGLADESH</span></h1>
    <p class="page-hero-subtitle">
      Founded on the principles of engineering reverence, unvarnished auction transparency, and bespoke client advisory in Dhaka.
    </p>
  </div>
</section>

<!-- Our Story Section -->
<section class="section-padding">
  <div class="container-autora">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <span class="eyebrow">The AUTORA Philosophy</span>
        <h2 class="section-title mb-3">DRIVE BEYOND <span class="text-gradient-gold">ORDINARY</span></h2>
        <p class="text-secondary mb-3" style="line-height: 1.8;">
          At AUTORA, we believe acquiring an exceptional automobile is not merely a commercial transaction; it is an accession into a legacy of craftsmanship, performance, and pride.
        </p>
        <p class="text-secondary mb-4" style="line-height: 1.8;">
          Headquartered across dual premier galleries in Gulshan-2 and the Tejgaon Industrial Area, AUTORA bridges the gap between discerning Bangladeshi collectors and Tokyo’s premier auction houses (USS, TAA, CAA) alongside European bespoke marquees.
        </p>

        <div class="row g-4 pt-2">
          <div class="col-sm-6">
            <div class="border-start border-2 border-warning ps-3">
              <h3 class="font-heading mb-1 text-gold" style="font-size: 1.8rem; font-weight: 800;">100%</h3>
              <p class="text-secondary mb-0" style="font-size: 0.85rem;">Authentic Verifiable Auction Sheets</p>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="border-start border-2 border-warning ps-3">
              <h3 class="font-heading mb-1 text-gold" style="font-size: 1.8rem; font-weight: 800;">150+</h3>
              <p class="text-secondary mb-0" style="font-size: 0.85rem;">Inspection Diagnostic Checkpoints</p>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="position-relative">
          <img src="<?php echo ASSETS_URL; ?>/images/interior-2.jpg" alt="AUTORA Luxury Atelier Interior" class="img-fluid rounded-3 border border-secondary border-opacity-25 shadow-lg">
          <div class="p-3 rounded-2 position-absolute bottom-0 start-0 m-4 border border-gold" style="background: rgba(9, 11, 15, 0.9); backdrop-filter: blur(12px); max-width: 280px;">
            <div class="d-flex align-items-center gap-2 text-gold mb-1 font-heading fw-bold" style="font-size: 0.8rem;">
              <i data-lucide="map-pin"></i> DHAKA FLAGSHIP
            </div>
            <p class="text-secondary mb-0" style="font-size: 0.75rem;">Gulshan-2 &amp; Tejgaon Industrial Area, Dhaka, Bangladesh.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Pillars of Distinction -->
<section class="section-padding bg-secondary-autora" style="background-color: var(--bg-secondary);">
  <div class="container-autora">
    <div class="section-header text-center">
      <span class="eyebrow">Our Guiding Pillars</span>
      <h2 class="section-title">THE FOUR CORNERSTONES OF <span class="text-gradient-gold">AUTORA</span></h2>
      <p class="section-desc">Every vehicle curated under our crest conforms to an uncompromising set of institutional tenets.</p>
    </div>

    <div class="row g-4">
      <div class="col-md-6 col-lg-3">
        <div class="why-card h-100">
          <div class="why-icon-box"><i data-lucide="fingerprint"></i></div>
          <h3 class="why-title">Absolute Provenance</h3>
          <p class="why-desc">We never touch salvage, flood-damaged, or meter-tampered vehicles. Every chassis number is traceable to Japanese or European registry archives.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="why-card h-100">
          <div class="why-icon-box"><i data-lucide="scale"></i></div>
          <h3 class="why-title">Price Integrity</h3>
          <p class="why-desc">Transparent BDT quotations reflecting actual CIF, National Board of Revenue (NBR) customs assessment duties, and BRTA registration fees.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="why-card h-100">
          <div class="why-icon-box"><i data-lucide="sparkles"></i></div>
          <h3 class="why-title">Atelier Care</h3>
          <p class="why-desc">Pre-delivery mechanical servicing, interior leather enrichment, and optional multi-stage 9H ceramic glass protection in our private detailing bay.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="why-card h-100">
          <div class="why-icon-box"><i data-lucide="lock"></i></div>
          <h3 class="why-title">Privacy &amp; Discretion</h3>
          <p class="why-desc">Providing confidential acquisitions, private VIP viewing appointments, and closed-door chauffeur deliveries for prominent collectors.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Showroom Gallery Locations -->
<section class="section-padding">
  <div class="container-autora">
    <div class="section-header text-center">
      <span class="eyebrow">Experience In Person</span>
      <h2 class="section-title">VISIT OUR <span class="text-gradient-gold">SHOWROOMS</span></h2>
      <p class="section-desc">Experience automotive majesty in climate-controlled, museum-grade gallery environments in Dhaka.</p>
    </div>

    <div class="row g-4">
      <div class="col-md-6">
        <div class="autora-form-card">
          <span class="badge-gold mb-3">GALLERY I &bull; GULSHAN</span>
          <h3 class="font-heading mb-2">Gulshan-2 Premier Showroom</h3>
          <p class="text-secondary mb-3">Road 11, Block D, Gulshan-2, Dhaka 1212, Bangladesh</p>
          <div class="text-secondary mb-3" style="font-size: 0.88rem;">
            <strong>Hours:</strong> <?php echo SHOWROOM_HOURS; ?><br>
            <strong>Concierge:</strong> <?php echo SHOWROOM_HOTLINE; ?>
          </div>
          <a href="<?php echo BASE_URL; ?>/contact.php" class="btn-ghost btn-gold-sm">Show on Map <i data-lucide="arrow-right"></i></a>
        </div>
      </div>

      <div class="col-md-6">
        <div class="autora-form-card">
          <span class="badge-gold mb-3">GALLERY II &bull; TEJGAON</span>
          <h3 class="font-heading mb-2">Tejgaon Logistics &amp; Delivery Hub</h3>
          <p class="text-secondary mb-3">248/A Tejgaon Industrial Area, Dhaka 1208, Bangladesh</p>
          <div class="text-secondary mb-3" style="font-size: 0.88rem;">
            <strong>Hours:</strong> <?php echo SHOWROOM_HOURS; ?><br>
            <strong>Concierge:</strong> <?php echo SHOWROOM_HOTLINE; ?>
          </div>
          <a href="<?php echo BASE_URL; ?>/contact.php" class="btn-ghost btn-gold-sm">Show on Map <i data-lucide="arrow-right"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
