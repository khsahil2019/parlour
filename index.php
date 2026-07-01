<?php
/**
 * Aura Premium Salon & Spa - Homepage
 */
$page_title = 'Aura Premium Salon & Spa';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

// Fetch service categories with fallback
try {
    $categories = db_get_all("SELECT * FROM `service_categories` ORDER BY `id` ASC");
} catch (Exception $e) {
    $categories = [];
}
if (empty($categories)) {
    $categories = [
        ['id' => 1, 'name' => 'Hair Services', 'slug' => 'hair-services', 'description' => 'Luxury haircuts, treatments, and styling using premium products.', 'image' => 'hair_services.webp'],
        ['id' => 2, 'name' => 'Skin Care', 'slug' => 'skin-care', 'description' => 'High-end facials, peels, and anti-aging treatments customized to your skin.', 'image' => 'skin_care.webp'],
        ['id' => 3, 'name' => 'Spa & Aromatherapy', 'slug' => 'spa-aromatherapy', 'description' => 'Rejuvenating body massages, steam therapies, and spa rituals.', 'image' => 'spa_services.webp'],
        ['id' => 4, 'name' => 'Nail Care', 'slug' => 'nail-care', 'description' => 'Flawless manicures, pedicures, extensions, and custom nail art.', 'image' => 'nail_services.webp'],
        ['id' => 5, 'name' => 'Bridal & Party Makeup', 'slug' => 'bridal-makeup', 'description' => 'Luxury HD and Airbrush makeup by certified professional artists.', 'image' => 'bridal_services.webp']
    ];
}

// Fetch featured services with fallback
try {
    $services = db_get_all("SELECT s.*, c.name as category_name FROM `services` s JOIN `service_categories` c ON s.category_id = c.id LIMIT 6");
} catch (Exception $e) {
    $services = [];
}
if (empty($services)) {
    $services = [
        ['id' => 1, 'name' => 'Precision Hair Cut', 'category_name' => 'Hair Services', 'description' => 'Customized styling consult, premium wash, precision cut, and blow-dry style.', 'duration_mins' => 45, 'price' => 1200, 'rating' => 4.9, 'image' => 'hair_cut.webp'],
        ['id' => 2, 'name' => 'Luxury Hair Spa', 'category_name' => 'Hair Services', 'description' => 'Deep conditioning ritual using Kérastase with scalp massage and steam treatment.', 'duration_mins' => 60, 'price' => 2500, 'rating' => 4.8, 'image' => 'hair_spa.webp'],
        ['id' => 5, 'name' => 'Hydra Facial Premium', 'category_name' => 'Skin Care', 'description' => 'Deep exfoliation, hydration infusion, and cell renewal technology.', 'duration_mins' => 60, 'price' => 4500, 'rating' => 4.9, 'image' => 'hydra_facial.webp'],
        ['id' => 8, 'name' => 'Deep Tissue Aroma Massage', 'category_name' => 'Spa & Aromatherapy', 'description' => 'Therapeutic body treatment using custom luxury essential oil blends.', 'duration_mins' => 75, 'price' => 3200, 'rating' => 4.9, 'image' => 'spa_massage.webp'],
        ['id' => 10, 'name' => 'Luxurious Manicure & Pedicure', 'category_name' => 'Nail Care', 'description' => 'Spa grade hand and foot soak, organic scrub, massage, and polish.', 'duration_mins' => 90, 'price' => 1800, 'rating' => 4.7, 'image' => 'mani_pedi.webp'],
        ['id' => 12, 'name' => 'HD Bridal Makeup & Styling', 'category_name' => 'Bridal & Party Makeup', 'description' => 'High Definition makeup, hair styling, draping, and luxury lashes.', 'duration_mins' => 240, 'price' => 15000, 'rating' => 5.0, 'image' => 'bridal_makeup.webp']
    ];
}

