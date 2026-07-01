<?php
/**
 * Aura Premium Salon & Spa - Products Showcase
 */
$page_title = 'Our Beauty Products';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

// Fetch products with fallback
try {
    $products = db_get_all("SELECT * FROM `products` ORDER BY `id` ASC");
} catch (Exception $e) {
    $products = [];
}
if (empty($products)) {
    $products = [
        ['name' => 'Kérastase Nutritive Shampoo', 'description' => 'High-nourishing shampoo for dry, sensitized hair.', 'price' => 2800.00, 'image' => 'prod_shampoo.webp', 'rating' => 4.90, 'stock' => 15],
        ['name' => 'L\'Oreal Professionnel Hair Mask', 'description' => 'Deep repairing cream masque for damaged hair.', 'price' => 1200.00, 'image' => 'prod_mask.webp', 'rating' => 4.80, 'stock' => 20],
        ['name' => 'Luxury Argan Nourishing Oil', 'description' => 'Premium pure organic argan oil elixir for hair and skin shine.', 'price' => 2200.00, 'image' => 'prod_oil.webp', 'rating' => 4.95, 'stock' => 10],
        ['name' => 'Hydrating Vitamin C Glow Serum', 'description' => 'High concentration skin brightening antioxidant serum.', 'price' => 1800.00, 'image' => 'prod_serum.webp', 'rating' => 4.70, 'stock' => 25]
    ];
}
?>

<!-- Header Banner -->
<section class="py-5 text-center section-bg-dark" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('<?php echo get_image_url('hero_main.webp'); ?>'); background-size: cover; background-position: center; min-height: 40vh; display: flex; align-items: center;">
  <div class="container">
    <h1 class="font-serif display-3 text-white">Bespoke Beauty Products</h1>
    <p class="lead text-white-50 max-width-600 mx-auto">Purchase premium formulations used by our stylists for at-home care.</p>
  </div>
</section>

<!-- Products Grid -->
<section class="section-padding">
  <div class="container">
    <div class="row g-4">
      <?php foreach ($products as $prod): ?>
        <div class="col-lg-3 col-md-6">
          <div class="luxury-card h-100 d-flex flex-column">
            <div class="luxury-card-img-wrapper" style="height: 220px; background-color: #fff; display: flex; align-items: center; justify-content: center;">
              <img src="<?php echo get_image_url($prod['image']); ?>" class="luxury-card-img object-fit-contain p-3" alt="<?php echo s($prod['name']); ?>">
            </div>
            <div class="luxury-card-content d-flex flex-column flex-grow-1">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="luxury-card-meta"><i class="fa-solid fa-star me-1 text-gold"></i><?php echo number_format($prod['rating'], 1); ?></span>
                <span class="small text-muted"><?php echo $prod['stock'] > 0 ? 'In Stock' : 'Out of Stock'; ?></span>
              </div>
              <h3 class="luxury-card-title fs-5 mb-2"><?php echo s($prod['name']); ?></h3>
              <p class="luxury-card-desc text-muted small mb-4" style="line-height: 1.5;"><?php echo s($prod['description']); ?></p>
              
              <div class="luxury-card-footer mt-auto pt-3">
                <span class="luxury-card-price">₹<?php echo number_format($prod['price']); ?></span>
                <button class="btn btn-sm btn-gold py-2 px-3" onclick="showToast('Shopping Cart', 'Added <?php echo s(addslashes($prod['name'])); ?> to your list. Buy on your next salon visit!');">Add to List</button>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
