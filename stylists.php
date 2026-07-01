<?php
/**
 * Aura Premium Salon & Spa - Stylists Showcase
 */
$page_title = 'Our Stylists';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

// Fetch stylists with fallback
try {
    $stylists = db_get_all("SELECT * FROM `stylists` ORDER BY `id` ASC");
} catch (Exception $e) {
    $stylists = [];
}
if (empty($stylists)) {
    $stylists = [
        ['id' => 1, 'name' => 'Alexander Vance', 'experience' => '12 Years', 'specialization' => 'Senior Hair Sculptor & Color Expert', 'photo' => 'alexander.webp', 'bio' => 'Alexander trained at Toni & Guy London. He specializes in bespoke haircuts and advanced balayage techniques.', 'instagram' => '@alex_hairart'],
        ['id' => 2, 'name' => 'Sophia Loren', 'experience' => '8 Years', 'specialization' => 'Master Esthetician & Skin Therapist', 'photo' => 'sophia.webp', 'bio' => 'Sophia holds a post-graduate degree in Clinical Cosmetology. She is our lead specialist for Hydra Facials and chemical peels.', 'instagram' => '@sophia_skinbeauty'],
        ['id' => 3, 'name' => 'Elena Rostova', 'experience' => '10 Years', 'specialization' => 'Celebrity Makeup Artist', 'photo' => 'elena.webp', 'bio' => 'Elena has worked with runway models and national celebrities. Her HD and airbrush bridal look is renowned.', 'instagram' => '@elena_makeup_glam'],
        ['id' => 4, 'name' => 'Marcus Thorne', 'experience' => '7 Years', 'specialization' => 'Therapeutic Spa Specialist', 'photo' => 'marcus.webp', 'bio' => 'Marcus specializes in deep tissue, reflexology, and eastern aromatherapy massage styles.', 'instagram' => '@marcus_wellness']
    ];
}
?>

<!-- Header Banner -->
<section class="py-5 text-center section-bg-dark" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('<?php echo get_image_url('hero_main.webp'); ?>'); background-size: cover; background-position: center; min-height: 40vh; display: flex; align-items: center;">
  <div class="container">
    <h1 class="font-serif display-3 text-white">Our Master Stylists</h1>
    <p class="lead text-white-50 max-width-600 mx-auto">Meet the certified specialists who craft beautiful transformations at Aura.</p>
  </div>
</section>

<!-- Stylists Showcase -->
<section class="section-padding">
  <div class="container">
    <div class="row g-5">
      <?php foreach ($stylists as $stylist): ?>
        <div class="col-lg-6">
          <div class="p-4 bg-white rounded-3 shadow-sm d-flex flex-column flex-md-row gap-4 align-items-center" style="border: 1px solid rgba(212,175,55,0.08);">
            <div style="width: 180px; height: 180px; flex-shrink: 0;" class="rounded overflow-hidden shadow-sm border border-light">
              <img src="<?php echo get_image_url($stylist['photo']); ?>" alt="<?php echo s($stylist['name']); ?>" class="w-100 h-100 object-fit-cover">
            </div>
            
            <div class="flex-grow-1 text-center text-md-start">
              <span class="small text-gold text-uppercase tracking-wider font-sans mb-1 d-block" style="font-weight: 500;"><?php echo s($stylist['specialization']); ?></span>
              <h3 class="font-serif fs-2 mb-2"><?php echo s($stylist['name']); ?></h3>
              <p class="small text-muted mb-3"><i class="fa-regular fa-clock me-1 text-rose"></i> <?php echo s($stylist['experience']); ?> of Active Practice</p>
              <p class="text-muted small mb-3"><?php echo s($stylist['bio'] ?? 'Dedicated stylist offering bespoke consultations and flawless execution.'); ?></p>
              
              <div class="d-flex flex-wrap justify-content-center justify-content-md-start align-items-center gap-3">
                <a href="/appointment.php?stylist=<?php echo $stylist['id']; ?>" class="btn btn-gold py-2 px-3 btn-sm">Book Consult</a>
                <a href="#" class="text-rose font-sans font-weight-500 fs-7 text-decoration-none"><i class="fa-brands fa-instagram me-1"></i><?php echo s($stylist['instagram']); ?></a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