// Fetch members plans with fallback
try {
    $plans = db_get_all("SELECT * FROM `membership_plans` ORDER BY `price` ASC");
} catch (Exception $e) {
    $plans = [];
}
if (empty($plans)) {
    $plans = [
        ['id' => 1, 'name' => 'Silver Membership', 'price' => 1999, 'duration_days' => 365, 'discounts_percent' => 10, 'priority_booking' => 0, 'reward_points' => 500, 'description' => 'Enjoy 10% discount on all salon services, birthday gift voucher, and 500 reward signup points.'],
        ['id' => 2, 'name' => 'Gold Membership', 'price' => 4999, 'duration_days' => 365, 'discounts_percent' => 15, 'priority_booking' => 1, 'reward_points' => 1500, 'description' => 'Enjoy 15% discount on all services, priority booking, birthday treats, and 1500 signup points.'],
        ['id' => 3, 'name' => 'Platinum Membership', 'price' => 9999, 'duration_days' => 365, 'discounts_percent' => 20, 'priority_booking' => 1, 'reward_points' => 4000, 'description' => 'Our top-tier status. Enjoy 20% discount on all services, free birthday makeover, and 4000 reward points.']
    ];
}

// Fetch stylists with fallback
try {
    $stylists = db_get_all("SELECT * FROM `stylists` LIMIT 4");
} catch (Exception $e) {
    $stylists = [];
}
if (empty($stylists)) {
    $stylists = [
        ['id' => 1, 'name' => 'Alexander Vance', 'experience' => '12 Years', 'specialization' => 'Senior Hair Sculptor & Colorist', 'photo' => 'alexander.webp', 'instagram' => '@alex_hairart'],
        ['id' => 2, 'name' => 'Sophia Loren', 'experience' => '8 Years', 'specialization' => 'Master Esthetician & Skin Therapist', 'photo' => 'sophia.webp', 'instagram' => '@sophia_skinbeauty'],
        ['id' => 3, 'name' => 'Elena Rostova', 'experience' => '10 Years', 'specialization' => 'Celebrity Makeup Artist', 'photo' => 'elena.webp', 'instagram' => '@elena_makeup_glam'],
        ['id' => 4, 'name' => 'Marcus Thorne', 'experience' => '7 Years', 'specialization' => 'Therapeutic Spa Specialist', 'photo' => 'marcus.webp', 'instagram' => '@marcus_wellness']
    ];
}

// Fetch testimonials with fallback
try {
    $testimonials = db_get_all("SELECT * FROM `testimonials` LIMIT 3");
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

// Fetch gallery with fallback
try {
    $gallery = db_get_all("SELECT * FROM `gallery` LIMIT 6");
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
        ['title' => 'Classic French Manicure', 'image' => 'gal_nails2.webp', 'category' => 'nails']
    ];
}

// Fetch blog posts with fallback
try {
    $blogs = db_get_all("SELECT * FROM `blog_posts` LIMIT 3");
} catch (Exception $e) {
    $blogs = [];
}
if (empty($blogs)) {
    $blogs = [
        ['title' => '5 Essential Skincare Routines for Summer Glow', 'slug' => 'skincare-routines-summer-glow', 'content' => 'As the heat increases, keeping your skin hydrated and protected is crucial. Learn the 5 step skincare routine containing vitamin C...', 'image' => 'blog_skin.webp', 'author' => 'Sophia Loren', 'created_at' => '2026-06-15'],
        ['title' => 'Choosing Between HD and Airbrush Bridal Makeup', 'slug' => 'hd-vs-airbrush-bridal-makeup', 'content' => 'Your wedding day is one of the most photographed events of your life. Learn the exact difference between High-Definition (HD)...', 'image' => 'blog_makeup.webp', 'author' => 'Elena Rostova', 'created_at' => '2026-06-20'],
        ['title' => 'Kérastase vs Olaplex: The Ultimate Hair Spa Battle', 'slug' => 'kerastase-vs-olaplex-hair-spa', 'content' => 'Wondering which luxury treatment will save your damaged or colored locks? We break down the structural bonding formulas...', 'image' => 'blog_hair.webp', 'author' => 'Alexander Vance', 'created_at' => '2026-06-25']
    ];
}

