<?php
/**
 * Aura Premium Salon & Spa - Register
 */
require_once __DIR__ . '/includes/db.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_role'] === 'admin') {
        header("Location: /admin/index.php");
    } else {
        header("Location: /customer-dashboard.php");
    }
    exit;
}

$selected_plan_id = isset($_GET['plan']) ? (int)$_GET['plan'] : 0;
$success = null;
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $plan_id = isset($_POST['plan_id']) ? (int)$_POST['plan_id'] : 0;

    if ($name && $email && $phone && $password) {
        try {
            // Check if user already exists
            $existing = db_get_row("SELECT `id` FROM `users` WHERE `email` = ?", [$email]);
            if ($existing) {
                $error_msg = 'A user with this email address already exists.';
            } else {
                // Hash password
                $hash = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert User
                $user_id = db_insert('users', [
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'password' => $hash,
                    'role' => 'customer'
                ]);

                // Create Customer profile
                $customer_data = [
                    'user_id' => $user_id,
                    'membership_plan_id' => $plan_id > 0 ? $plan_id : null,
                    'membership_status' => $plan_id > 0 ? 'active' : 'none'
                ];
                db_insert('customers', $customer_data);

                // Auto login
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_role'] = 'customer';
                
                header("Location: /customer-dashboard.php?signup=success");
                exit;
            }
        } catch (Exception $e) {
            $error_msg = 'Something went wrong. Please try again.';
        }
    } else {
        $error_msg = 'Please fill out all required fields.';
    }
}

// Fetch membership plans for selection
try {
    $plans = db_get_all("SELECT * FROM `membership_plans` ORDER BY `price` ASC");
} catch (Exception $e) {
    $plans = [
        ['id' => 1, 'name' => 'Silver Membership (₹1,999/yr)'],
        ['id' => 2, 'name' => 'Gold Membership (₹4,999/yr)'],
        ['id' => 3, 'name' => 'Platinum Membership (₹9,999/yr)']
    ];
}

$page_title = 'Register Account';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<section class="section-padding">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6 col-md-8">
        <div class="luxury-form">
          <div class="text-center mb-5">
            <span class="section-subtitle">Join Elite Circle</span>
            <h2 class="font-serif fs-2">Create Customer Account</h2>
            <p class="text-muted small">Access dashboard, cancel appointments, and track reward points.</p>
          </div>
          
          <?php if (!empty($error_msg)): ?>
            <div class="alert alert-danger border-0 shadow-sm mb-4" role="alert">
              <i class="fa-solid fa-triangle-exclamation me-2"></i> <?php echo s($error_msg); ?>
            </div>
          <?php endif; ?>
          
          <form action="/register.php" method="POST">
            <div class="mb-3">
              <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="name" name="name" required placeholder="Aishwarya Rai" autocomplete="name">
            </div>
            
            <div class="mb-3">
              <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
              <input type="email" class="form-control" id="email" name="email" required placeholder="aishwarya@gmail.com" autocomplete="email">
            </div>
            
            <div class="mb-3">
              <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
              <input type="tel" class="form-control" id="phone" name="phone" required placeholder="+91 99999 88888" autocomplete="tel">
            </div>
            
            <div class="mb-3">
              <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
              <input type="password" class="form-control" id="password" name="password" required placeholder="••••••••" autocomplete="new-password">
            </div>
            
            <div class="mb-4">
              <label for="plan_id" class="form-label">Optional Membership Tier</label>
              <select class="form-select" id="plan_id" name="plan_id">
                <option value="0">None (Standard Guest Status)</option>
                <?php foreach ($plans as $p): ?>
                  <option value="<?php echo $p['id']; ?>" <?php echo $selected_plan_id == $p['id'] ? 'selected' : ''; ?>>
                    <?php echo s($p['name']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <button type="submit" class="btn btn-gold w-100 py-3 mb-4">Register Account</button>
            
            <div class="text-center">
              <span class="small text-muted">Already have an account? <a href="/login.php" class="text-rose font-weight-500">Log In Here</a></span>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
