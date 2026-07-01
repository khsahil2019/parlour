<?php
/**
 * Aura Premium Salon & Spa - Beauty Blog
 */
$page_title = 'The Beauty Blog';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

// Fetch blog posts with fallback
try {
    $blogs = db_get_all("SELECT * FROM `blog_posts` ORDER BY `id` DESC");
} catch (Exception $e) {
    $blogs = [];
}
if (empty($blogs)) {
    $blogs = [
        ['title' => '5 Essential Skincare Routines for Summer Glow', 'slug' => 'skincare-routines-summer-glow', 'content' => 'As the heat increases, keeping your skin hydrated and protected is crucial. Learn the 5 step skincare routine containing vitamin C, double-cleansing, and proper sun block layers recommended by our master esthetician Sophia Loren.', 'image' => 'blog_skin.webp', 'author' => 'Sophia Loren', 'created_at' => '2026-06-15'],
        ['title' => 'Choosing Between HD and Airbrush Bridal Makeup', 'slug' => 'hd-vs-airbrush-bridal-makeup', 'content' => 'Your wedding day is one of the most photographed events of your life. Learn the exact difference between High-Definition (HD) brush-applied makeup and micro-droplet Airbrush makeup, and which one fits your skin texture perfectly.', 'image' => 'blog_makeup.webp', 'author' => 'Elena Rostova', 'created_at' => '2026-06-20'],
        ['title' => 'Kérastase vs Olaplex: The Ultimate Hair Spa Battle', 'slug' => 'kerastase-vs-olaplex-hair-spa', 'content' => 'Wondering which luxury treatment will save your damaged or colored locks? We break down the structural bonding formulas of Olaplex and the nutrient-rich hydration rituals of Kérastase to help you decide.', 'image' => 'blog_hair.webp', 'author' => 'Alexander Vance', 'created_at' => '2026-06-25']
    ];
}
?>

<!-- Header Banner -->
<section class="py-5 text-center section-bg-dark" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('<?php echo get_image_url('hero_main.webp'); ?>'); background-size: cover; background-position: center; min-height: 40vh; display: flex; align-items: center;">
  <div class="container">
    <h1 class="font-serif display-3 text-white">The Beauty Blog</h1>
    <p class="lead text-white-50 max-width-600 mx-auto">Read Editorial Notes and Expert Tips from Aura's Senior Therapists.</p>
  </div>
</section>

<!-- Blog Feed -->
<section class="section-padding">
  <div class="container">
    <div class="row g-4">
      <?php foreach ($blogs as $blog): ?>
        <div class="col-lg-4 col-md-6">
          <div class="luxury-card h-100 d-flex flex-column">
            <div class="luxury-card-img-wrapper" style="height: 240px;">
              <img src="<?php echo get_image_url($blog['image']); ?>" class="luxury-card-img" alt="<?php echo s($blog['title']); ?>">
            </div>
            <div class="luxury-card-content d-flex flex-column flex-grow-1">
              <span class="luxury-card-meta">By <?php echo s($blog['author']); ?> | <?php echo date('M d, Y', strtotime($blog['created_at'])); ?></span>
              <h3 class="luxury-card-title fs-4"><?php echo s($blog['title']); ?></h3>
              <p class="luxury-card-desc text-muted small" style="line-height: 1.6;"><?php echo s(substr(strip_tags($blog['content']), 0, 140)) . '...'; ?></p>
              
              <div class="mt-auto pt-3 border-top">
                <a href="/blog-details.php?slug=<?php echo s($blog['slug']); ?>" class="text-uppercase font-sans font-weight-600 fs-7 tracking-wide text-rose text-decoration-none">Read Full Article <i class="fa-solid fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
