<?php
/**
 * Aura Premium Salon & Spa - Testimonials
 */
$page_title = 'Client Testimonials';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

// Fetch testimonials with fallback
try {
    $testimonials = db_get_all("SELECT * FROM `testimonials` ORDER BY `id` DESC");
} catch (Exception $e) {
    $testimonials = [];
}
if (empty($testimonials)) {
    $testimonials = [
        ['customer_name' => 'Aishwarya R.', 'customer_photo' => 'review_1.webp', 'review' => 'Aura is the absolute peak of luxury. Alexander gave me the most stunning balayage. I felt pampered from the moment I walked in.', 'rating' => 5],
        ['customer_name' => 'Priya Sharma', 'customer_photo' => 'review_2.webp', 'review' => 'I booked Elena for my wedding HD makeup and she did wonders. The makeup was natural, glowing, and stayed flawless all night!', 'rating' => 5],
        ['customer_name' => 'Rohit Mehta', 'customer_photo' => 'review_3.webp', 'review' => 'Their Deep Tissue Massage by Marcus is incredibly relaxing. The ambiance has soft lighting, calming scents, and absolute silence.', 'rating' => 5]
    ];
}
?>

<!-- Header Banner -->
<section class="py-5 text-center section-bg-dark" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('<?php echo get_image_url('hero_main.webp'); ?>'); background-size: cover; background-position: center; min-height: 40vh; display: flex; align-items: center;">
  <div class="container">
    <h1 class="font-serif display-3 text-white">Client Stories</h1>
    <p class="lead text-white-50 max-width-600 mx-auto">Explore authentic reviews and ratings left by our luxury salon visitors.</p>
  </div>
</section>

<!-- Testimonials Grid -->
<section class="section-padding">
  <div class="container">
    <div class="row g-4">
      <?php foreach ($testimonials as $t): ?>
        <div class="col-lg-4 col-md-6">
          <div class="p-5 bg-white rounded-3 shadow-sm text-center h-100 d-flex flex-column" style="border: 1px solid rgba(212,175,55,0.08);">
            <div class="text-gold fs-5 mb-3">
              <?php for($i = 0; $i < $t['rating']; $i++): ?>
                <i class="fa-solid fa-star"></i>
              <?php endfor; ?>
            </div>
            
            <p class="font-serif italic text-muted mb-4 fs-5 flex-grow-1">"<?php echo s($t['review']); ?>"</p>
            
            <div class="mt-auto">
              <img src="<?php echo get_image_url($t['customer_photo']); ?>" class="rounded-circle border border-gold mb-3" alt="<?php echo s($t['customer_name']); ?>" style="width: 70px; height: 70px; object-fit: cover;">
              <h4 class="font-sans text-uppercase fs-6 tracking-wider font-weight-600 mb-0"><?php echo s($t['customer_name']); ?></h4>
              <span class="small text-muted font-sans">Verified Aura Client</span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
