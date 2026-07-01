<?php
/**
 * Aura Premium Salon & Spa - Blog Details
 */
require_once __DIR__ . '/includes/db.php';

// Get slug
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : 'skincare-routines-summer-glow';

// Fetch blog post with fallback
try {
    $post = db_get_row("SELECT * FROM `blog_posts` WHERE `slug` = ?", [$slug]);
} catch (Exception $e) {
    $post = null;
}

// Fallback logic
if (!$post) {
    $post = [
        'title' => '5 Essential Skincare Routines for Summer Glow',
        'slug' => 'skincare-routines-summer-glow',
        'content' => 'As the heat increases, keeping your skin hydrated and protected is crucial. Learn the 5 step skincare routine containing vitamin C, double-cleansing, and proper sun block layers recommended by our master esthetician Sophia Loren.<br><br>First, start with a gentle hydrating cleanser. Second, apply antioxidant-rich Vitamin C serums. Third, never skip sunscreen of SPF 50 or higher. Fourth, exfoliate twice a week to remove dead cells. Fifth, drink ample water to keep your body internally hydrated.',
        'image' => 'blog_skin.webp',
        'author' => 'Sophia Loren',
        'created_at' => '2026-06-15'
    ];
}

$page_title = $post['title'];
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<!-- Blog Header -->
<section class="py-5 text-center section-bg-dark" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('<?php echo get_image_url('hero_main.webp'); ?>'); background-size: cover; background-position: center; min-height: 35vh; display: flex; align-items: center;">
  <div class="container">
    <span class="small text-uppercase text-gold tracking-widest d-block mb-2">Editorial Blog</span>
    <h1 class="font-serif display-4 text-white max-width-800 mx-auto"><?php echo s($post['title']); ?></h1>
    <p class="text-white-50 mt-3 fs-6">Written by <?php echo s($post['author']); ?> | <?php echo date('M d, Y', strtotime($post['created_at'])); ?></p>
  </div>
</section>

<!-- Blog Content -->
<section class="section-padding">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        
        <!-- Featured Image -->
        <div class="rounded overflow-hidden mb-5 shadow-sm border border-light">
          <img src="<?php echo get_image_url($post['image']); ?>" class="img-fluid w-100" alt="<?php echo s($post['title']); ?>" style="max-height: 450px; object-fit: cover;">
        </div>
        
        <!-- Post Body -->
        <article class="font-sans text-muted lead mb-5" style="line-height: 1.8; font-size: 1.1rem;">
          <?php echo $post['content']; // Safe insert as content contains standard blog formatting ?>
        </article>
        
        <!-- Share / Author Box -->
        <div class="p-4 rounded-3 d-flex flex-column flex-md-row gap-4 align-items-center mb-5" style="background-color: var(--soft-pink); border: 1px solid rgba(183,110,121,0.12);">
          <div class="text-center text-md-start">
            <h5 class="font-serif text-dark mb-1">About the Author</h5>
            <span class="small text-rose text-uppercase font-sans font-weight-500"><?php echo s($post['author']); ?></span>
            <p class="small text-muted mb-0 mt-2">Senior advisor and practicing artist at Aura Premium Salon & Spa, dedicated to wellness and design excellence.</p>
          </div>
        </div>
        
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
