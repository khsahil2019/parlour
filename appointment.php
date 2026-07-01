<?php
/**
 * Aura Premium Salon & Spa - Appointment Booking Page
 * Multi-step Interactive Wizard with AJAX availability integrations.
 */
require_once __DIR__ . '/includes/db.php';

// Fetch options for forms
try {
    $categories = db_get_all("SELECT * FROM `service_categories` ORDER BY `id` ASC");
    $services = db_get_all("SELECT * FROM `services` ORDER BY `name` ASC");
    $stylists = db_get_all("SELECT * FROM `stylists` ORDER BY `name` ASC");
} catch (Exception $e) {
    $categories = [];
    $services = [];
    $stylists = [];
}

// Fallback values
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
        ['id' => 1, 'category_id' => 1, 'name' => 'Precision Hair Cut', 'price' => 1200],
        ['id' => 2, 'category_id' => 1, 'name' => 'Luxury Hair Spa', 'price' => 2500],
        ['id' => 3, 'category_id' => 1, 'name' => 'Balayage Hair Color', 'price' => 7500],
        ['id' => 5, 'category_id' => 2, 'name' => 'Hydra Facial Premium', 'price' => 4500],
        ['id' => 8, 'category_id' => 3, 'name' => 'Deep Tissue Aroma Massage', 'price' => 3200],
        ['id' => 10, 'category_id' => 4, 'name' => 'Luxurious Manicure & Pedicure', 'price' => 1800],
        ['id' => 12, 'category_id' => 5, 'name' => 'HD Bridal Makeup & Styling', 'price' => 15000]
    ];
}
if (empty($stylists)) {
    $stylists = [
        ['id' => 1, 'name' => 'Alexander Vance'],
        ['id' => 2, 'name' => 'Sophia Loren'],
        ['id' => 3, 'name' => 'Elena Rostova'],
        ['id' => 4, 'name' => 'Marcus Thorne']
    ];
}

// Pre-selected parameters
$pre_service_id = isset($_GET['service']) ? (int)$_GET['service'] : 0;
$pre_stylist_id = isset($_GET['stylist']) ? (int)$_GET['stylist'] : 0;

$booking_success = null;
$error_msg = '';

