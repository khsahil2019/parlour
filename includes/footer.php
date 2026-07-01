<?php
/**
 * Aura Premium Salon & Spa - Common Footer
 */
require_once __DIR__ . '/db.php';

// Fetch settings
$email = db_get_val("SELECT `setting_value` FROM `website_settings` WHERE `setting_key` = 'contact_email'") ?? 'info@aurapremiumsalon.com';
$phone = db_get_val("SELECT `setting_value` FROM `website_settings` WHERE `setting_key` = 'contact_phone'") ?? '+91 98765 43210';
$address = db_get_val("SELECT `setting_value` FROM `website_settings` WHERE `setting_key` = 'address'") ?? 'Gurgaon, India';
$hours = db_get_val("SELECT `setting_value` FROM `website_settings` WHERE `setting_key` = 'business_hours'") ?? 'Mon - Sun: 9 AM - 9 PM';
?>
<footer class="section-bg-dark pt-5 pb-3">
  <div class="container pt-4">
    <div class="row g-4 mb-5">
      <!-- About / Brand Column -->
      <div class="col-lg-4 col-md-6">
        <h3 class="font-serif text-white mb-4 fs-2">AURA<span>SALON</span></h3>
        <p class="text-white-50 mb-4 pe-lg-4" style="font-size: 0.95rem;">
          A sanctuary of elegance, craft, and premium relaxation. We deliver global beauty standards, utilizing the finest products and master artisans to redefine your aesthetic.
        </p>
        <div class="d-flex gap-3">
          <a href="#" class="btn btn-outline-light btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;"><i class="fa-brands fa-instagram"></i></a>
          <a href="#" class="btn btn-outline-light btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#" class="btn btn-outline-light btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;"><i class="fa-brands fa-x-twitter"></i></a>
          <a href="#" class="btn btn-outline-light btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;"><i class="fa-brands fa-pinterest-p"></i></a>
        </div>
      </div>
      
      <!-- Quick Links Column -->
      <div class="col-lg-2 col-md-6">
        <h4 class="text-white font-sans text-uppercase fs-6 mb-4" style="letter-spacing: 0.1em;">Explore</h4>
        <ul class="list-unstyled d-flex flex-column gap-2" style="font-size: 0.95rem;">
          <li><a href="/about.php" class="text-white-50 hover-gold">About Our Salon</a></li>
          <li><a href="/services.php" class="text-white-50 hover-gold">Services Grid</a></li>
          <li><a href="/pricing.php" class="text-white-50 hover-gold">Pricing List</a></li>
          <li><a href="/memberships.php" class="text-white-50 hover-gold">Membership Perks</a></li>
          <li><a href="/gallery.php" class="text-white-50 hover-gold">Photo Gallery</a></li>
          <li><a href="/blog.php" class="text-white-50 hover-gold">Beauty Blog</a></li>
        </ul>
      </div>

      <!-- Quick Info / Hours Column -->
      <div class="col-lg-3 col-md-6">
        <h4 class="text-white font-sans text-uppercase fs-6 mb-4" style="letter-spacing: 0.1em;">Hours & Contact</h4>
        <ul class="list-unstyled d-flex flex-column gap-3 text-white-50" style="font-size: 0.95rem;">
          <li class="d-flex align-items-start gap-2">
            <i class="fa-solid fa-clock mt-1 text-gold"></i>
            <span><?php echo s($hours); ?></span>
          </li>
          <li class="d-flex align-items-start gap-2">
            <i class="fa-solid fa-location-dot mt-1 text-gold"></i>
            <span><?php echo s($address); ?></span>
          </li>
          <li class="d-flex align-items-start gap-2">
            <i class="fa-solid fa-phone mt-1 text-gold"></i>
            <span><?php echo s($phone); ?></span>
          </li>
          <li class="d-flex align-items-start gap-2">
            <i class="fa-solid fa-envelope mt-1 text-gold"></i>
            <span><?php echo s($email); ?></span>
          </li>
        </ul>
      </div>

      <!-- Newsletter Column -->
      <div class="col-lg-3 col-md-6">
        <h4 class="text-white font-sans text-uppercase fs-6 mb-4" style="letter-spacing: 0.1em;">Newsletter</h4>
        <p class="text-white-50 mb-3" style="font-size: 0.9rem;">
          Subscribe to receive luxury beauty updates and exclusive mid-week offers.
        </p>
        <form class="newsletter-form" onsubmit="event.preventDefault(); showToast('Newsletter', 'Thank you for subscribing to Aura Newsletter!'); this.reset();">
          <div class="input-group">
            <input type="email" class="form-control bg-transparent text-white border-secondary" placeholder="Your Email" required style="font-size: 0.85rem;">
            <button class="btn btn-gold px-3" type="submit"><i class="fa-solid fa-paper-plane text-dark"></i></button>
          </div>
        </form>
      </div>
    </div>
    
    <hr class="border-secondary opacity-25">
    
    <!-- Footer Bottom -->
    <div class="row align-items-center py-3">
      <div class="col-md-6 text-center text-md-start">
        <p class="text-white-50 mb-0" style="font-size: 0.85rem;">
          &copy; <?php echo date('Y'); ?> Aura Premium Salon & Spa. All Rights Reserved.
        </p>
      </div>
      <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
        <ul class="list-inline mb-0" style="font-size: 0.85rem;">
          <li class="list-inline-item"><a href="/faq.php" class="text-white-50">FAQs</a></li>
          <li class="list-inline-item ms-3"><a href="#" class="text-white-50">Privacy Policy</a></li>
          <li class="list-inline-item ms-3"><a href="#" class="text-white-50">Terms & Conditions</a></li>
        </ul>
      </div>
    </div>
  </div>
</footer>

<!-- Lightbox Modal for Gallery Images -->
<div id="lightbox-modal" class="lightbox-modal">
  <div class="lightbox-content">
    <button id="lightbox-close" class="lightbox-close">&times;</button>
    <img id="lightbox-img" src="" alt="Gallery Image">
    <div id="lightbox-caption" class="lightbox-caption"></div>
  </div>
</div>

<!-- Bootstrap 5 Bundle JS with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom Script -->
<script src="/assets/js/script.js"></script>
</body>
</html>
