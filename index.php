<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'The Art of Driving | Luxury Automotive Showroom';
$page_desc = 'Discover exceptional luxury and reconditioned vehicles in Dhaka, Bangladesh. Experience refined performance, timeless design, and uncompromising quality at AUTORA.';
require_once __DIR__ . '/includes/header.php';

// Fetch dynamic data for homepage
$featuredVehicles = getVehicles(['status' => 'Available', 'is_featured' => 1], 6);
$allBrands = getAllBrands();
$allCategories = getAllCategories();
$testimonials = getTestimonials(3);
$latestArticles = getBlogPosts(3);
?>

<!-- =========================================================================
     CINEMATIC HERO SECTION (PHASE 1)
     ========================================================================= -->
<section class="hero-section" id="hero">
  <!-- Multi-vehicle Background Slides with Cinematic Pan/Zoom -->
  <div class="hero-backgrounds">
    <div class="hero-slide active" data-slide="0">
      <img src="<?php echo ASSETS_URL; ?>/images/cars/porsche-gt3rs.jpg" alt="Porsche 911 GT3 RS in Dhaka Showroom" class="hero-slide-img">
    </div>
    <div class="hero-slide" data-slide="1">
      <img src="<?php echo ASSETS_URL; ?>/images/cars/rolls-royce-spectre.jpg" alt="Rolls-Royce Spectre Ultra-Luxury Electric Coupe" class="hero-slide-img">
    </div>
    <div class="hero-slide" data-slide="2">
      <img src="<?php echo ASSETS_URL; ?>/images/cars/land-cruiser-300.jpg" alt="Toyota Land Cruiser 300 ZX Luxury Flagship SUV" class="hero-slide-img">
    </div>
  </div>

  <div class="hero-overlay-dark"></div>
  <div class="hero-overlay-radial"></div>
  <div class="hero-overlay-vignette"></div>

  <div class="container-autora hero-content">
    <div class="hero-grid">
      
      <!-- Left Column: Headlines & CTAs -->
      <div class="hero-left">
        <div class="hero-badge">
          <span class="hero-badge-dot"></span>
          <span class="hero-badge-text">Dhaka Premier Automotive Atelier</span>
        </div>

        <h1 class="hero-title">
          THE ART OF <span class="text-gradient-gold">DRIVING.</span>
        </h1>

        <p class="hero-subtitle">
          Discover exceptional vehicles. Experience refined performance, timeless design, and uncompromising quality.
        </p>

        <div class="hero-actions">
          <a href="<?php echo BASE_URL; ?>/inventory.php" class="btn-gold">
            <i data-lucide="compass"></i>
            <span>Explore Collection</span>
          </a>
          <a href="<?php echo BASE_URL; ?>/about.php" class="btn-ghost">
            <i data-lucide="shield-check"></i>
            <span>Discover AUTORA</span>
          </a>
        </div>

        <div class="hero-trust-strip desktop-trust-strip">
          <div class="trust-item">
            <i data-lucide="file-check-2"></i>
            <span>100% Verifiable Auction Sheet</span>
          </div>
          <div class="trust-item">
            <i data-lucide="landmark"></i>
            <span>Fast BRTA Registration Support</span>
          </div>
          <div class="trust-item">
            <i data-lucide="award"></i>
            <span>Certified Multipoint Inspection</span>
          </div>
        </div>
      </div>

      <!-- Right Column: Floating Interactive Vehicle Card -->
      <div class="hero-right">
        <div class="floating-vehicle-card">
          <div class="card-header-bar">
            <div class="card-specimen-badge">
              <span class="pulse-dot"></span>
              <span>Featured Vehicle</span>
            </div>
            <span class="card-year-badge">2024 SPEC</span>
          </div>

          <div class="card-car-brand">PORSCHE ATELIER</div>
          <h2 class="card-car-model">911 GT3 RS (992)</h2>

          <div class="card-specs-grid">
            <div class="spec-item">
              <span class="spec-val" data-spec="hp">518 HP</span>
              <span class="spec-lbl">Power</span>
            </div>
            <div class="spec-item">
              <span class="spec-val" data-spec="accel">3.0s</span>
              <span class="spec-lbl">0-100 km/h</span>
            </div>
            <div class="spec-item">
              <span class="spec-val" data-spec="engine">4.0L Boxer-6</span>
              <span class="spec-lbl">Powertrain</span>
            </div>
          </div>

          <div class="card-price-row">
            <div class="card-price-block">
              <span class="price-sub">Starting Price</span>
              <span class="price-amount">৳ 4.85 Crore</span>
            </div>
            <a href="<?php echo SHOWROOM_WHATSAPP_LINK; ?>" target="_blank" rel="noopener" class="card-cta-btn">
              <span>Inquire</span>
              <i data-lucide="arrow-up-right"></i>
            </a>
          </div>
        </div>

        <div class="hero-slider-nav" aria-label="Hero vehicle switcher">
          <button type="button" class="slider-pill-btn active" data-index="0">
            <i data-lucide="zap"></i> Porsche GT3 RS
          </button>
          <button type="button" class="slider-pill-btn" data-index="1">
            <i data-lucide="sparkles"></i> Rolls-Royce Spectre
          </button>
          <button type="button" class="slider-pill-btn" data-index="2">
            <i data-lucide="shield"></i> Land Cruiser 300
          </button>
        </div>

        <!-- Mobile Trust Strip positioned below switcher on mobile so car is 100% visible -->
        <div class="hero-trust-strip mobile-trust-strip">
          <div class="trust-item">
            <i data-lucide="file-check-2"></i>
            <span>100% Verifiable Auction Sheet</span>
          </div>
          <div class="trust-item">
            <i data-lucide="landmark"></i>
            <span>Fast BRTA Registration Support</span>
          </div>
          <div class="trust-item">
            <i data-lucide="award"></i>
            <span>Certified Multipoint Inspection</span>
          </div>
        </div>
      </div>

    </div>
  </div>

  <div class="hero-scroll-indicator">
    <div class="scroll-mouse">
      <div class="scroll-wheel"></div>
    </div>
    <span class="scroll-text">Scroll to explore</span>
  </div>
