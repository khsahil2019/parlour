<?php
/**
 * Aura Premium Salon & Spa - Memberships
 */
$page_title = 'Memberships';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

// Fetch plans with fallback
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
?>

<!-- Header Banner -->
<section class="py-5 text-center section-bg-dark" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('<?php echo get_image_url('hero_main.webp'); ?>'); background-size: cover; background-position: center; min-height: 40vh; display: flex; align-items: center;">
  <div class="container">
    <h1 class="font-serif display-3 text-white">Elite Memberships</h1>
    <p class="lead text-white-50 max-width-600 mx-auto">Elevate your self-care routine and gain premium access to curated salon benefits.</p>
  </div>
</section>

<!-- Membership Cards -->
<section class="section-padding">
  <div class="container">
    
    <div class="row g-4 align-items-center justify-content-center mb-5">
      <?php foreach ($plans as $plan): 
        $is_gold = strpos(strtolower($plan['name']), 'gold') !== false;
      ?>
        <div class="col-lg-4 col-md-6">
          <div class="membership-card h-100 <?php echo $is_gold ? 'featured' : ''; ?>">
            <?php if ($is_gold): ?>
              <div class="membership-badge">Popular</div>
            <?php endif; ?>
            <h3 class="membership-title"><?php echo s($plan['name']); ?></h3>
            <div class="membership-price">₹<?php echo number_format($plan['price']); ?><span>/Year</span></div>
            <p class="text-muted small mb-4"><?php echo s($plan['description']); ?></p>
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
    
    <!-- Comparison Table -->
    <div class="row justify-content-center mt-5">
      <div class="col-lg-10">
        <h3 class="font-serif text-center display-6 mb-4">Benefit Comparison</h3>
        <div class="table-responsive rounded shadow-sm bg-white border">
          <table class="table table-bordered table-luxury text-center align-middle mb-0">
            <thead>
              <tr class="bg-light">
                <th class="text-start">Privilege Perk</th>
                <th>Silver</th>
                <th>Gold</th>
                <th>Platinum</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="text-start font-weight-500">Service Discount</td>
                <td>10% Off</td>
                <td>15% Off</td>
                <td class="text-rose font-weight-600">20% Off</td>
              </tr>
              <tr>
                <td class="text-start font-weight-500">Priority Booking Support</td>
                <td><i class="fa-solid fa-minus text-muted"></i></td>
                <td><i class="fa-solid fa-check text-gold"></i></td>
                <td><i class="fa-solid fa-check text-gold"></i></td>
              </tr>
              <tr>
                <td class="text-start font-weight-500">Signup Reward Points</td>
                <td>500 Points</td>
                <td>1,500 Points</td>
                <td class="text-rose font-weight-600">4,000 Points</td>
              </tr>
              <tr>
                <td class="text-start font-weight-500">Complimentary Steam Session</td>
                <td><i class="fa-solid fa-minus text-muted"></i></td>
                <td>1 / Year</td>
                <td>Unlimited</td>
              </tr>
              <tr>
                <td class="text-start font-weight-500">Free Birthday Makeover</td>
                <td><i class="fa-solid fa-minus text-muted"></i></td>
                <td><i class="fa-solid fa-minus text-muted"></i></td>
                <td><i class="fa-solid fa-check text-gold"></i></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
