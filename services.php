<?php
/**
 * Aura Premium Salon & Spa - Services List
 */
$page_title = 'Our Services';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

// Fetch categories with fallback
try {
    $categories = db_get_all("SELECT * FROM `service_categories` ORDER BY `id` ASC");
} catch (Exception $e) {
    $categories = [];
}
if (empty($categories)) {
    $categories = [
        ['id' => 1, 'name' => 'Hair Services', 'slug' => 'hair-services', 'description' => 'Luxury haircuts, treatments, and styling using premium products.'],
        ['id' => 2, 'name' => 'Skin Care', 'slug' => 'skin-care', 'description' => 'High-end facials, peels, and anti-aging treatments.'],
        ['id' => 3, 'name' => 'Spa & Aromatherapy', 'slug' => 'spa-aromatherapy', 'description' => 'Rejuvenating body massages, steam therapies, and spa rituals.'],
        ['id' => 4, 'name' => 'Nail Care', 'slug' => 'nail-care', 'description' => 'Flawless manicures, pedicures, extensions, and nail art.'],
        ['id' => 5, 'name' => 'Bridal & Party Makeup', 'slug' => 'bridal-makeup', 'description' => 'Luxury HD and Airbrush makeup by certified professional artists.']
    ];
}

// Fetch all services with fallback
try {
    $services = db_get_all("SELECT * FROM `services` ORDER BY `category_id` ASC, `name` ASC");
} catch (Exception $e) {
    $services = [];
}
if (empty($services)) {
    $services = [
        // Hair (Category 1)
        ['id' => 1, 'category_id' => 1, 'name' => 'Precision Hair Cut', 'description' => 'Customized styling consult, premium wash, precision cut, and blow-dry style.', 'duration_mins' => 45, 'price' => 1200, 'rating' => 4.9, 'image' => 'hair_cut.webp'],
        ['id' => 2, 'category_id' => 1, 'name' => 'Luxury Hair Spa', 'description' => 'Deep conditioning ritual using Kérastase with scalp massage and steam treatment.', 'duration_mins' => 60, 'price' => 2500, 'rating' => 4.8, 'image' => 'hair_spa.webp'],
        ['id' => 3, 'category_id' => 1, 'name' => 'Balayage Hair Color', 'description' => 'Premium hand-painted highlights tailored to your features, using ammonia-free colors.', 'duration_mins' => 180, 'price' => 7500, 'rating' => 4.95, 'image' => 'hair_color.webp'],
        ['id' => 4, 'category_id' => 1, 'name' => 'Keratin Smoothing Treatment', 'description' => 'Advanced frizz-taming protein formula for silky, smooth, and manageable locks.', 'duration_mins' => 150, 'price' => 6500, 'rating' => 4.85, 'image' => 'keratin.webp'],
        // Skin (Category 2)
        ['id' => 5, 'category_id' => 2, 'name' => 'Hydra Facial Premium', 'description' => 'Deep exfoliation, hydration infusion, and cell renewal technology.', 'duration_mins' => 60, 'price' => 4500, 'rating' => 4.9, 'image' => 'hydra_facial.webp'],
        ['id' => 6, 'category_id' => 2, 'name' => 'Gold Radiance Facial', 'description' => '24k gold leaf skin enrichment for cell regeneration, firming, and bright glow.', 'duration_mins' => 75, 'price' => 3500, 'rating' => 4.75, 'image' => 'gold_facial.webp'],
        ['id' => 7, 'category_id' => 2, 'name' => 'Diamond Radiance Facial', 'description' => 'Micro-dermabrasion effect facial with real diamond dust scrub and glow serum.', 'duration_mins' => 75, 'price' => 4000, 'rating' => 4.8, 'image' => 'diamond_facial.webp'],
        // Spa (Category 3)
        ['id' => 8, 'category_id' => 3, 'name' => 'Deep Tissue Aroma Massage', 'description' => 'Therapeutic body treatment using custom luxury essential oil blends.', 'duration_mins' => 75, 'price' => 3200, 'rating' => 4.9, 'image' => 'spa_massage.webp'],
        ['id' => 9, 'category_id' => 3, 'name' => 'Swedish Relaxation Spa', 'description' => 'Calming full-body massage with long, gliding strokes to improve circulation.', 'duration_mins' => 60, 'price' => 2800, 'rating' => 4.85, 'image' => 'swedish_spa.webp'],
        // Nails (Category 4)
        ['id' => 10, 'category_id' => 4, 'name' => 'Luxurious Manicure & Pedicure', 'description' => 'Spa grade hand and foot soak, organic scrub, massage, and polish.', 'duration_mins' => 90, 'price' => 1800, 'rating' => 4.7, 'image' => 'mani_pedi.webp'],
        ['id' => 11, 'category_id' => 4, 'name' => 'Gel Nail Extensions', 'description' => 'Full set premium UV gel extensions with custom length and glossy polish.', 'duration_mins' => 120, 'price' => 2500, 'rating' => 4.8, 'image' => 'gel_extensions.webp'],
        // Bridal (Category 5)
        ['id' => 12, 'category_id' => 5, 'name' => 'HD Bridal Makeup & Styling', 'description' => 'High Definition makeup, hair styling, draping, and luxury lashes.', 'duration_mins' => 240, 'price' => 15000, 'rating' => 5.0, 'image' => 'bridal_makeup.webp'],
        ['id' => 13, 'category_id' => 5, 'name' => 'Airbrush Party Makeup', 'description' => 'Flawless airbrush base, eye styling, lashes, and hair styling for occasions.', 'duration_mins' => 120, 'price' => 8000, 'rating' => 4.9, 'image' => 'party_makeup.webp']
    ];
}
?>

