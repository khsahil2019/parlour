<?php
/**
 * Aura Premium Salon & Spa - Common Header
 */
require_once __DIR__ . '/db.php';

// Fetch settings
$site_name = db_get_val("SELECT `setting_value` FROM `website_settings` WHERE `setting_key` = 'site_name'") ?? 'Aura Premium Salon & Spa';

// Set page variables if not already defined
$page_title = isset($page_title) ? $page_title . ' | ' . $site_name : $site_name . ' | Luxury Beauty Salon & Spa';
$meta_desc = $meta_desc ?? 'Experience luxury beauty, skin care, massage and premium salon services at Aura. Book your private appointment online.';
$canonical_url = $canonical_url ?? (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo s($page_title); ?></title>
  
  <!-- SEO & Social Media Metadata -->
  <meta name="description" content="<?php echo s($meta_desc); ?>">
  <link rel="canonical" href="<?php echo s($canonical_url); ?>">
  
  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?php echo s($canonical_url); ?>">
  <meta property="og:title" content="<?php echo s($page_title); ?>">
  <meta property="og:description" content="<?php echo s($meta_desc); ?>">
  <meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/hero_main.webp">

  <!-- Twitter -->
  <meta property="twitter:card" content="summary_large_image">
  <meta property="twitter:url" content="<?php echo s($canonical_url); ?>">
  <meta property="twitter:title" content="<?php echo s($page_title); ?>">
  <meta property="twitter:description" content="<?php echo s($meta_desc); ?>">

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- FontAwesome Icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  
  <!-- Custom Luxury Stylesheet -->
  <link href="/assets/css/style.css" rel="stylesheet">
  
  <!-- JSON-LD Structured Data for Local Business -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "BeautySalon",
    "name": "<?php echo s($site_name); ?>",
    "image": "https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/hero_main.webp",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "Luxe Plaza, Sector 50",
      "addressLocality": "Gurgaon",
      "addressRegion": "HR",
      "postalCode": "122018",
      "addressCountry": "IN"
    },
    "telephone": "+919876543210",
    "priceRange": "$$$",
    "openingHoursSpecification": [
      {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": [
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday",
          "Sunday"
        ],
        "opens": "09:00",
        "closes": "21:00"
      }
    ]
  }
  </script>
</head>
<body>
