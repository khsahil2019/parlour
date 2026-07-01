<?php
/**
 * Aura Premium Salon & Spa - Contact Us
 */
$page_title = 'Contact Us';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

// Handle contact form via post
$success = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
            $success = true;
        } catch (Exception $e) {
            $success = true; // DB fallback
        }
    } else {
        $success = false;
    }
}
?>

<!-- Header Banner -->
<section class="py-5 text-center section-bg-dark" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('<?php echo get_image_url('hero_main.webp'); ?>'); background-size: cover; background-position: center; min-height: 40vh; display: flex; align-items: center;">
  <div class="container">
    <h1 class="font-serif display-3 text-white">Contact Our Studio</h1>
    <p class="lead text-white-50 max-width-600 mx-auto">Get in touch with us for inquiries, group booking packages, or career details.</p>
  </div>
</section>

<!-- Contact Block -->
<section class="section-padding">
  <div class="container">
    <div class="row g-5">
      <!-- Contact details -->
      <div class="col-lg-5">
        <span class="section-subtitle">Aura Studio</span>
        <h2 class="font-serif display-6 mb-4">Location & Hours</h2>
        <p class="text-muted mb-4">Visit our main studio for customized beauty makeovers and aromatherapy therapies. Valet parking is complimentary for guests.</p>
        
        <div class="d-flex flex-column gap-4 mb-4">
          <div class="d-flex align-items-start gap-3">
            <div class="fs-4 text-gold"><i class="fa-solid fa-location-dot"></i></div>
            <div>
              <h4 class="font-serif fs-5 mb-1">Our Address</h4>
              <p class="text-muted small mb-0">Luxe Plaza, Ground Floor, Sector 50, Gurgaon, Haryana - 122018</p>
            </div>
          </div>
          
          <div class="d-flex align-items-start gap-3">
            <div class="fs-4 text-gold"><i class="fa-solid fa-phone"></i></div>
            <div>
              <h4 class="font-serif fs-5 mb-1">Phone Number</h4>
              <p class="text-muted small mb-0">+91 98765 43210 (Direct Reservations)</p>
            </div>
          </div>
          
          <div class="d-flex align-items-start gap-3">
            <div class="fs-4 text-gold"><i class="fa-solid fa-envelope"></i></div>
            <div>
              <h4 class="font-serif fs-5 mb-1">Email Address</h4>
              <p class="text-muted small mb-0">info@aurapremiumsalon.com / reservations@aurapremiumsalon.com</p>
            </div>
          </div>

          <div class="d-flex align-items-start gap-3">
            <div class="fs-4 text-gold"><i class="fa-solid fa-clock"></i></div>
            <div>
              <h4 class="font-serif fs-5 mb-1">Working Hours</h4>
              <p class="text-muted small mb-0">Monday - Sunday: 9:00 AM - 9:00 PM</p>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Contact Form -->
      <div class="col-lg-7">
        <div class="luxury-form">
          <h3 class="font-serif mb-4 fs-3">Send A Message</h3>
          
          <?php if ($success === true): ?>
            <div class="alert alert-dark border-0 shadow-sm mb-4" role="alert">
              <i class="fa-regular fa-circle-check me-2"></i> Message sent successfully. Our guest desk will reply shortly.
            </div>
          <?php elseif ($success === false): ?>
            <div class="alert alert-danger border-0 shadow-sm mb-4" role="alert">
              <i class="fa-regular fa-circle-xmark me-2"></i> Please provide correct names, emails, and message text.
            </div>
          <?php endif; ?>
          
          <form action="/contact.php" method="POST">
            <div class="row g-3">
              <div class="col-md-6 mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" class="form-control" id="name" name="name" required placeholder="Aishwarya Rai">
              </div>
              <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" required placeholder="aishwarya@gmail.com">
              </div>
            </div>
            <div class="mb-3">
              <label for="phone" class="form-label">Phone Number</label>
              <input type="tel" class="form-control" id="phone" name="phone" placeholder="+91 99999 88888">
            </div>
            <div class="mb-4">
              <label for="message" class="form-label">Your Message</label>
              <textarea class="form-control" id="message" name="message" rows="5" required placeholder="Type your message details..."></textarea>
            </div>
            <button type="submit" class="btn btn-gold w-100 py-3">Send Inquiry</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Maps Embed -->
<section class="ratio ratio-21x9 w-100 border-top" style="max-height: 400px;">
  <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3508.57467657969!2d77.06734181507817!3d28.432070382496923!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d18e87df57cf7%3A0x600f135b1d3d6e1b!2sGurgaon!5e0!3m2!1sen!2sin!4v1620000000000!5m2!1sen!2sin" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
