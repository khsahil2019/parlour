<?php
/**
 * Aura Premium Salon & Spa - Login
 */
require_once __DIR__ . '/includes/db.php';

// Handle logout action
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
    header("Location: /login.php?logout=success");
    exit;
}

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_role'] === 'admin') {
        header("Location: /admin/index.php");
    } else {
        header("Location: /customer-dashboard.php");
    }
    exit;
}

$error_msg = '';
$success_msg = '';

if (isset($_GET['logout']) && $_GET['logout'] === 'success') {
    $success_msg = 'You have logged out successfully.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        try {
            $user = db_get_row("SELECT * FROM `users` WHERE `email` = ?", [$email]);
            
            if ($user && password_verify($password, $user['password'])) {
                // Set Sessions
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];
                
                // Redirect
                if ($user['role'] === 'admin') {
                    header("Location: /admin/index.php");
                } else {
                    header("Location: /customer-dashboard.php");
                }
                exit;
            } else {
                $error_msg = 'Invalid email address or password.';
            }
        } catch (Exception $e) {
            $error_msg = 'Server connection failed. Try again later.';
        }
    } else {
        $error_msg = 'Please complete both fields.';
    }
}

$page_title = 'Account Login';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<section class="section-padding">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-5 col-md-7">
        <div class="luxury-form">
          <div class="text-center mb-5">
            <span class="section-subtitle">Aura Portals</span>
            <h2 class="font-serif fs-2">Welcome Back</h2>
            <p class="text-muted small">Sign in to manage appointments and active memberships.</p>
          </div>
          
          <?php if (!empty($success_msg)): ?>
            <div class="alert alert-dark border-0 shadow-sm mb-4" role="alert">
              <i class="fa-regular fa-circle-check me-2"></i> <?php echo s($success_msg); ?>
            </div>
          <?php endif; ?>

          <?php if (!empty($error_msg)): ?>
            <div class="alert alert-danger border-0 shadow-sm mb-4" role="alert">
              <i class="fa-solid fa-triangle-exclamation me-2"></i> <?php echo s($error_msg); ?>
            </div>
          <?php endif; ?>
          
          <form action="/login.php" method="POST">
            <div class="mb-3">
              <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
              <input type="email" class="form-control" id="email" name="email" required placeholder="aishwarya@gmail.com" autocomplete="username">
            </div>
            
            <div class="mb-4">
              <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
              <input type="password" class="form-control" id="password" name="password" required placeholder="••••••••" autocomplete="current-password">
            </div>
            
            <div class="d-flex justify-content-between align-items-center mb-4">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                <label class="form-check-label small text-muted" for="remember">Remember Me</label>
              </div>
              <a href="#" class="small text-rose text-decoration-none" onclick="showToast('Forgot Password', 'Contact our guest desk at +91 98765 43210 to reset password.', 'warning');">Forgot Password?</a>
            </div>
            
            <button type="submit" class="btn btn-gold w-100 py-3 mb-4">Sign In</button>
            
            <div class="text-center">
              <span class="small text-muted">Don't have an account? <a href="/register.php" class="text-rose font-weight-500">Register Account</a></span>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
