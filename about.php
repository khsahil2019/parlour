<?php
/**
 * Aura Premium Salon & Spa - About Us
 */
$page_title = 'About Our Salon';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<!-- Header Banner -->
<section class="py-5 text-center section-bg-dark" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('<?php echo get_image_url('hero_main.webp'); ?>'); background-size: cover; background-position: center; min-height: 40vh; display: flex; align-items: center;">
  <div class="container">
    <h1 class="font-serif display-3 text-white">Our Story & Standards</h1>
    <p class="lead text-white-50 max-width-600 mx-auto">Discover the art of grooming and sensory care curated by Aura.</p>
  </div>
</section>

<!-- Content Block -->
<section class="section-padding">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <span class="section-subtitle">Since 2016</span>
        <h2 class="font-serif display-5 mb-4">A Sanctuary of Craft & Luxury Beauty</h2>
        <p class="lead mb-4" style="color: var(--rose-gold);">We believe that grooming is a fine art and self-care is a ritual.</p>
        <p class="text-muted mb-4">Aura Salon & Spa was founded to bring top-tier international trends, clinical expertise, and premium relaxation rituals under one roof. We source our formulas from Paris and London, employing artisans who have trained with global institutes like Toni & Guy and Vidal Sassoon.</p>
        <p class="text-muted mb-5">From precision scalp sculpture to advanced 24k gold facials and therapeutic aromatherapy, every treatment is bespoke, preceded by a luxury consultation.</p>
        <div class="d-flex gap-4">
          <div>
            <h4 class="font-serif text-gold fs-2 mb-1">100%</h4>
            <p class="small text-uppercase font-sans tracking-wide mb-0">Organic Oils Option</p>
          </div>
          <div class="border-start ps-4">
            <h4 class="font-serif text-gold fs-2 mb-1">5k+</h4>
            <p class="small text-uppercase font-sans tracking-wide mb-0">Bespoke Makeovers</p>
          </div>
          <div class="border-start ps-4">
            <h4 class="font-serif text-gold fs-2 mb-1">VIP</h4>
            <p class="small text-uppercase font-sans tracking-wide mb-0">Styling Suites</p>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="position-relative">
          <img src="<?php echo get_image_url('gal_interior1.webp'); ?>" class="img-fluid rounded shadow-lg" alt="Salon Interior" style="border: 1px solid rgba(212,175,55,0.15);">
          <div class="position-absolute bottom-0 start-0 p-4 bg-white m-4 rounded shadow-sm d-none d-md-block" style="max-width: 280px; border-left: 4px solid var(--primary-gold);">
            <p class="font-serif italic mb-2">"The styling chair is a throne. You deserve nothing less than perfection."</p>
            <span class="small font-sans text-uppercase text-gold font-weight-600">- Alexander Vance, Founder</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Values Section -->
<section class="section-padding section-bg-pink">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-subtitle">Our Principles</span>
      <h2 class="section-title">The Aura <span>Standard</span></h2>
    </div>
    
    <div class="row g-4">
      <div class="col-md-4">
        <div class="p-5 bg-white h-100 rounded text-center shadow-sm">
          <i class="fa-solid fa-gem text-gold fs-1 mb-4"></i>
          <h3 class="font-serif mb-3">Premium Formulas</h3>
          <p class="text-muted small">We exclusively utilize Kerastase, L'Oreal Professional, Olaplex, and organic essential oils to protect your skin and scalp health.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-5 bg-white h-100 rounded text-center shadow-sm">
          <i class="fa-solid fa-wand-magic-sparkles text-gold fs-1 mb-4"></i>
          <h3 class="font-serif mb-3">Bespoke Consults</h3>
          <p class="text-muted small">No templates. We analyze your hair texture, facial features, and skin tone to create a customized styling blueprint.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-5 bg-white h-100 rounded text-center shadow-sm">
          <i class="fa-solid fa-leaf text-gold fs-1 mb-4"></i>
          <h3 class="font-serif mb-3">Therapeutic Ambience</h3>
          <p class="text-muted small">Our spa spaces feature acoustic isolation, custom aromatherapy scents, and warm tea rituals for complete mental detox.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="py-5 section-bg-dark text-center">
  <div class="container py-4">
    <h2 class="font-serif display-5 text-white mb-3">Ready for a Premium Transformation?</h2>
    <p class="text-white-50 mb-4 max-width-600 mx-auto">Book your slot now and consult with India's leading stylists and therapists.</p>
    <a href="/appointment.php" class="btn btn-gold px-5 py-3">Reserve Styling Suite</a>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
