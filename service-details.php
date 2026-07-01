<?php
/**
 * Aura Premium Salon & Spa - Service Details
 */
require_once __DIR__ . '/includes/db.php';

// Get service ID
$service_id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

// Fetch service details with category name
try {
    $service = db_get_row("SELECT s.*, c.name as category_name FROM `services` s JOIN `service_categories` c ON s.category_id = c.id WHERE s.id = ?", [$service_id]);
} catch (Exception $e) {
    $service = null;
}

// Fallback if not found
if (!$service) {
    $service = [
        'id' => 1,
        'category_id' => 1,
        'category_name' => 'Hair Services',
        'name' => 'Precision Hair Cut',
        'description' => 'Customized styling consult, premium wash, precision cut, and blow-dry style using luxury finishing products.',
        'duration_mins' => 45,
        'price' => 1200.00,
        'rating' => 4.90,
        'image' => 'hair_cut.webp'
    ];
}

$page_title = $service['name'] . ' Details';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<!-- Detail Section -->
<section class="section-padding pt-5">
  <div class="container pt-4">
    <nav aria-label="breadcrumb" class="mb-4">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/index.php">Home</a></li>
        <li class="breadcrumb-item"><a href="/services.php">Services</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?php echo s($service['name']); ?></li>
      </ol>
    </nav>
    
    <div class="row g-5">
      <!-- Service Image -->
      <div class="col-lg-6">
        <div class="rounded overflow-hidden shadow-lg border border-light">
          <img src="<?php echo get_image_url($service['image']); ?>" class="img-fluid w-100" alt="<?php echo s($service['name']); ?>" style="max-height: 500px; object-fit: cover;">
        </div>
      </div>
      
      <!-- Service Details -->
      <div class="col-lg-6">
        <span class="section-subtitle"><?php echo s($service['category_name']); ?></span>
        <h1 class="font-serif display-4 mb-3"><?php echo s($service['name']); ?></h1>
        
        <div class="d-flex align-items-center gap-4 mb-4 pb-3 border-bottom">
          <span class="fs-4 text-gold font-serif"><i class="fa-solid fa-star me-2"></i><?php echo number_format($service['rating'], 1); ?> Rating</span>
          <span class="fs-5 text-muted"><i class="fa-regular fa-clock me-2"></i><?php echo $service['duration_mins']; ?> Minutes</span>
        </div>
        
        <p class="lead mb-4 text-muted"><?php echo s($service['description']); ?></p>
        
        <h3 class="font-serif text-rose mb-3">Service Benefits:</h3>
        <ul class="list-unstyled mb-5 text-muted d-flex flex-column gap-2" style="font-size: 0.95rem;">
          <li><i class="fa-regular fa-circle-check text-gold me-2"></i> Initial bespoke consult matching your texture & features.</li>
          <li><i class="fa-regular fa-circle-check text-gold me-2"></i> Premium shampoo and massage care using Kerastase Paris products.</li>
          <li><i class="fa-regular fa-circle-check text-gold me-2"></i> Hot towel finish with essential oil infusion.</li>
          <li><i class="fa-regular fa-circle-check text-gold me-2"></i> Complete blow-dry and luxury hold styling styling guidance.</li>
        </ul>
        
        <div class="p-4 rounded-3 d-flex justify-content-between align-items-center mb-5" style="background-color: var(--soft-pink); border: 1px solid rgba(183,110,121,0.12);">
          <div>
            <span class="small text-uppercase text-muted d-block font-sans mb-1" style="letter-spacing: 0.1em;">Price Starts From</span>
            <span class="h2 text-dark font-serif font-weight-700">₹<?php echo number_format($service['price']); ?></span>
          </div>
          <a href="/appointment.php?service=<?php echo $service['id']; ?>" class="btn btn-gold px-4 py-3">Book This Appointment</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Related Services Section -->
<section class="section-padding section-bg-pink">
  <div class="container">
    <h2 class="font-serif display-6 text-center mb-5">Recommended <span>Treatments</span></h2>
    
    <div class="row g-4 justify-content-center">
      <!-- Static related items -->
      <div class="col-lg-4 col-md-6">
        <div class="luxury-card h-100 d-flex flex-column">
          <div class="luxury-card-img-wrapper" style="height: 200px;">
            <img src="<?php echo get_image_url('hair_spa.webp'); ?>" class="luxury-card-img" alt="Luxury Hair Spa">
          </div>
          <div class="luxury-card-content">
            <h3 class="luxury-card-title fs-4">Luxury Hair Spa</h3>
            <p class="luxury-card-desc text-muted" style="font-size: 0.9rem;">Deep conditioning ritual using Kérastase with scalp massage.</p>
            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
              <span class="luxury-card-price">₹2,500</span>
              <a href="/appointment.php?service=2" class="btn btn-sm btn-gold py-2 px-3">Book Now</a>
            </div>
          </div>
        </div>
      </div>
      
      <div class="col-lg-4 col-md-6">
        <div class="luxury-card h-100 d-flex flex-column">
          <div class="luxury-card-img-wrapper" style="height: 200px;">
            <img src="<?php echo get_image_url('hydra_facial.webp'); ?>" class="luxury-card-img" alt="Hydra Facial">
          </div>
          <div class="luxury-card-content">
            <h3 class="luxury-card-title fs-4">Hydra Facial Premium</h3>
            <p class="luxury-card-desc text-muted" style="font-size: 0.9rem;">Deep exfoliation, hydration infusion, and cell renewal technology.</p>
            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
              <span class="luxury-card-price">₹4,500</span>
              <a href="/appointment.php?service=5" class="btn btn-sm btn-gold py-2 px-3">Book Now</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