</section>


<!-- =========================================================================
     C. QUICK VEHICLE SEARCH PANEL
     ========================================================================= -->
<section class="quick-search-section" id="search">
  <div class="container-autora">
    <div class="search-panel-wrapper">
      <div class="search-tabs-row">
        <div class="search-tabs" role="tablist">
          <button type="button" class="search-tab-btn active" data-tab="all" role="tab">All Inventory</button>
          <button type="button" class="search-tab-btn" data-tab="new" role="tab">Brand New</button>
          <button type="button" class="search-tab-btn" data-tab="reconditioned" role="tab">Reconditioned (Japan)</button>
          <button type="button" class="search-tab-btn" data-tab="used" role="tab">Pre-Owned</button>
        </div>
        <div class="search-results-counter">
          Available in Showroom: <span>150+</span> vehicles
        </div>
      </div>

      <form action="<?php echo BASE_URL; ?>/inventory.php" method="GET" class="search-form">
        <div class="search-form-grid">
          
          <div class="search-field">
            <label for="filter-brand" class="search-field-label">
              <i data-lucide="car"></i>
              <span>Brand</span>
            </label>
            <div class="custom-select-wrapper">
              <select name="brand" id="filter-brand" class="custom-select">
                <option value="">All Brands</option>
                <?php foreach ($allBrands as $b): ?>
                  <option value="<?php echo htmlspecialchars($b['name']); ?>"><?php echo htmlspecialchars($b['name']); ?></option>
                <?php endforeach; ?>
              </select>
              <i data-lucide="chevron-down" class="select-caret"></i>
            </div>
          </div>

          <div class="search-field">
            <label for="filter-body" class="search-field-label">
              <i data-lucide="layout-grid"></i>
              <span>Body Type</span>
            </label>
            <div class="custom-select-wrapper">
              <select name="body_type" id="filter-body" class="custom-select">
                <option value="">All Body Types</option>
                <option value="SUV">SUV / 4x4</option>
                <option value="Sedan">Sedan / Saloon</option>
                <option value="Coupe">Coupe</option>
                <option value="Sports">Sports / Exotic</option>
                <option value="VIP MPV">VIP MPV &amp; Van</option>
                <option value="Hybrid">Hybrid</option>
                <option value="Electric">Electric (EV)</option>
              </select>
              <i data-lucide="chevron-down" class="select-caret"></i>
            </div>
          </div>

          <div class="search-field">
            <label for="filter-condition" class="search-field-label">
              <i data-lucide="check-circle-2"></i>
              <span>Condition</span>
            </label>
            <div class="custom-select-wrapper">
              <select name="condition" id="filter-condition" class="custom-select">
                <option value="">Any Condition</option>
                <option value="Brand New">Brand New</option>
                <option value="Reconditioned">Reconditioned (Japan Import)</option>
                <option value="Pre-Owned">Certified Pre-Owned</option>
              </select>
              <i data-lucide="chevron-down" class="select-caret"></i>
            </div>
          </div>

          <div class="search-field">
            <label for="filter-price" class="search-field-label">
              <i data-lucide="coins"></i>
              <span>Price Range (BDT)</span>
            </label>
            <div class="custom-select-wrapper">
              <select name="price_range" id="filter-price" class="custom-select">
                <option value="">Any Budget</option>
                <option value="under_50l">Under ৳ 50 Lakh</option>
                <option value="50l_1cr">৳ 50 Lakh – ৳ 1.00 Crore</option>
                <option value="1cr_3cr">৳ 1.00 Crore – ৳ 3.00 Crore</option>
                <option value="above_3cr">Above ৳ 3.00 Crore</option>
              </select>
              <i data-lucide="chevron-down" class="select-caret"></i>
            </div>
          </div>

          <div class="search-btn-col">
            <button type="submit" class="btn-gold search-submit-btn">
              <i data-lucide="search"></i>
              <span>Search Cars</span>
            </button>
          </div>

        </div>
      </form>

      <div class="search-tags-row">
        <span class="search-tag-label">Popular Searches:</span>
        <button type="button" class="tag-pill" data-brand="Toyota">Toyota Harrier</button>
        <button type="button" class="tag-pill" data-brand="Toyota">Land Cruiser 300</button>
        <button type="button" class="tag-pill" data-brand="Mercedes-Benz">Mercedes-Benz G63</button>
        <button type="button" class="tag-pill" data-brand="BMW">BMW 7 Series</button>
        <button type="button" class="tag-pill" data-brand="Porsche">Porsche Macan</button>
        <button type="button" class="tag-pill" data-brand="Lexus">Lexus LX600</button>
      </div>
    </div>
  </div>
