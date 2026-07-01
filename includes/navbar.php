<?php
/**
 * Aura Premium Salon & Spa - Common Navbar
 */
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-glass sticky-top">
  <div class="container">
    <a class="navbar-brand" href="/index.php">AURA<span>SALON</span></a>
    
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item">
          <a class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>" href="/index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo $current_page == 'about.php' ? 'active' : ''; ?>" href="/about.php">About</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle <?php echo in_array($current_page, ['services.php', 'packages.php', 'pricing.php']) ? 'active' : ''; ?>" href="#" id="servicesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Services
          </a>
          <ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="servicesDropdown">
            <li><a class="dropdown-item py-2" href="/services.php">All Services</a></li>
            <li><a class="dropdown-item py-2" href="/packages.php">Combo Packages</a></li>
            <li><a class="dropdown-item py-2" href="/pricing.php">Price List</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo $current_page == 'memberships.php' ? 'active' : ''; ?>" href="/memberships.php">Memberships</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo $current_page == 'gallery.php' ? 'active' : ''; ?>" href="/gallery.php">Gallery</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo $current_page == 'stylists.php' ? 'active' : ''; ?>" href="/stylists.php">Stylists</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo $current_page == 'products.php' ? 'active' : ''; ?>" href="/products.php">Products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo $current_page == 'blog.php' ? 'active' : ''; ?>" href="/blog.php">Blog</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo $current_page == 'contact.php' ? 'active' : ''; ?>" href="/contact.php">Contact</a>
        </li>
      </ul>
      
      <div class="d-flex align-items-center gap-3">
        <?php if (isset($_SESSION['user_id'])): ?>
          <div class="dropdown">
            <a class="btn btn-outline-dark dropdown-toggle px-3 py-2 text-uppercase fs-7" href="#" role="button" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false" style="letter-spacing: 0.1em; font-family: var(--font-sans); border-radius: var(--border-radius-sm);">
              <i class="fa-regular fa-user me-2"></i><?php echo s(explode(' ', $_SESSION['user_name'])[0]); ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm" aria-labelledby="userMenu">
              <?php if ($_SESSION['user_role'] === 'admin'): ?>
                <li><a class="dropdown-item py-2" href="/admin/index.php"><i class="fa-solid fa-gauge-high me-2"></i>Admin Panel</a></li>
              <?php else: ?>
                <li><a class="dropdown-item py-2" href="/customer-dashboard.php"><i class="fa-solid fa-table-columns me-2"></i>Dashboard</a></li>
              <?php endif; ?>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item py-2 text-danger" href="/login.php?action=logout"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Logout</a></li>
            </ul>
          </div>
        <?php else: ?>
          <a href="/login.php" class="btn text-uppercase text-decoration-none text-dark fs-7 font-weight-500" style="letter-spacing: 0.1em;">Login</a>
        <?php endif; ?>
        <a href="/appointment.php" class="btn btn-gold px-4 py-2 fs-7">Book Now</a>
      </div>
    </div>
  </div>
</nav>