<!-- Header Banner -->
<section class="py-5 text-center section-bg-dark" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('<?php echo get_image_url('hero_main.webp'); ?>'); background-size: cover; background-position: center; min-height: 40vh; display: flex; align-items: center;">
  <div class="container">
    <h1 class="font-serif display-3 text-white">Our Services Menu</h1>
    <p class="lead text-white-50 max-width-600 mx-auto">Browse our luxury treatments and book your slot with specialized artisans.</p>
  </div>
</section>

<!-- Main Services Section -->
<section class="section-padding">
  <div class="container">
    
    <!-- Tabbed navigation of Categories -->
    <div class="row mb-5">
      <div class="col-12">
        <ul class="nav nav-pills justify-content-center gap-2" id="serviceTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active py-3 px-4 border text-uppercase tracking-wider font-sans fs-7" id="all-tab" data-bs-toggle="tab" data-bs-target="#all-pane" type="button" role="tab" aria-controls="all-pane" aria-selected="true" style="border-radius: var(--border-radius-sm);">All Services</button>
          </li>
          <?php foreach ($categories as $cat): ?>
            <li class="nav-item" role="presentation">
              <button class="nav-link py-3 px-4 border text-uppercase tracking-wider font-sans fs-7" id="cat-<?php echo $cat['id']; ?>-tab" data-bs-toggle="tab" data-bs-target="#cat-<?php echo $cat['id']; ?>-pane" type="button" role="tab" aria-controls="cat-<?php echo $cat['id']; ?>-pane" aria-selected="false" style="border-radius: var(--border-radius-sm);"><?php echo s($cat['name']); ?></button>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
    
    <!-- Tab Panes -->
    <div class="tab-content" id="serviceTabsContent">
      <!-- ALL Pane -->
      <div class="tab-pane fade show active" id="all-pane" role="tabpanel" aria-labelledby="all-tab" tabindex="0">
        <div class="row g-4">
          <?php foreach ($services as $service): 
            $cat_name = '';
            foreach ($categories as $c) {
                if ($c['id'] == $service['category_id']) {
                    $cat_name = $c['name'];
                    break;
                }
            }
          ?>
            <div class="col-lg-4 col-md-6">
              <div class="luxury-card h-100 d-flex flex-column">
                <div class="luxury-card-img-wrapper">
                  <img src="<?php echo get_image_url($service['image']); ?>" class="luxury-card-img" alt="<?php echo s($service['name']); ?>" loading="lazy">
                  <span class="luxury-card-badge"><?php echo s($cat_name); ?></span>
                </div>
                <div class="luxury-card-content d-flex flex-column flex-grow-1">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="luxury-card-meta"><i class="fa-solid fa-star me-1 text-gold"></i><?php echo number_format($service['rating'], 1); ?></span>
                    <span class="luxury-card-duration"><i class="fa-regular fa-clock me-1"></i><?php echo $service['duration_mins']; ?> Mins</span>
                  </div>
                  <h3 class="luxury-card-title"><?php echo s($service['name']); ?></h3>
                  <p class="luxury-card-desc"><?php echo s($service['description']); ?></p>
                  
                  <div class="luxury-card-footer mt-auto">
                    <span class="luxury-card-price">₹<?php echo number_format($service['price']); ?></span>
                    <div class="d-flex gap-2">
                      <a href="/service-details.php?id=<?php echo $service['id']; ?>" class="btn btn-sm btn-outline-dark px-3 py-2" style="border-radius: var(--border-radius-sm); font-size: 0.8rem;">Details</a>
                      <a href="/appointment.php?service=<?php echo $service['id']; ?>" class="btn btn-sm btn-gold px-3 py-2" style="border-radius: var(--border-radius-sm); font-size: 0.8rem;">Book</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      
      <!-- Category Panes -->
      <?php foreach ($categories as $cat): ?>
        <div class="tab-pane fade" id="cat-<?php echo $cat['id']; ?>-pane" role="tabpanel" aria-labelledby="cat-<?php echo $cat['id']; ?>-tab" tabindex="0">
          <div class="row g-4">
            <?php 
            $filtered_services = array_filter($services, fn($s) => $s['category_id'] == $cat['id']);
            if (empty($filtered_services)):
            ?>
              <div class="col-12 text-center py-5">
                <p class="text-muted">No services found in this category.</p>
              </div>
            <?php else: ?>
              <?php foreach ($filtered_services as $service): ?>
                <div class="col-lg-4 col-md-6">
                  <div class="luxury-card h-100 d-flex flex-column">
                    <div class="luxury-card-img-wrapper">
                      <img src="<?php echo get_image_url($service['image']); ?>" class="luxury-card-img" alt="<?php echo s($service['name']); ?>" loading="lazy">
                      <span class="luxury-card-badge"><?php echo s($cat['name']); ?></span>
                    </div>
                    <div class="luxury-card-content d-flex flex-column flex-grow-1">
                      <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="luxury-card-meta"><i class="fa-solid fa-star me-1 text-gold"></i><?php echo number_format($service['rating'], 1); ?></span>
                        <span class="luxury-card-duration"><i class="fa-regular fa-clock me-1"></i><?php echo $service['duration_mins']; ?> Mins</span>
                      </div>
                      <h3 class="luxury-card-title"><?php echo s($service['name']); ?></h3>
                      <p class="luxury-card-desc"><?php echo s($service['description']); ?></p>
                      
                      <div class="luxury-card-footer mt-auto">
                        <span class="luxury-card-price">₹<?php echo number_format($service['price']); ?></span>
                        <div class="d-flex gap-2">
                          <a href="/service-details.php?id=<?php echo $service['id']; ?>" class="btn btn-sm btn-outline-dark px-3 py-2" style="border-radius: var(--border-radius-sm); font-size: 0.8rem;">Details</a>
                          <a href="/appointment.php?service=<?php echo $service['id']; ?>" class="btn btn-sm btn-gold px-3 py-2" style="border-radius: var(--border-radius-sm); font-size: 0.8rem;">Book</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