</section>


<!-- =========================================================================
     D. AUTOMOTIVE STATISTICS
     ========================================================================= -->
<section class="stats-strip-section" id="stats">
  <div class="container-autora">
    <div class="stats-grid">
      <div class="stat-item">
        <div class="stat-num-wrap">
          <span class="stat-num" data-target="150">0</span>
          <span class="stat-plus">+</span>
        </div>
        <div class="stat-lbl">Vehicles Listed</div>
        <div class="stat-sub">Ready for Delivery in Dhaka</div>
      </div>

      <div class="stat-item">
        <div class="stat-num-wrap">
          <span class="stat-num" data-target="25">0</span>
          <span class="stat-plus">+</span>
        </div>
        <div class="stat-lbl">Automotive Brands</div>
        <div class="stat-sub">Japanese &amp; European Marquees</div>
      </div>

      <div class="stat-item">
        <div class="stat-num-wrap">
          <span class="stat-num" data-target="500">0</span>
          <span class="stat-plus">+</span>
        </div>
        <div class="stat-lbl">Happy Customers</div>
        <div class="stat-sub">Across Bangladesh</div>
      </div>

      <div class="stat-item">
        <div class="stat-num-wrap">
          <span class="stat-num" data-target="10">0</span>
          <span class="stat-plus">+</span>
        </div>
        <div class="stat-lbl">Years of Experience</div>
        <div class="stat-sub">Automotive Excellence</div>
      </div>
    </div>
  </div>
</section>


<!-- =========================================================================
     E. FEATURED VEHICLES SHOWCASE
     ========================================================================= -->