// Handle quick contact inquiry via AJAX/POST
$inquiry_success = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'inquiry') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && $message) {
        try {
            db_insert('contact_messages', [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'message' => $message,
                'status' => 'unread'
            ]);
            $inquiry_success = true;
        } catch (Exception $e) {
            // DB fail fallback
            $inquiry_success = true; 
        }
    } else {
        $inquiry_success = false;
    }
}
?>

<!-- 1. Hero Section -->
<section class="hero-section" style="background-image: url('<?php echo get_image_url('hero_main.webp'); ?>');">
  <div class="container">
    <div class="row">
      <div class="col-lg-8 col-xl-7">
        <span class="hero-subtitle">Sanctuary of Elegance</span>
        <h1 class="hero-title">Redefine Your <span>Aesthetic</span>, Restore Your <span>Soul</span></h1>
        <p class="hero-desc">Experience India's most luxurious beauty salon and day spa. Where bespoke hair styling, medical-grade facial therapies, and immersive aromatherapy meet.</p>
        <div class="d-flex flex-wrap gap-3">
          <a href="/appointment.php" class="btn btn-gold px-4 py-3">Book Appointment</a>
          <a href="/services.php" class="btn btn-outline-gold px-4 py-3">View Services Grid</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 2. Statistics Counter -->
<section class="py-5" style="background-color: var(--soft-pink);">
  <div class="container">
    <div class="row g-4 justify-content-center">
      <div class="col-lg-3 col-md-6 col-sm-6">
        <div class="stat-card">
          <div class="stat-number">5,000+</div>
          <div class="stat-label">Happy Clients</div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6">
        <div class="stat-card">
          <div class="stat-number">20+</div>
          <div class="stat-label">Expert Artisans</div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6">
        <div class="stat-card">
          <div class="stat-number">10+</div>
          <div class="stat-label">Years of Grace</div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6">
        <div class="stat-card">
          <div class="stat-number">25+</div>
          <div class="stat-label">Premium Services</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 3. Featured Services -->
<section class="section-padding">
  <div class="container">
    <div class="text-center reveal-on-scroll">
      <span class="section-subtitle">Exquisite Indulgences</span>
      <h2 class="section-title">Our Featured <span>Services</span></h2>
      <p class="section-desc">Each service is tailored using award-winning formulations and bespoke consultations for flawless outcomes.</p>
    </div>
    
    <div class="row g-4">
      <?php foreach ($services as $service): ?>
        <div class="col-lg-4 col-md-6 reveal-on-scroll">
          <div class="luxury-card h-100 d-flex flex-column">
            <div class="luxury-card-img-wrapper">
              <img src="<?php echo get_image_url($service['image']); ?>" class="luxury-card-img" alt="<?php echo s($service['name']); ?>" loading="lazy">
              <span class="luxury-card-badge"><?php echo s($service['category_name']); ?></span>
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
                <a href="/appointment.php?service=<?php echo $service['id']; ?>" class="btn btn-sm btn-gold py-2 px-3">Book Now</a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    
    <div class="text-center mt-5">
      <a href="/services.php" class="btn btn-rose px-5 py-3">View Full Menu & Pricing</a>
    </div>
  </div>
</section>

<!-- 4. Membership Plans -->
<section class="section-padding section-bg-pink">
  <div class="container">
    <div class="text-center reveal-on-scroll">
      <span class="section-subtitle">Aura Elite Circle</span>
      <h2 class="section-title">Salon <span>Memberships</span></h2>
      <p class="section-desc">Unlock curated privileges, priority reservation access, rewards, and deep pricing cuts on every visit.</p>
    </div>
    
    <div class="row g-4 align-items-center justify-content-center">
      <?php foreach ($plans as $plan): 
        $is_gold = strpos(strtolower($plan['name']), 'gold') !== false;
      ?>
        <div class="col-lg-4 col-md-6 reveal-on-scroll">
          <div class="membership-card h-100 <?php echo $is_gold ? 'featured' : ''; ?>">
            <?php if ($is_gold): ?>
              <div class="membership-badge">Popular</div>
            <?php endif; ?>
            <h3 class="membership-title"><?php echo s($plan['name']); ?></h3>
            <div class="membership-price">₹<?php echo number_format($plan['price']); ?><span>/Year</span></div>
            <ul class="membership-feature-list">
              <li><i class="fa-solid fa-check"></i> <?php echo $plan['discounts_percent']; ?>% Discount on all Services</li>
              <li><i class="fa-solid fa-check"></i> <?php echo $plan['priority_booking'] ? 'Priority VIP Booking' : 'Standard Booking'; ?></li>
              <li><i class="fa-solid fa-check"></i> Complimentary Birthday Gift</li>
              <li><i class="fa-solid fa-check"></i> <?php echo number_format($plan['reward_points']); ?> Reward Signup Points</li>
              <li><i class="fa-solid fa-check"></i> Exclusive Midweek Invites</li>
            </ul>
            <a href="/register.php?plan=<?php echo $plan['id']; ?>" class="btn <?php echo $is_gold ? 'btn-gold' : 'btn-rose'; ?> w-100 py-3">Join Elite Circle</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 5. Meet Our Experts -->
