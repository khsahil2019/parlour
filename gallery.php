<?php
/**
 * Aura Premium Salon & Spa - Photo Gallery
 */
$page_title = 'Our Gallery';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

// Fetch gallery with fallback
try {
    $gallery = db_get_all("SELECT * FROM `gallery` ORDER BY `id` DESC");
} catch (Exception $e) {
    $gallery = [];
}
if (empty($gallery)) {
    $gallery = [
        ['title' => 'Precision Blonde Balayage', 'image' => 'gal_hair1.webp', 'category' => 'hair'],
        ['title' => 'Bridal Makeup Transformation', 'image' => 'gal_bridal1.webp', 'category' => 'bridal'],
        ['title' => 'Luxury Spa Ambience', 'image' => 'gal_interior1.webp', 'category' => 'interior'],
        ['title' => 'Premium Nail Art Design', 'image' => 'gal_nails1.webp', 'category' => 'nails'],
        ['title' => 'Hydra Facial Treatment', 'image' => 'gal_skin1.webp', 'category' => 'skin'],
        ['title' => 'Classic French Manicure', 'image' => 'gal_nails2.webp', 'category' => 'nails'],
        ['title' => 'Signature Spa Room', 'image' => 'gal_interior2.webp', 'category' => 'interior']
    ];
}
?>

<!-- Header Banner -->
<section class="py-5 text-center section-bg-dark" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('<?php echo get_image_url('hero_main.webp'); ?>'); background-size: cover; background-position: center; min-height: 40vh; display: flex; align-items: center;">
  <div class="container">
    <h1 class="font-serif display-3 text-white">Visual Portfolio</h1>
    <p class="lead text-white-50 max-width-600 mx-auto">Browse transformations, premium nails, makeup crafts, and our relaxing studio spaces.</p>
  </div>
</section>

<!-- Gallery Section -->
<section class="section-padding">
  <div class="container">
    
    <!-- Filters -->
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
      <button class="gallery-filter-btn active" data-filter="all">All Portfolio</button>
      <button class="gallery-filter-btn" data-filter="hair">Haircuts</button>
      <button class="gallery-filter-btn" data-filter="bridal">Bridal Makeup</button>
      <button class="gallery-filter-btn" data-filter="skin">Skincare</button>
      <button class="gallery-filter-btn" data-filter="nails">Nail Art</button>
      <button class="gallery-filter-btn" data-filter="interior">Interior</button>
    </div>
    
    <!-- Grid -->
    <div class="row g-4">
      <?php foreach ($gallery as $item): ?>
        <div class="col-lg-4 col-md-6 gallery-item-wrapper">
          <div class="gallery-item shadow-sm" data-category="<?php echo s($item['category']); ?>">
            <img src="<?php echo get_image_url($item['image']); ?>" alt="<?php echo s($item['title']); ?>" loading="lazy">
            <div class="gallery-item-hover">
              <div class="text-center text-white">
                <div class="gallery-icon mx-auto mb-2"><i class="fa-solid fa-eye"></i></div>
                <p class="mb-0 font-serif fs-5"><?php echo s($item['title']); ?></p>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