<section class="section-padding" id="inventory">
  <div class="container-autora">
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-3 mb-5">
      <div>
        <span class="eyebrow">Curated Atelier Inventory</span>
        <h2 class="section-title">DISCOVER YOUR <span class="text-gradient-gold">NEXT DRIVE</span></h2>
        <p class="section-desc">Hand-selected luxury masterpieces, authentic Japanese auction grade 4.5 &amp; 5.0 reconditioned units, and brand-new European exotics.</p>
      </div>
      <div>
        <a href="<?php echo BASE_URL; ?>/inventory.php" class="btn-ghost">
          <span>View All Vehicles (<?php echo countVehicles(); ?>)</span>
          <i data-lucide="arrow-right"></i>
        </a>
      </div>
    </div>

    <!-- Vehicles Grid -->
    <div class="vehicles-grid">
      <?php foreach ($featuredVehicles as $v): ?>
        <article class="vehicle-card">
          <div class="vehicle-media">
            <span class="vehicle-card-badge">FEATURED</span>
            <span class="vehicle-condition-badge"><?php echo htmlspecialchars($v['vehicle_condition']); ?></span>
            <img src="<?php echo get_vehicle_image_url($v['main_image']); ?>" alt="<?php echo htmlspecialchars($v['title']); ?>" class="vehicle-img" loading="lazy" onerror="this.src='<?php echo ASSETS_URL; ?>/images/cars/porsche-gt3rs.jpg';">
          </div>

          <div class="vehicle-body">
            <div class="vehicle-brand-tag"><?php echo htmlspecialchars($v['brand_name'] ?? 'PRESTIGE'); ?> &bull; <?php echo $v['year_manufacture']; ?></div>
            <h3 class="vehicle-title">
              <a href="<?php echo BASE_URL; ?>/vehicle-details.php?slug=<?php echo urlencode($v['slug']); ?>">
                <?php echo htmlspecialchars($v['title']); ?>
              </a>
            </h3>

            <div class="vehicle-specs-row">
              <div class="spec-cell">
                <i data-lucide="gauge"></i>
                <span class="spec-cell-val"><?php echo number_format($v['mileage_km']); ?> km</span>
                <span class="spec-cell-lbl">Mileage</span>
              </div>
              <div class="spec-cell">
                <i data-lucide="fuel"></i>
                <span class="spec-cell-val"><?php echo htmlspecialchars($v['fuel_type']); ?></span>
                <span class="spec-cell-lbl">Fuel</span>
              </div>
              <div class="spec-cell">
                <i data-lucide="activity"></i>
                <span class="spec-cell-val"><?php echo htmlspecialchars($v['transmission']); ?></span>
                <span class="spec-cell-lbl">Gearbox</span>
              </div>
            </div>

            <div class="vehicle-footer">
              <div class="vehicle-price-col">
                <span class="price-unit">Price in BDT</span>
                <span class="price-val"><?php echo formatBDT($v['price_bdt']); ?></span>
              </div>
              <a href="<?php echo BASE_URL; ?>/vehicle-details.php?slug=<?php echo urlencode($v['slug']); ?>" class="btn-card-details">
                <span>Details</span>
                <i data-lucide="arrow-up-right"></i>
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- =========================================================================
     F. PREMIUM BRAND SHOWCASE (Marquee Animation)
     ========================================================================= -->
<section class="brand-marquee-section" id="brands">
  <div class="marquee-track">
    <?php 
    // Double array to create seamless loop
    $loopBrands = array_merge($allBrands, $allBrands);
    foreach ($loopBrands as $b): ?>
      <a href="<?php echo BASE_URL; ?>/inventory.php?brand=<?php echo urlencode($b['name']); ?>" class="brand-chip">
        <i data-lucide="shield"></i>
        <span><?php echo htmlspecialchars($b['name']); ?></span>
      </a>
    <?php endforeach; ?>
  </div>
</section>


<!-- =========================================================================
     G. WHY CHOOSE AUTORA?
     ========================================================================= -->