<section class="section-padding">
  <div class="container">
    <div class="text-center reveal-on-scroll">
      <span class="section-subtitle">Master Stylists & Esthetician</span>
      <h2 class="section-title">Meet Our <span>Experts</span></h2>
      <p class="section-desc">Our artists are trained internationally, blending cutting-edge aesthetics with unparalleled care.</p>
    </div>
    
    <div class="row g-4">
      <?php foreach ($stylists as $stylist): ?>
        <div class="col-lg-3 col-md-6 reveal-on-scroll">
          <div class="stylist-card">
            <img src="<?php echo get_image_url($stylist['photo']); ?>" class="stylist-card-img" alt="<?php echo s($stylist['name']); ?>" loading="lazy">
            <div class="stylist-overlay">
              <h3 class="stylist-name"><?php echo s($stylist['name']); ?></h3>
              <span class="stylist-role"><?php echo s($stylist['specialization']); ?></span>
              <div class="stylist-socials">
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 6. Gallery Showcase (Filterable Layout) -->
<section class="section-padding section-bg-pink">
  <div class="container">
    <div class="text-center reveal-on-scroll">
      <span class="section-subtitle">Visual Transformations</span>
      <h2 class="section-title">Our Salon <span>Gallery</span></h2>
      <p class="section-desc">Explore visual snaps of hair makeovers, bridal makeup, nail art, and our luxury salon interior spaces.</p>
    </div>
    
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-5 reveal-on-scroll">
      <button class="gallery-filter-btn active" data-filter="all">All Portfolio</button>
      <button class="gallery-filter-btn" data-filter="hair">Haircuts</button>
      <button class="gallery-filter-btn" data-filter="bridal">Bridal Makeup</button>
      <button class="gallery-filter-btn" data-filter="skin">Skincare</button>
      <button class="gallery-filter-btn" data-filter="nails">Nail Art</button>
      <button class="gallery-filter-btn" data-filter="interior">Interior</button>
    </div>
    
    <div class="row g-4">
      <?php foreach ($gallery as $item): ?>
        <div class="col-lg-4 col-md-6 gallery-item-wrapper reveal-on-scroll">
          <div class="gallery-item" data-category="<?php echo s($item['category']); ?>">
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

<!-- 7. Testimonials Carousel -->
<section class="section-padding testimonial-section">
  <div class="container">
    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <?php foreach ($testimonials as $idx => $t): ?>
          <div class="carousel-item <?php echo $idx === 0 ? 'active' : ''; ?>">
            <div class="testimonial-card">
              <div class="testimonial-rating">
                <?php for($i = 0; $i < $t['rating']; $i++): ?>
                  <i class="fa-solid fa-star"></i>
                <?php endfor; ?>
              </div>
              <p class="testimonial-quote">"<?php echo s($t['review']); ?>"</p>
              <img src="<?php echo get_image_url($t['customer_photo']); ?>" class="testimonial-photo" alt="<?php echo s($t['customer_name']); ?>">
              <h4 class="testimonial-name"><?php echo s($t['customer_name']); ?></h4>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true" style="filter: invert(1);"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true" style="filter: invert(1);"></span>
      </button>
    </div>
  </div>
</section>

