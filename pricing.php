<?php
/**
 * Aura Premium Salon & Spa - Pricing List
 */
$page_title = 'Pricing Table';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

// Fetch categories and services with fallbacks
try {
    $categories = db_get_all("SELECT * FROM `service_categories` ORDER BY `id` ASC");
    $services = db_get_all("SELECT * FROM `services` ORDER BY `category_id` ASC, `name` ASC");
} catch (Exception $e) {
    $categories = [];
    $services = [];
}

// Fallback logic
if (empty($categories)) {
    $categories = [
        ['id' => 1, 'name' => 'Hair Services'],
        ['id' => 2, 'name' => 'Skin Care'],
        ['id' => 3, 'name' => 'Spa & Aromatherapy'],
        ['id' => 4, 'name' => 'Nail Care'],
        ['id' => 5, 'name' => 'Bridal & Party Makeup']
    ];
}
if (empty($services)) {
    $services = [
        ['id' => 1, 'category_id' => 1, 'name' => 'Precision Hair Cut', 'duration_mins' => 45, 'price' => 1200],
        ['id' => 2, 'category_id' => 1, 'name' => 'Luxury Hair Spa', 'duration_mins' => 60, 'price' => 2500],
        ['id' => 3, 'category_id' => 1, 'name' => 'Balayage Hair Color', 'duration_mins' => 180, 'price' => 7500],
        ['id' => 4, 'category_id' => 1, 'name' => 'Keratin Smoothing Treatment', 'duration_mins' => 150, 'price' => 6500],
        ['id' => 5, 'category_id' => 2, 'name' => 'Hydra Facial Premium', 'duration_mins' => 60, 'price' => 4500],
        ['id' => 6, 'category_id' => 2, 'name' => 'Gold Facial Treatment', 'duration_mins' => 75, 'price' => 3500],
        ['id' => 7, 'category_id' => 2, 'name' => 'Diamond Radiance Facial', 'duration_mins' => 75, 'price' => 4000],
        ['id' => 8, 'category_id' => 3, 'name' => 'Deep Tissue Aroma Massage', 'duration_mins' => 75, 'price' => 3200],
        ['id' => 9, 'category_id' => 3, 'name' => 'Swedish Relaxation Spa', 'duration_mins' => 60, 'price' => 2800],
        ['id' => 10, 'category_id' => 4, 'name' => 'Luxurious Manicure & Pedicure', 'duration_mins' => 90, 'price' => 1800],
        ['id' => 11, 'category_id' => 4, 'name' => 'Gel Nail Extensions', 'duration_mins' => 120, 'price' => 2500],
        ['id' => 12, 'category_id' => 5, 'name' => 'HD Bridal Makeup & Styling', 'duration_mins' => 240, 'price' => 15000],
        ['id' => 13, 'category_id' => 5, 'name' => 'Airbrush Party Makeup', 'duration_mins' => 120, 'price' => 8000]
    ];
}
?>

<!-- Header Banner -->
<section class="py-5 text-center section-bg-dark" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('<?php echo get_image_url('hero_main.webp'); ?>'); background-size: cover; background-position: center; min-height: 40vh; display: flex; align-items: center;">
  <div class="container">
    <h1 class="font-serif display-3 text-white">Treatment Pricing</h1>
    <p class="lead text-white-50 max-width-600 mx-auto">Explore transparent, premium rates for all our styling and spa therapies.</p>
  </div>
</section>

<!-- Pricing Tables -->
<section class="section-padding">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9">
        
        <?php foreach ($categories as $cat): ?>
          <div class="mb-5">
            <h3 class="font-serif fs-2 mb-4 pb-2 text-rose border-bottom d-flex justify-content-between align-items-end">
              <span><?php echo s($cat['name']); ?></span>
              <span class="fs-6 font-sans text-uppercase text-muted tracking-wide" style="font-weight: 500;">Rate List</span>
            </h3>
            
            <div class="table-responsive rounded shadow-sm bg-white">
              <table class="table table-hover table-luxury align-middle mb-0">
                <thead>
                  <tr class="bg-light">
                    <th>Service Name</th>
                    <th class="text-center">Duration</th>
                    <th class="text-end">Price (INR)</th>
                    <th class="text-center">Booking</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                  $cat_services = array_filter($services, fn($s) => $s['category_id'] == $cat['id']);
                  foreach ($cat_services as $service): 
                  ?>
                    <tr>
                      <td style="font-weight: 500;" class="font-serif fs-5"><?php echo s($service['name']); ?></td>
                      <td class="text-center text-muted"><?php echo $service['duration_mins']; ?> mins</td>
                      <td class="text-end font-serif font-weight-700">₹<?php echo number_format($service['price']); ?></td>
                      <td class="text-center">
                        <a href="/appointment.php?service=<?php echo $service['id']; ?>" class="btn btn-sm btn-gold px-3 py-1 font-sans fs-8">Book</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        <?php endforeach; ?>
        
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
