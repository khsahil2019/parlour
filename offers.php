<?php
/**
 * Aura Premium Salon & Spa - Special Offers
 */
$page_title = 'Special Offers';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

// Fetch offers with fallback
try {
    $offers = db_get_all("SELECT * FROM `offers` ORDER BY `valid_until` ASC");
} catch (Exception $e) {
    $offers = [];
}
if (empty($offers)) {
    $offers = [
        ['title' => 'Bridal Glow Package', 'description' => 'Get flat 25% off when booking Bridal HD Makeup along with Gold Facial.', 'code' => 'GLOWBRIDAL', 'discount_percent' => 25, 'valid_until' => '2026-12-31', 'image' => 'offer_bridal.webp'],
        ['title' => 'First Time Pampering', 'description' => 'Pamper yourself. Save 15% on your very first appointment.', 'code' => 'AURA15', 'discount_percent' => 15, 'valid_until' => '2026-10-31', 'image' => 'offer_first.webp'],
        ['title' => 'Midweek Spa Escape', 'description' => 'Flat 20% off on all Spa and Aromatherapy services booked on Tue-Thu.', 'code' => 'RELAXWEEK', 'discount_percent' => 20, 'valid_until' => '2026-09-30', 'image' => 'offer_spa.webp']
    ];
}
?>

<!-- Header Banner -->
<section class="py-5 text-center section-bg-dark" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('<?php echo get_image_url('hero_main.webp'); ?>'); background-size: cover; background-position: center; min-height: 40vh; display: flex; align-items: center;">
  <div class="container">
    <h1 class="font-serif display-3 text-white">Exclusive Offers</h1>
    <p class="lead text-white-50 max-width-600 mx-auto">Pamper yourself with our limited-time styling and wellness discounts.</p>
  </div>
</section>

<!-- Offers List -->
<section class="section-padding">
  <div class="container">
    <div class="row g-4">
      <?php foreach ($offers as $offer): ?>
        <div class="col-lg-4 col-md-6">
          <div class="luxury-card h-100 d-flex flex-column">
            <div class="luxury-card-img-wrapper" style="height: 220px;">
              <img src="<?php echo get_image_url($offer['image']); ?>" class="luxury-card-img" alt="<?php echo s($offer['title']); ?>">
              <span class="luxury-card-badge"><?php echo $offer['discount_percent']; ?>% OFF</span>
            </div>
            <div class="luxury-card-content d-flex flex-column flex-grow-1">
              <h3 class="luxury-card-title"><?php echo s($offer['title']); ?></h3>
              <p class="luxury-card-desc text-muted mb-4"><?php echo s($offer['description']); ?></p>
              
              <div class="mt-auto">
                <div class="p-3 bg-light border border-dashed rounded-3 text-center mb-3">
                  <span class="small text-uppercase text-muted d-block font-sans mb-1" style="font-size: 0.75rem; letter-spacing: 0.05em;">Use Promo Code</span>
                  <code class="fs-4 text-rose tracking-wide font-weight-700" style="cursor: pointer;" onclick="navigator.clipboard.writeText('<?php echo s($offer['code']); ?>'); showToast('Success', 'Coupon code copied to clipboard!');"><?php echo s($offer['code']); ?></code>
                </div>
                
                <div class="d-flex justify-content-between align-items-center">
                  <span class="small text-muted"><i class="fa-regular fa-calendar-xmark me-1 text-gold"></i> Till <?php echo date('M d, Y', strtotime($offer['valid_until'])); ?></span>
                  <a href="/appointment.php?code=<?php echo $offer['code']; ?>" class="btn btn-sm btn-gold py-2 px-3">Apply Code</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
