<?php
/**
 * Aura Premium Salon & Spa - Combo Packages
 */
$page_title = 'Combo Packages';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<!-- Header Banner -->
<section class="py-5 text-center section-bg-dark" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('<?php echo get_image_url('hero_main.webp'); ?>'); background-size: cover; background-position: center; min-height: 40vh; display: flex; align-items: center;">
  <div class="container">
    <h1 class="font-serif display-3 text-white">Signature Packages</h1>
    <p class="lead text-white-50 max-width-600 mx-auto">Explore curated therapy combinations designed for ultimate pampering and savings.</p>
  </div>
</section>

<!-- Packages Grid -->
<section class="section-padding">
  <div class="container">
    <div class="row g-4 justify-content-center">
      
      <!-- Package 1 -->
      <div class="col-lg-4 col-md-6">
        <div class="luxury-card h-100 d-flex flex-column">
          <div class="luxury-card-img-wrapper" style="height: 240px;">
            <img src="<?php echo get_image_url('bridal_makeup.webp'); ?>" class="luxury-card-img" alt="Bridal Package">
            <span class="luxury-card-badge">Save 25%</span>
          </div>
          <div class="luxury-card-content d-flex flex-column flex-grow-1">
            <h3 class="luxury-card-title">Royal Bridal Glow</h3>
            <p class="text-muted small mb-4">The ultimate bridal preparation checklist. Combined for complete head-to-toe beauty care.</p>
            <ul class="list-unstyled mb-4 small text-muted d-flex flex-column gap-2">
              <li><i class="fa-solid fa-circle-check text-gold me-2"></i> HD Bridal Makeup & Styling</li>
              <li><i class="fa-solid fa-circle-check text-gold me-2"></i> 24k Gold Radiance Facial</li>
              <li><i class="fa-solid fa-circle-check text-gold me-2"></i> Luxurious Manicure & Pedicure</li>
              <li><i class="fa-solid fa-circle-check text-gold me-2"></i> Kérastase Luxury Hair Spa</li>
            </ul>
            <div class="luxury-card-footer mt-auto">
              <div>
                <span class="text-decoration-line-through text-muted small">₹22,800</span>
                <span class="luxury-card-price d-block">₹17,100</span>
              </div>
              <a href="/appointment.php?package=bridal-glow" class="btn btn-gold py-2 px-3 btn-sm">Book Combo</a>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Package 2 -->
      <div class="col-lg-4 col-md-6">
        <div class="luxury-card h-100 d-flex flex-column">
          <div class="luxury-card-img-wrapper" style="height: 240px;">
            <img src="<?php echo get_image_url('spa_massage.webp'); ?>" class="luxury-card-img" alt="Spa Combo">
            <span class="luxury-card-badge">Save 20%</span>
          </div>
          <div class="luxury-card-content d-flex flex-column flex-grow-1">
            <h3 class="luxury-card-title">Rejuvenating Spa Escape</h3>
            <p class="text-muted small mb-4">Melt stress away with our signature therapeutic body massage and skin renewal facial combo.</p>
            <ul class="list-unstyled mb-4 small text-muted d-flex flex-column gap-2">
              <li><i class="fa-solid fa-circle-check text-gold me-2"></i> Deep Tissue Aromatherapy (75 Min)</li>
              <li><i class="fa-solid fa-circle-check text-gold me-2"></i> Organic Hydrating Steam session</li>
              <li><i class="fa-solid fa-circle-check text-gold me-2"></i> Premium Hydra Facial</li>
            </ul>
            <div class="luxury-card-footer mt-auto">
              <div>
                <span class="text-decoration-line-through text-muted small">₹7,700</span>
                <span class="luxury-card-price d-block">₹6,160</span>
              </div>
              <a href="/appointment.php?package=spa-escape" class="btn btn-gold py-2 px-3 btn-sm">Book Combo</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Package 3 -->
      <div class="col-lg-4 col-md-6">
        <div class="luxury-card h-100 d-flex flex-column">
          <div class="luxury-card-img-wrapper" style="height: 240px;">
            <img src="<?php echo get_image_url('hair_color.webp'); ?>" class="luxury-card-img" alt="Hair Styling Combo">
            <span class="luxury-card-badge">Save 15%</span>
          </div>
          <div class="luxury-card-content d-flex flex-column flex-grow-1">
            <h3 class="luxury-card-title">Bespoke Styling & Color</h3>
            <p class="text-muted small mb-4">Complete hair makeover. Hand-painted highlights and customized hair sculpting by top artists.</p>
            <ul class="list-unstyled mb-4 small text-muted d-flex flex-column gap-2">
              <li><i class="fa-solid fa-circle-check text-gold me-2"></i> Balayage Hair Color Treatment</li>
              <li><i class="fa-solid fa-circle-check text-gold me-2"></i> Precision Hair Cut & Consult</li>
              <li><i class="fa-solid fa-circle-check text-gold me-2"></i> Olaplex Fiber repair sealer</li>
            </ul>
            <div class="luxury-card-footer mt-auto">
              <div>
                <span class="text-decoration-line-through text-muted small">₹8,700</span>
                <span class="luxury-card-price d-block">₹7,395</span>
              </div>
              <a href="/appointment.php?package=styling-color" class="btn btn-gold py-2 px-3 btn-sm">Book Combo</a>
            </div>
          </div>
        </div>
      </div>
      
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