<section class="section-padding" id="about">
  <div class="container-autora">
    <div class="section-header text-center">
      <span class="eyebrow">The AUTORA Distinction</span>
      <h2 class="section-title">WHY CHOOSE <span class="text-gradient-gold">AUTORA?</span></h2>
      <p class="section-desc">We elevate the automobile acquisition process into an art form, providing uncompromised transparency and tailored automotive advisory in Dhaka.</p>
    </div>

    <div class="why-choose-grid">
      <div class="why-card">
        <div class="why-icon-box"><i data-lucide="award"></i></div>
        <h3 class="why-title">Carefully Selected Vehicles</h3>
        <p class="why-desc">Every vehicle in our collection undergoes a rigorous 150-point mechanical, structural, and computer diagnostics verification before arrival.</p>
      </div>

      <div class="why-card">
        <div class="why-icon-box"><i data-lucide="file-check-2"></i></div>
        <h3 class="why-title">100% Verifiable Auction Sheets</h3>
        <p class="why-desc">We provide direct access to authentic Japanese USS, TAA, and CAA auction records. Absolutely no tampered odometers or repaired accidental vehicles.</p>
      </div>

      <div class="why-card">
        <div class="why-icon-box"><i data-lucide="badge-dollar-sign"></i></div>
        <h3 class="why-title">Transparent BDT Pricing</h3>
        <p class="why-desc">Direct import pricing with complete breakdown of customs duty, port clearance, and registration fees. No surprise surcharges or concealed costs.</p>
      </div>

      <div class="why-card">
        <div class="why-icon-box"><i data-lucide="landmark"></i></div>
        <h3 class="why-title">Fast BRTA Registration</h3>
        <p class="why-desc">Our dedicated liaison team handles Dhaka Metro registration, digital smart card issuance, and fitness fitness certificates with exceptional speed.</p>
      </div>

      <div class="why-card">
        <div class="why-icon-box"><i data-lucide="wallet"></i></div>
        <h3 class="why-title">Bank Loan Assistance (Up to 70%)</h3>
        <p class="why-desc">Preferred automotive financing partnerships with premier Bangladeshi commercial banks offering rapid sanctioning and competitive interest rates.</p>
      </div>

      <div class="why-card">
        <div class="why-icon-box"><i data-lucide="phone-call"></i></div>
        <h3 class="why-title">Concierge Customer Support</h3>
        <p class="why-desc">Dedicated vehicle advisors available 7 days a week via WhatsApp, phone, or in-person consultation at our Gulshan and Tejgaon showrooms.</p>
      </div>
    </div>
  </div>
</section>


<!-- =========================================================================
     H. PREMIUM AUTOMOTIVE EXPERIENCE (Parallax Callout)
     ========================================================================= -->
<section class="experience-banner" id="experience">
  <div class="experience-overlay"></div>
  <div class="container-autora">
    <div class="experience-inner">
      <span class="eyebrow">A New Dimension of Luxury</span>
      <h2 class="experience-title">MORE THAN A CAR.<br><span class="text-gradient-gold">IT'S AN EXPERIENCE.</span></h2>
      <p class="hero-subtitle mb-4">
        From bespoke leather suites to commanding twin-turbo powerplants, AUTORA represents the pinnacle of automotive privilege in Bangladesh. Step into our state-of-the-art showrooms in Gulshan and Tejgaon.
      </p>
      <div class="d-flex align-items-center flex-wrap gap-3">
        <a href="<?php echo BASE_URL; ?>/test-drive.php" class="btn-gold">
          <i data-lucide="key-round"></i>
          <span>Book Private Test Drive</span>
        </a>
        <a href="<?php echo BASE_URL; ?>/services.php" class="btn-ghost">
          <span>Explore Bespoke Services</span>
          <i data-lucide="arrow-right"></i>
        </a>
      </div>
    </div>
  </div>
</section>


<!-- =========================================================================
     I. VEHICLE CATEGORIES SHOWCASE
     ========================================================================= -->