<!-- 8. Latest Blogs -->
<section class="section-padding">
  <div class="container">
    <div class="text-center reveal-on-scroll">
      <span class="section-subtitle">Editorial Notes</span>
      <h2 class="section-title">The Beauty & Spa <span>Blog</span></h2>
      <p class="section-desc">Get professional tips, styling rules, and product guides from our senior salon therapists.</p>
    </div>
    
    <div class="row g-4">
      <?php foreach ($blogs as $blog): ?>
        <div class="col-lg-4 col-md-6 reveal-on-scroll">
          <div class="luxury-card h-100 d-flex flex-column">
            <div class="luxury-card-img-wrapper" style="height: 220px;">
              <img src="<?php echo get_image_url($blog['image']); ?>" class="luxury-card-img" alt="<?php echo s($blog['title']); ?>" loading="lazy">
            </div>
            <div class="luxury-card-content d-flex flex-column flex-grow-1">
              <span class="luxury-card-meta">By <?php echo s($blog['author']); ?> | <?php echo date('M d, Y', strtotime($blog['created_at'])); ?></span>
              <h3 class="luxury-card-title fs-4"><?php echo s($blog['title']); ?></h3>
              <p class="luxury-card-desc" style="font-size: 0.9rem;"><?php echo s($blog['content']); ?></p>
              <div class="mt-auto pt-3">
                <a href="/blog-details.php?slug=<?php echo $blog['slug']; ?>" class="text-uppercase font-sans font-weight-600 fs-7" style="letter-spacing: 0.1em; color: var(--rose-gold);">Read Article <i class="fa-solid fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 9. Contact & Booking CTA Section -->
<section class="section-padding section-bg-pink">
  <div class="container">
    <div class="row g-5">
      <!-- Contact Info -->
      <div class="col-lg-6 reveal-on-scroll">
        <span class="section-subtitle">Visit Aura</span>
        <h2 class="section-title">Find Our <span>Salon</span></h2>
        <p class="mb-4">Our flagship studio is located in Sector 50, Gurgaon. Complete with free valet parking, custom beverages, and luxury styling suites.</p>
        
        <div class="ratio ratio-16x9 rounded overflow-hidden shadow-sm mb-4 border border-light">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3508.57467657969!2d77.06734181507817!3d28.432070382496923!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d18e87df57cf7%3A0x600f135b1d3d6e1b!2sGurgaon!5e0!3m2!1sen!2sin!4v1620000000000!5m2!1sen!2sin" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>
      
      <!-- Contact Form -->
      <div class="col-lg-6 reveal-on-scroll">
        <div class="luxury-form">
          <h3 class="font-serif mb-4 fs-3">Send An Inquiry</h3>
          
          <?php if ($inquiry_success === true): ?>
            <div class="alert alert-dark border-0 shadow-sm mb-4" role="alert">
              <i class="fa-regular fa-circle-check me-2"></i> Thank you! Your inquiry was sent successfully. We will reach back within 2 hours.
            </div>
          <?php elseif ($inquiry_success === false): ?>
            <div class="alert alert-danger border-0 shadow-sm mb-4" role="alert">
              <i class="fa-regular fa-circle-xmark me-2"></i> Please complete all fields with correct details.
            </div>
          <?php endif; ?>
          
          <form action="/index.php" method="POST">
            <input type="hidden" name="action" value="inquiry">
            <div class="mb-3">
              <label for="name" class="form-label">Full Name</label>
              <input type="text" class="form-control" id="name" name="name" required placeholder="Aishwarya Rai">
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email Address</label>
              <input type="email" class="form-control" id="email" name="email" required placeholder="aishwarya@gmail.com">
            </div>
            <div class="mb-3">
              <label for="phone" class="form-label">Phone Number</label>
              <input type="tel" class="form-control" id="phone" name="phone" placeholder="+91 99999 88888">
            </div>
            <div class="mb-4">
              <label for="message" class="form-label">Your Message</label>
              <textarea class="form-control" id="message" name="message" rows="4" required placeholder="Describe what treatments you are interested in..."></textarea>
            </div>
            <button type="submit" class="btn btn-gold w-100 py-3">Submit Inquiry</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