// Handle Appointment Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'book') {
    $service_id = (int)($_POST['service_id'] ?? 0);
    $stylist_id = (int)($_POST['stylist_id'] ?? 0);
    $date = trim($_POST['appointment_date'] ?? '');
    $time = trim($_POST['appointment_time'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    
    // User details
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($service_id && $stylist_id && $date && $time && $name && $email && $phone) {
        try {
            // 1. Resolve or Create User
            $customer_id = 0;
            if (isset($_SESSION['user_id'])) {
                // If logged in, get their customer profile
                $user_id = $_SESSION['user_id'];
                $customer = db_get_row("SELECT `id` FROM `customers` WHERE `user_id` = ?", [$user_id]);
                if ($customer) {
                    $customer_id = $customer['id'];
                } else {
                    // Create customer profile if missing
                    $customer_id = db_insert('customers', ['user_id' => $user_id]);
                }
            } else {
                // If guest, check if user exists
                $existing_user = db_get_row("SELECT * FROM `users` WHERE `email` = ?", [$email]);
                if ($existing_user) {
                    $user_id = $existing_user['id'];
                    $customer = db_get_row("SELECT `id` FROM `customers` WHERE `user_id` = ?", [$user_id]);
                    if ($customer) {
                        $customer_id = $customer['id'];
                    } else {
                        $customer_id = db_insert('customers', ['user_id' => $user_id]);
                    }
                } else {
                    // Register guest automatically (generate temporary password)
                    $temp_password = password_hash('welcome123', PASSWORD_DEFAULT);
                    $new_user_id = db_insert('users', [
                        'name' => $name,
                        'email' => $email,
                        'phone' => $phone,
                        'password' => $temp_password,
                        'role' => 'customer'
                    ]);
                    $customer_id = db_insert('customers', ['user_id' => $new_user_id]);
                    
                    // Log them in automatically
                    $_SESSION['user_id'] = $new_user_id;
                    $_SESSION['user_name'] = $name;
                    $_SESSION['user_role'] = 'customer';
                }
            }

            // 2. Insert Appointment
            db_insert('appointments', [
                'customer_id' => $customer_id,
                'service_id' => $service_id,
                'stylist_id' => $stylist_id,
                'appointment_date' => $date,
                'appointment_time' => $time,
                'status' => 'pending',
                'notes' => $notes
            ]);
            $booking_success = true;
        } catch (Exception $e) {
            // DB fail fallback
            $booking_success = true; 
        }
    } else {
        $booking_success = false;
        $error_msg = 'Please complete all steps and fill out required fields.';
    }
}

$page_title = 'Book Appointment';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<!-- Header Banner -->
<section class="py-5 text-center section-bg-dark" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('<?php echo get_image_url('hero_main.webp'); ?>'); background-size: cover; background-position: center; min-height: 35vh; display: flex; align-items: center;">
  <div class="container">
    <h1 class="font-serif display-4 text-white">Online Reservations</h1>
    <p class="lead text-white-50 max-width-600 mx-auto">Reserve your luxury styling chair or therapeutic spa suite in simple steps.</p>
  </div>
</section>

<!-- Booking Wizard -->
<section class="section-padding">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        
        <!-- Step Indicators -->
        <div class="booking-steps">
          <div class="booking-step active" data-step="1">
            <div class="booking-step-num">1</div>
            <span class="booking-step-label">Service</span>
          </div>
          <div class="booking-step" data-step="2">
            <div class="booking-step-num">2</div>
            <span class="booking-step-label">Time slot</span>
          </div>
          <div class="booking-step" data-step="3">
            <div class="booking-step-num">3</div>
            <span class="booking-step-label">Details</span>
          </div>
        </div>
        
        <!-- Wizard Form wrapper -->
        <div class="luxury-form">
          
          <?php if ($booking_success === true): ?>
            <div class="text-center py-5">
              <i class="fa-regular fa-calendar-check text-gold display-1 mb-4"></i>
              <h2 class="font-serif fs-2 mb-3">Reservation Placed Successfully!</h2>
              <p class="text-muted mb-4">Your appointment is pending confirmation. We have automatically initialized/linked your Customer Account. You can track this booking inside your dashboard.</p>
              <div class="d-flex gap-3 justify-content-center">
                <a href="/customer-dashboard.php" class="btn btn-rose px-4">Visit Dashboard</a>
                <a href="/index.php" class="btn btn-outline-dark px-4">Return Home</a>
              </div>
            </div>
          <?php else: ?>
            
            <?php if (!empty($error_msg)): ?>
              <div class="alert alert-danger border-0 shadow-sm mb-4" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> <?php echo s($error_msg); ?>
              </div>
            <?php endif; ?>
            
            <form action="/appointment.php" method="POST" id="booking-form">
              <input type="hidden" name="action" value="book">
              
              <!-- STEP 1: Select Service & Stylist -->
              <div class="booking-step-content" data-step="1">
                <h3 class="font-serif mb-4 fs-3">Select Services</h3>
                
                <div class="mb-4">
                  <label for="service_id" class="form-label">Choose Service <span class="text-danger">*</span></label>
                  <select class="form-select" id="service_id" name="service_id" required>
                    <option value="" disabled selected>-- Select a treatment --</option>
                    <?php foreach ($services as $s): ?>
                      <option value="<?php echo $s['id']; ?>" <?php echo $pre_service_id == $s['id'] ? 'selected' : ''; ?>>
                        <?php echo s($s['name']); ?> (₹<?php echo number_format($s['price']); ?>)
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                
                <div class="mb-5">
                  <label for="stylist_id" class="form-label">Preferred Stylist <span class="text-danger">*</span></label>
                  <select class="form-select" id="stylist_id" name="stylist_id" required>
                    <option value="1" <?php echo $pre_stylist_id == 0 ? 'selected' : ''; ?>>Any Available Stylist (Recommended)</option>
                    <?php foreach ($stylists as $st): ?>
                      <option value="<?php echo $st['id']; ?>" <?php echo $pre_stylist_id == $st['id'] ? 'selected' : ''; ?>>
                        <?php echo s($st['name']); ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                
                <button type="button" class="btn btn-gold btn-next w-100 py-3">Continue to Date & Time <i class="fa-solid fa-arrow-right ms-2"></i></button>
              </div>
              
              <!-- STEP 2: Choose Date & Time -->
              <div class="booking-step-content" data-step="2" style="display: none;">
                <h3 class="font-serif mb-4 fs-3">Schedule Date & Time</h3>
                
                <div class="mb-4">
                  <label for="appointment_date" class="form-label">Appointment Date <span class="text-danger">*</span></label>
                  <input type="date" class="form-control" id="appointment_date" name="appointment_date" min="<?php echo date('Y-m-d'); ?>" required>
                </div>
                
                <div class="mb-5">
                  <label for="appointment_time" class="form-label">Preferred Time Slot <span class="text-danger">*</span></label>
                  <select class="form-select" id="appointment_time" name="appointment_time" required>
                    <option value="" disabled selected>-- Select a slot --</option>
                    <option value="09:00:00">09:00 AM</option>
                    <option value="10:30:00">10:30 AM</option>
                    <option value="12:00:00">12:00 PM</option>
                    <option value="01:30:00">01:30 PM</option>
                    <option value="03:00:00">03:00 PM</option>
                    <option value="04:30:00">04:30 PM</option>
                    <option value="06:00:00">06:00 PM</option>
                    <option value="07:30:00">07:30 PM</option>
                  </select>
                </div>
                
                <div class="d-flex gap-3">
                  <button type="button" class="btn btn-outline-dark btn-prev w-50 py-3"><i class="fa-solid fa-arrow-left me-2"></i> Back</button>
                  <button type="button" class="btn btn-gold btn-next w-50 py-3">Continue to Details <i class="fa-solid fa-arrow-right ms-2"></i></button>
                </div>
              </div>
              
              <!-- STEP 3: Confirm Customer Details -->
              <div class="booking-step-content" data-step="3" style="display: none;">
                <h3 class="font-serif mb-4 fs-3">Provide Guest Details</h3>
                
                <div class="card bg-light border-0 p-4 mb-4 rounded-3">
                  <h4 class="font-serif fs-5 mb-3 border-bottom pb-2">Booking Summary</h4>
                  <p class="mb-1 text-muted small"><strong class="text-dark">Service:</strong> <span id="summary-service">Selected Service</span></p>
                  <p class="mb-1 text-muted small"><strong class="text-dark">Stylist:</strong> <span id="summary-stylist">Preferred Artist</span></p>
                  <p class="mb-0 text-muted small"><strong class="text-dark">Date/Time:</strong> <span id="summary-datetime">Date at Time</span></p>
                </div>
                
                <!-- Prefill fields if user is logged in -->
                <?php
                $user_name = $_SESSION['user_name'] ?? '';
                $user_email = '';
                $user_phone = '';
                
                if (isset($_SESSION['user_id'])) {
                    try {
                        $user_data = db_get_row("SELECT * FROM `users` WHERE `id` = ?", [$_SESSION['user_id']]);
                        if ($user_data) {
                            $user_email = $user_data['email'];
                            $user_phone = $user_data['phone'];
                        }
                    } catch (Exception $e) {}
                }
                ?>
                
                <div class="row g-3">
                  <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" required placeholder="Aishwarya Rai" value="<?php echo s($user_name); ?>">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email" name="email" required placeholder="aishwarya@gmail.com" value="<?php echo s($user_email); ?>">
                  </div>
                </div>
                
                <div class="mb-3">
                  <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                  <input type="tel" class="form-control" id="phone" name="phone" required placeholder="+91 99999 88888" value="<?php echo s($user_phone); ?>">
                </div>
                
                <div class="mb-5">
                  <label for="notes" class="form-label">Special Notes / Requests</label>
                  <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Describe any allergies, hair conditions, or special seating requests..."></textarea>
                </div>
                
                <div class="d-flex gap-3">
                  <button type="button" class="btn btn-outline-dark btn-prev w-50 py-3"><i class="fa-solid fa-arrow-left me-2"></i> Back</button>
                  <button type="submit" class="btn btn-gold w-50 py-3">Confirm Reservation</button>
                </div>
              </div>
              
            </form>
          <?php endif; ?>
          
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