<section class="section-padding" id="categories">
  <div class="container-autora">
    <div class="section-header text-center">
      <span class="eyebrow">Explore by Class</span>
      <h2 class="section-title">VEHICLE <span class="text-gradient-gold">CATEGORIES</span></h2>
      <p class="section-desc">Discover vehicles engineered for every taste and lifestyle, from supreme executive limousines to legendary off-roaders.</p>
    </div>

    <div class="categories-grid">
      <a href="<?php echo BASE_URL; ?>/inventory.php?body_type=Sedan" class="category-card">
        <img src="<?php echo ASSETS_URL; ?>/images/cars/bmw-7-series.jpg" alt="Luxury Sedans" class="category-bg-img" loading="lazy">
        <div class="category-gradient"></div>
        <div class="category-card-content">
          <h3 class="category-name">Luxury Sedans</h3>
          <p class="category-desc">Executive comfort, whisper-quiet cabins, and supreme rear-seat legroom.</p>
          <span class="category-link">Explore Sedans <i data-lucide="arrow-right"></i></span>
        </div>
      </a>

      <a href="<?php echo BASE_URL; ?>/inventory.php?body_type=SUV" class="category-card">
        <img src="<?php echo ASSETS_URL; ?>/images/cars/land-cruiser-300.jpg" alt="Premium SUVs" class="category-bg-img" loading="lazy">
        <div class="category-gradient"></div>
        <div class="category-card-content">
          <h3 class="category-name">Premium SUVs</h3>
          <p class="category-desc">Commanding road presence, 7-seater capability, and unstoppable all-wheel drive.</p>
          <span class="category-link">Explore SUVs <i data-lucide="arrow-right"></i></span>
        </div>
      </a>

      <a href="<?php echo BASE_URL; ?>/inventory.php?body_type=Sports" class="category-card">
        <img src="<?php echo ASSETS_URL; ?>/images/cars/porsche-gt3rs.jpg" alt="Sports & Exotics" class="category-bg-img" loading="lazy">
        <div class="category-gradient"></div>
        <div class="category-card-content">
          <h3 class="category-name">Sports &amp; Exotics</h3>
          <p class="category-desc">Race-bred dynamics, intoxicating exhaust notes, and head-turning aerodynamic designs.</p>
          <span class="category-link">Explore Sports <i data-lucide="arrow-right"></i></span>
        </div>
      </a>

      <a href="<?php echo BASE_URL; ?>/inventory.php?body_type=Electric" class="category-card">
        <img src="<?php echo ASSETS_URL; ?>/images/cars/rolls-royce-spectre.jpg" alt="Electric Vehicles" class="category-bg-img" loading="lazy">
        <div class="category-gradient"></div>
        <div class="category-card-content">
          <h3 class="category-name">Electric Vehicles (EV)</h3>
          <p class="category-desc">Instantaneous electric torque, zero emissions, and futuristic automotive tech.</p>
          <span class="category-link">Explore EVs <i data-lucide="arrow-right"></i></span>
        </div>
      </a>

      <a href="<?php echo BASE_URL; ?>/inventory.php?body_type=VIP MPV" class="category-card">
        <img src="<?php echo ASSETS_URL; ?>/images/cars/toyota-alphard.jpg" alt="VIP MPV & Vans" class="category-bg-img" loading="lazy">
        <div class="category-gradient"></div>
        <div class="category-card-content">
          <h3 class="category-name">VIP First-Class MPVs</h3>
          <p class="category-desc">Ottoman recliners, personal cinema screens, and mobile private suites.</p>
          <span class="category-link">Explore MPVs <i data-lucide="arrow-right"></i></span>
        </div>
      </a>

      <a href="<?php echo BASE_URL; ?>/inventory.php?condition=Reconditioned" class="category-card">
        <img src="<?php echo ASSETS_URL; ?>/images/cars/toyota-harrier.jpg" alt="Japanese Reconditioned" class="category-bg-img" loading="lazy">
        <div class="category-gradient"></div>
        <div class="category-card-content">
          <h3 class="category-name">Japanese Reconditioned</h3>
          <p class="category-desc">Handpicked Tokyo auction Grade 4.5 &amp; 5.0 vehicles with verified authenticity.</p>
          <span class="category-link">Explore Reconditioned <i data-lucide="arrow-right"></i></span>
        </div>
      </a>
    </div>
  </div>
</section>


<!-- =========================================================================
     J. CUSTOMER TESTIMONIALS
     ========================================================================= -->
