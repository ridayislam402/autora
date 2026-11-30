/**
 * AUTORA — Premium Automotive & Car Showroom Website
 * Master JavaScript & Cinematic Interactions
 */

document.addEventListener('DOMContentLoaded', () => {
  // 1. Initialize Lucide Icons
  if (typeof lucide !== 'undefined') {
    lucide.createIcons();
  }

  // 2. Sticky Navbar on Scroll
  const header = document.querySelector('.site-header');
  const handleScroll = () => {
    if (!header) return;
    if (window.scrollY > 40) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  };
  window.addEventListener('scroll', handleScroll, { passive: true });
  handleScroll();

  // 3. Mobile Navigation Drawer
  const menuToggle = document.querySelector('.menu-toggle');
  const mobileDrawer = document.querySelector('.mobile-drawer');
  const drawerBackdrop = document.querySelector('.drawer-backdrop');
  const mobileClose = document.querySelector('.mobile-close-btn');

  const toggleMobileNav = (open) => {
    const isOpen = open !== undefined ? open : !mobileDrawer.classList.contains('open');
    if (isOpen) {
      mobileDrawer.classList.add('open');
      drawerBackdrop.classList.add('active');
      menuToggle.classList.add('active');
      document.body.style.overflow = 'hidden';
    } else {
      mobileDrawer.classList.remove('open');
      drawerBackdrop.classList.remove('active');
      menuToggle.classList.remove('active');
      document.body.style.overflow = '';
    }
  };

  if (menuToggle) {
    menuToggle.addEventListener('click', () => toggleMobileNav());
  }
  if (drawerBackdrop) {
    drawerBackdrop.addEventListener('click', () => toggleMobileNav(false));
  }
  if (mobileClose) {
    mobileClose.addEventListener('click', () => toggleMobileNav(false));
  }

  // 4. Hero Multi-Vehicle Showcase Switcher
  const showcaseData = [
    {
      id: 'porsche-gt3rs',
      brand: 'PORSCHE ATELIER',
      model: '911 GT3 RS (992)',
      year: '2024 SPEC',
      hp: '518 HP',
      accel: '3.0s',
      engine: '4.0L Boxer-6',
      price: '৳ 4.85 Crore',
      bgIndex: 0
    },
    {
      id: 'rolls-royce-spectre',
      brand: 'ROLLS-ROYCE BESPOKE',
      model: 'SPECTRE COUPE EV',
      year: '2024 SPEC',
      hp: '577 HP',
      accel: '4.5s',
      engine: 'Dual Motor AWD',
      price: '৳ 8.20 Crore',
      bgIndex: 1
    },
    {
      id: 'land-cruiser-300',
      brand: 'TOYOTA HERITAGE',
      model: 'LAND CRUISER 300 ZX',
      year: '2024 SPEC',
      hp: '409 HP',
      accel: '6.7s',
      engine: '3.5L Twin-Turbo V6',
      price: '৳ 4.60 Crore',
      bgIndex: 2
    }
  ];

  const heroSlides = document.querySelectorAll('.hero-slide');
  const sliderPills = document.querySelectorAll('.slider-pill-btn');
  const carBrandEl = document.querySelector('.card-car-brand');
  const carModelEl = document.querySelector('.card-car-model');
  const carYearEl = document.querySelector('.card-year-badge');
  const specHpEl = document.querySelector('[data-spec="hp"]');
  const specAccelEl = document.querySelector('[data-spec="accel"]');
  const specEngineEl = document.querySelector('[data-spec="engine"]');
  const priceValEl = document.querySelector('.price-amount');
  let currentVehicleIndex = 0;
  let heroAutoTimer = null;

  const updateShowcase = (index) => {
    if (!heroSlides.length || !showcaseData[index]) return;
    currentVehicleIndex = index;
    const vehicle = showcaseData[index];

    // Background slide switch
    heroSlides.forEach((slide, i) => {
      if (i === vehicle.bgIndex) {
        slide.classList.add('active');
      } else {
        slide.classList.remove('active');
      }
    });

    // Pill active state
    sliderPills.forEach((pill, i) => {
      if (i === index) {
        pill.classList.add('active');
      } else {
        pill.classList.remove('active');
      }
    });

    // Animate card text update if GSAP is available
    if (typeof gsap !== 'undefined') {
      gsap.to(['.card-car-brand', '.card-car-model', '.card-specs-grid', '.card-price-row'], {
        opacity: 0,
        y: 6,
        duration: 0.25,
        onComplete: () => {
          if (carBrandEl) carBrandEl.textContent = vehicle.brand;
          if (carModelEl) carModelEl.textContent = vehicle.model;
          if (carYearEl) carYearEl.textContent = vehicle.year;
          if (specHpEl) specHpEl.textContent = vehicle.hp;
          if (specAccelEl) specAccelEl.textContent = vehicle.accel;
          if (specEngineEl) specEngineEl.textContent = vehicle.engine;
          if (priceValEl) priceValEl.textContent = vehicle.price;

          gsap.to(['.card-car-brand', '.card-car-model', '.card-specs-grid', '.card-price-row'], {
            opacity: 1,
            y: 0,
            duration: 0.35,
            stagger: 0.05
          });
        }
      });
    } else {
      if (carBrandEl) carBrandEl.textContent = vehicle.brand;
      if (carModelEl) carModelEl.textContent = vehicle.model;
      if (carYearEl) carYearEl.textContent = vehicle.year;
      if (specHpEl) specHpEl.textContent = vehicle.hp;
      if (specAccelEl) specAccelEl.textContent = vehicle.accel;
      if (specEngineEl) specEngineEl.textContent = vehicle.engine;
      if (priceValEl) priceValEl.textContent = vehicle.price;
    }
  };

  sliderPills.forEach((pill, idx) => {
    pill.addEventListener('click', () => {
      clearInterval(heroAutoTimer);
      updateShowcase(idx);
      startAutoShowcase();
    });
  });

  const startAutoShowcase = () => {
    clearInterval(heroAutoTimer);
    heroAutoTimer = setInterval(() => {
      const nextIndex = (currentVehicleIndex + 1) % showcaseData.length;
      updateShowcase(nextIndex);
    }, 8000);
  };
  startAutoShowcase();

  // 5. Quick Vehicle Search Tabs
  const searchTabBtns = document.querySelectorAll('.search-tab-btn');
  const countDisplay = document.querySelector('.search-results-counter span');

  const tabCounts = {
    'all': '150+',
    'new': '38',
    'reconditioned': '84',
    'used': '28'
  };

  searchTabBtns.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      searchTabBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      const filterType = btn.getAttribute('data-tab');
      if (countDisplay && tabCounts[filterType]) {
        countDisplay.textContent = tabCounts[filterType];
      }

      // Sync with condition select dropdown if present
      const conditionSelect = document.getElementById('filter-condition');
      if (conditionSelect) {
        if (filterType === 'new') conditionSelect.value = 'Brand New';
        else if (filterType === 'reconditioned') conditionSelect.value = 'Reconditioned';
        else if (filterType === 'used') conditionSelect.value = 'Pre-Owned';
        else conditionSelect.value = '';
      }
    });
  });

  // Tag pills click autofill
  const tagPills = document.querySelectorAll('.tag-pill');
  const brandSelect = document.getElementById('filter-brand');
  tagPills.forEach(pill => {
    pill.addEventListener('click', () => {
      const brandVal = pill.getAttribute('data-brand');
      if (brandSelect && brandVal) {
        brandSelect.value = brandVal;
        // highlight select temporarily
        brandSelect.focus();
      }
    });
  });

  // 6. GSAP Entrance Animations
  if (typeof gsap !== 'undefined') {
    const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

    tl.from('.site-header', {
      y: -60,
      opacity: 0,
      duration: 1
    })
    .from('.hero-badge', {
      scale: 0.9,
      opacity: 0,
      duration: 0.7
    }, '-=0.5')
    .from('.hero-title', {
      y: 40,
      opacity: 0,
      duration: 0.9
    }, '-=0.4')
    .from('.hero-subtitle', {
      y: 20,
      opacity: 0,
      duration: 0.8
    }, '-=0.5')
    .from('.hero-actions .btn-gold, .hero-actions .btn-ghost', {
      y: 20,
      opacity: 0,
      duration: 0.6,
      stagger: 0.15
    }, '-=0.4')
    .from('.hero-trust-strip .trust-item', {
      opacity: 0,
      y: 15,
      stagger: 0.1,
      duration: 0.5
    }, '-=0.3')
    .from('.floating-vehicle-card', {
      x: 50,
      opacity: 0,
      duration: 1,
      ease: 'back.out(1.2)'
    }, '-=0.8')
    .from('.hero-slider-nav', {
      opacity: 0,
      y: 10,
      duration: 0.6
    }, '-=0.5')
    .from('.search-panel-wrapper', {
      y: 30,
      opacity: 0,
      duration: 0.8
    }, '-=0.4');
  }

  // 7. Statistics Count-Up Animation
  const statNumbers = document.querySelectorAll('.stat-num[data-target]');
  if (statNumbers.length) {
    const observer = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const el = entry.target;
          const target = parseInt(el.getAttribute('data-target'), 10);
          let current = 0;
          const stepTime = Math.max(10, Math.floor(1800 / target));

          const timer = setInterval(() => {
            current += Math.ceil(target / 45);
            if (current >= target) {
              el.textContent = target;
              clearInterval(timer);
            } else {
              el.textContent = current;
            }
          }, stepTime);

          obs.unobserve(el);
        }
      });
    }, { threshold: 0.3 });

    statNumbers.forEach(num => observer.observe(num));
  }
});
