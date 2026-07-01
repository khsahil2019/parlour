<?php
/**
 * Aura Premium Salon & Spa - FAQs
 */
$page_title = 'Frequently Asked Questions';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<!-- Header Banner -->
<section class="py-5 text-center section-bg-dark" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('<?php echo get_image_url('hero_main.webp'); ?>'); background-size: cover; background-position: center; min-height: 40vh; display: flex; align-items: center;">
  <div class="container">
    <h1 class="font-serif display-3 text-white">Frequently Asked Questions</h1>
    <p class="lead text-white-50 max-width-600 mx-auto">Get answers about booking support, membership plans, and salon procedures.</p>
  </div>
</section>

<!-- FAQs Accordions -->
<section class="section-padding">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        
        <div class="accordion" id="faqAccordion">
          
          <!-- FAQ 1 -->
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                How do I book an online appointment at Aura?
              </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                You can easily reserve your slot by clicking the "Book Now" button on the top menu. Simply select your category, your preferred stylist, select a date & time block, and fill in your contact information. You will receive a confirmation email.
              </div>
            </div>
          </div>
          
          <!-- FAQ 2 -->
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                Can I request a specific stylist for my treatment?
              </button>
            </h2>
            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                Yes! Our booking form allows you to choose your preferred stylist or select "Any Stylist" if you want the first available artist. Our stylists specialize in hair color, skincare, makeup, and aromatherapy.
              </div>
            </div>
          </div>

          <!-- FAQ 3 -->
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                What are the benefits of the Elite Membership Circle?
              </button>
            </h2>
            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                Our membership plans (Silver, Gold, Platinum) offer direct savings of 10% to 20% on all treatments and retail products. Members also receive priority reservations, complimentary steam sessions, birthday treats, and reward signup points.
              </div>
            </div>
          </div>

          <!-- FAQ 4 -->
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                Do you allow appointment cancellations or rescheduling?
              </button>
            </h2>
            <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                Yes, you can cancel or reschedule appointments directly from your Customer Dashboard up to 4 hours before the reserved slot. Cancellations within 4 hours may attract rescheduling adjustments.
              </div>
            </div>
          </div>

          <!-- FAQ 5 -->
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                What products do you use for skin and hair treatments?
              </button>
            </h2>
            <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                We use top-tier global brands, including Kérastase Paris, Olaplex, L'Oréal Professional, and organic botanical essential oil blends. All formulas are tested and dermatologically certified.
              </div>
            </div>
          </div>
          
        </div>
        
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