<section class="section-padding bg-secondary-autora" id="testimonials" style="background-color: var(--bg-secondary);">
  <div class="container-autora">
    <div class="section-header text-center">
      <span class="eyebrow">Client Perspectives</span>
      <h2 class="section-title">THE AUTORA <span class="text-gradient-gold">EXPERIENCE</span></h2>
      <p class="section-desc">Sample demonstration testimonials illustrating our client-first service standard in Bangladesh.</p>
    </div>

    <div class="testimonials-grid">
      <?php foreach ($testimonials as $t): ?>
        <div class="testimonial-card">
          <div>
            <div class="testimonial-stars">
              <?php for ($i = 0; $i < $t['rating']; $i++): ?>
                <i data-lucide="star" style="fill: var(--accent-gold); width: 18px; height: 18px;"></i>
              <?php endfor; ?>
            </div>
            <p class="testimonial-text">"<?php echo htmlspecialchars($t['review_text']); ?>"</p>
          </div>
          <div class="testimonial-author">
            <div class="author-avatar"><?php echo strtoupper(substr($t['customer_name'], 0, 1)); ?></div>
            <div>
              <div class="author-name"><?php echo htmlspecialchars($t['customer_name']); ?></div>
              <div class="author-car"><?php echo htmlspecialchars($t['vehicle_name']); ?> &bull; <?php echo htmlspecialchars($t['location']); ?></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- =========================================================================
     K. LATEST AUTOMOTIVE NEWS & JOURNAL
     ========================================================================= -->
<section class="section-padding" id="journal">
  <div class="container-autora">
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-3 mb-5">
      <div>
        <span class="eyebrow">Editorial Journal</span>
        <h2 class="section-title">AUTOMOTIVE <span class="text-gradient-gold">INSIGHTS</span></h2>
        <p class="section-desc">Industry news, buying guides for Bangladesh, and mechanical care advice from our atelier technicians.</p>
      </div>
      <div>
        <a href="<?php echo BASE_URL; ?>/blog.php" class="btn-ghost">
          <span>Read All Articles</span>
          <i data-lucide="arrow-right"></i>
        </a>
      </div>
    </div>

    <div class="blog-grid">
      <?php foreach ($latestArticles as $art): ?>
        <article class="blog-card">
          <div class="blog-thumb">
            <img src="<?php echo ASSETS_URL; ?>/images/cars/<?php echo basename($art['featured_image']); ?>" alt="<?php echo htmlspecialchars($art['title']); ?>" loading="lazy">
          </div>
          <div class="blog-content">
            <span class="blog-cat"><?php echo htmlspecialchars($art['category']); ?></span>
            <h3 class="blog-title">
              <a href="<?php echo BASE_URL; ?>/blog-details.php?slug=<?php echo urlencode($art['slug']); ?>">
                <?php echo htmlspecialchars($art['title']); ?>
              </a>
            </h3>
            <p class="blog-excerpt"><?php echo htmlspecialchars($art['excerpt']); ?></p>
            <div class="blog-footer">
              <span><?php echo date('M d, Y', strtotime($art['published_at'])); ?></span>
              <a href="<?php echo BASE_URL; ?>/blog-details.php?slug=<?php echo urlencode($art['slug']); ?>" class="blog-read-more">
                <span>Read Story</span>
                <i data-lucide="arrow-right"></i>
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- =========================================================================
     L. FINAL CTA SECTION
     ========================================================================= -->
<section class="final-cta-section">
  <div class="container-autora">
    <div class="final-cta-card">
      <span class="eyebrow">Begin Your Journey</span>
      <h2 class="final-cta-title">YOUR NEXT DRIVE <span class="text-gradient-gold">STARTS HERE.</span></h2>
      <p class="final-cta-desc">
        Visit our luxury showrooms in Gulshan-2 or Tejgaon Industrial Area, or connect directly with our private concierge team for bespoke vehicle imports.
      </p>
      <div class="final-cta-btns">
        <a href="<?php echo BASE_URL; ?>/inventory.php" class="btn-gold">
          <i data-lucide="compass"></i>
          <span>Browse Showroom Inventory</span>
        </a>
        <a href="<?php echo BASE_URL; ?>/contact.php" class="btn-ghost">
          <i data-lucide="phone"></i>
          <span>Contact Concierge Team</span>
        </a>
        <a href="<?php echo SHOWROOM_WHATSAPP_LINK; ?>" target="_blank" rel="noopener" class="btn-ghost" style="border-color: rgba(37, 211, 102, 0.4); color: #25D366;">
          <i data-lucide="message-circle"></i>
          <span>WhatsApp Chat</span>
        </a>
      </div>
    </div>
  </div>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
