<?php
/**
 * AUTORA - Premium Automotive & Car Showroom Website
 * Shared Footer Component
 */
?>
  <!-- Premium Footer -->
  <footer class="site-footer">
    <div class="container-autora">
      <div class="footer-top-grid">
        
        <!-- Col 1: Brand & Bio -->
        <div class="footer-brand">
          <a href="<?php echo BASE_URL; ?>/index.php" class="brand-logo">
            <div class="brand-emblem">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M12 2L3 7V17L12 22L21 17V7L12 2Z" stroke="#D6AD60" stroke-width="1.6"/>
                <path d="M12 6L6 10V14L12 18L18 14V10L12 6Z" fill="rgba(214, 173, 96, 0.2)" stroke="#F4D590" stroke-width="1.2"/>
              </svg>
            </div>
            <div class="brand-text">
              <span class="brand-name">AUTORA</span>
              <span class="brand-tagline"><?php echo SITE_TAGLINE; ?></span>
            </div>
          </a>
          <p>
            Bangladesh’s premier destination for curated luxury, reconditioned, and bespoke automotive acquisitions. Exemplifying engineering mastery and peerless refinement in Dhaka.
          </p>
          <div class="footer-socials">
            <a href="#" class="social-link" aria-label="Facebook"><i data-lucide="facebook"></i></a>
            <a href="#" class="social-link" aria-label="Instagram"><i data-lucide="instagram"></i></a>
            <a href="#" class="social-link" aria-label="YouTube"><i data-lucide="youtube"></i></a>
            <a href="#" class="social-link" aria-label="LinkedIn"><i data-lucide="linkedin"></i></a>
          </div>
        </div>

        <!-- Col 2: Navigation Links -->
        <div>
          <h4 class="footer-col-title">Navigation</h4>
          <ul class="footer-links">
            <li><a href="<?php echo BASE_URL; ?>/index.php"><i data-lucide="chevron-right"></i> Home</a></li>
            <li><a href="#inventory"><i data-lucide="chevron-right"></i> Vehicle Inventory</a></li>
            <li><a href="#brands"><i data-lucide="chevron-right"></i> Automotive Brands</a></li>
            <li><a href="#about"><i data-lucide="chevron-right"></i> About Our Atelier</a></li>
            <li><a href="#services"><i data-lucide="chevron-right"></i> Bespoke Services</a></li>
            <li><a href="#contact"><i data-lucide="chevron-right"></i> Contact Concierge</a></li>
          </ul>
        </div>

        <!-- Col 3: Vehicle Collections -->
        <div>
          <h4 class="footer-col-title">Collections</h4>
          <ul class="footer-links">
            <li><a href="#inventory"><i data-lucide="chevron-right"></i> Flagship SUVs</a></li>
            <li><a href="#inventory"><i data-lucide="chevron-right"></i> Executive Sedans</a></li>
            <li><a href="#inventory"><i data-lucide="chevron-right"></i> High-Performance Sports</a></li>
            <li><a href="#inventory"><i data-lucide="chevron-right"></i> Hybrid &amp; Electric</a></li>
            <li><a href="#inventory"><i data-lucide="chevron-right"></i> Japanese Reconditioned</a></li>
            <li><a href="#inventory"><i data-lucide="chevron-right"></i> European Import Specs</a></li>
          </ul>
        </div>

        <!-- Col 4: Showroom Locations -->
        <div>
          <h4 class="footer-col-title">Showrooms</h4>
          <div class="footer-contact-items">
            <div class="footer-contact-item">
              <i data-lucide="map-pin"></i>
              <div>
                <strong>Gulshan Showroom:</strong><br>
                <?php echo SHOWROOM_ADDRESS_GULSHAN; ?>
              </div>
            </div>
            <div class="footer-contact-item">
              <i data-lucide="map-pin"></i>
              <div>
                <strong>Tejgaon Hub:</strong><br>
                <?php echo SHOWROOM_ADDRESS_TEJGAON; ?>
              </div>
            </div>
            <div class="footer-contact-item">
              <i data-lucide="phone-call"></i>
              <div>
                <strong>Hotline:</strong><br>
                <a href="tel:<?php echo SHOWROOM_HOTLINE_TEL; ?>" class="text-gold"><?php echo SHOWROOM_HOTLINE; ?></a>
              </div>
            </div>
            <div class="footer-contact-item">
              <i data-lucide="clock"></i>
              <div>
                <strong>Hours:</strong><br>
                <?php echo SHOWROOM_HOURS; ?>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- Bottom Bar -->
      <div class="footer-bottom">
        <div>
          &copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?> Automotive Dealership. All Rights Reserved. Demo Showcase.
        </div>
        <div class="webmaker-credit">
          <span><?php echo PORTFOLIO_CREDIT_TEXT; ?></span>
          <a href="<?php echo PORTFOLIO_CREDIT_URL; ?>" target="_blank" rel="noopener">Webmaker</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>
  <!-- GSAP 3 & ScrollTrigger -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
  <!-- Bootstrap Bundle JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Main Custom Application JS -->
  <script src="<?php echo ASSETS_URL; ?>/js/main.js"></script>

</body>
</html>
