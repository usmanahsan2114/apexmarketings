<?php /* Apex Marketings — shared <head>. Included by head.php (root, $p=''),
   head1.php ($p='../'), head2.php ($p='../../'). $p prefixes depth-relative asset
   paths so there is ONE head to maintain. $seo_title/$seo_desc are set by each page
   BEFORE its head include. Entity JSON-LD lives in schema-org.php. */
if (!isset($p)) { $p = ''; }
$asset_version = '20261230-uiux2';
?>
<meta charset="utf-8">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="author" content="Apex Marketings">
<meta http-equiv="content-language" content="en-US">
<!-- Dynamic geo meta populated below from route -->
<link rel="preconnect" href="https://www.googletagmanager.com" crossorigin>
<link rel="dns-prefetch" href="https://www.googletagmanager.com">
<link rel="dns-prefetch" href="https://www.google-analytics.com">
<?php
$raw_path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$raw_path = preg_replace('~/index\.(php|html?)$~i', '/', $raw_path);
if ($raw_path === '' || $raw_path === false) { $raw_path = '/'; }
if (substr($raw_path, -1) !== '/' && !preg_match('~\.[a-zA-Z0-9]+$~', $raw_path)) {
    $raw_path .= '/';
}
$current_url = "https://apexmarketings.com" . $raw_path;
$page_title = isset($seo_title) ? $seo_title : "Apex Marketings – Digital Marketing Agency";
$page_desc = isset($seo_desc) ? $seo_desc : "Grow your business with Apex Marketings. We specialize in e-commerce, SEO, social media, and PPC.";
$page_image = isset($seo_image) ? $seo_image : "https://apexmarketings.com/assets/img/home/hero_bg_2.webp";
$page_type = isset($seo_type) ? $seo_type : "website";
?>
<title><?php echo htmlspecialchars($page_title); ?></title>
<meta name="description" content="<?php echo htmlspecialchars($page_desc); ?>">
<meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>">
<meta property="og:description" content="<?php echo htmlspecialchars($page_desc); ?>">
<meta property="og:url" content="<?php echo htmlspecialchars($current_url); ?>">
<meta property="og:image" content="<?php echo htmlspecialchars($page_image); ?>">
<meta property="og:type" content="<?php echo htmlspecialchars($page_type); ?>">
<meta property="og:locale" content="en_US">
<meta property="og:site_name" content="Apex Marketings">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo htmlspecialchars($page_title); ?>">
<meta name="twitter:description" content="<?php echo htmlspecialchars($page_desc); ?>">
<meta name="twitter:image" content="<?php echo htmlspecialchars($page_image); ?>">
<link rel="canonical" href="<?php echo htmlspecialchars($current_url); ?>">
<link rel="alternate" hreflang="en" href="<?php echo htmlspecialchars($current_url); ?>" />
<link rel="alternate" hreflang="x-default" href="<?php echo htmlspecialchars($current_url); ?>" />
<?php
$apex_geo_map = [
    '/locations/uae/' => ['AE', 'United Arab Emirates', '25.2048;55.2708'],
    '/locations/dubai/' => ['AE-DU', 'Dubai, United Arab Emirates', '25.2048;55.2708'],
    '/locations/abu-dhabi/' => ['AE-AZ', 'Abu Dhabi, United Arab Emirates', '24.4539;54.3773'],
    '/locations/saudi-arabia/' => ['SA', 'Saudi Arabia', '24.7136;46.6753'],
    '/locations/riyadh/' => ['SA-01', 'Riyadh, Saudi Arabia', '24.7136;46.6753'],
    '/locations/qatar/' => ['QA-DA', 'Doha, Qatar', '25.2854;51.5310'],
    '/locations/doha/' => ['QA-DA', 'Doha, Qatar', '25.2854;51.5310'],
    '/locations/kuwait/' => ['KW-KU', 'Kuwait City, Kuwait', '29.3759;47.9774'],
    '/locations/oman/' => ['OM-MA', 'Muscat, Oman', '23.5880;58.3829'],
    '/locations/bahrain/' => ['BH-13', 'Manama, Bahrain', '26.2285;50.5860'],
    '/locations/usa/' => ['US', 'United States', '40.7128;-74.0060'],
    '/locations/new-york/' => ['US-NY', 'New York, United States', '40.7128;-74.0060'],
    '/locations/uk/' => ['GB', 'United Kingdom', '51.5074;-0.1278'],
    '/locations/london/' => ['GB-LND', 'London, United Kingdom', '51.5074;-0.1278'],
    '/locations/canada/' => ['CA', 'Canada', '43.6532;-79.3832'],
    '/locations/toronto/' => ['CA-ON', 'Toronto, Canada', '43.6532;-79.3832'],
    '/locations/rawalpindi/' => ['PK-PB', 'Rawalpindi, Pakistan', '33.5973;73.0479'],
    '/locations/islamabad/' => ['PK-IS', 'Islamabad, Pakistan', '33.6844;73.0479'],
    '/locations/lahore/' => ['PK-PB', 'Lahore, Pakistan', '31.5204;74.3587'],
    '/locations/karachi/' => ['PK-SD', 'Karachi, Pakistan', '24.8607;67.0011'],
];
$apex_geo_lookup = preg_replace('~^/(?:apexit|apexmarketings)(?=/)~', '', $raw_path);
$apex_geo_vals = $apex_geo_map[$apex_geo_lookup] ?? null;
if (!empty($apex_geo_region)) {
    $apex_geo_vals = [$apex_geo_region, $apex_geo_placename ?? '', $apex_geo_position ?? ''];
}
if ($apex_geo_vals):
?>
<meta name="geo.region" content="<?php echo htmlspecialchars($apex_geo_vals[0]); ?>">
<?php if (!empty($apex_geo_vals[1])): ?><meta name="geo.placename" content="<?php echo htmlspecialchars($apex_geo_vals[1]); ?>">
<?php endif; ?>
<?php if (!empty($apex_geo_vals[2])): ?><meta name="geo.position" content="<?php echo htmlspecialchars($apex_geo_vals[2]); ?>">
<meta name="ICBM" content="<?php echo htmlspecialchars(str_replace(';', ', ', $apex_geo_vals[2])); ?>">
<?php endif; ?>
<?php endif; ?>
<!-- Resource hints for performance -->
<link rel="preconnect" href="https://www.googletagmanager.com" crossorigin>
<link rel="preconnect" href="https://www.google-analytics.com" crossorigin>
<link rel="dns-prefetch" href="https://fonts.googleapis.com">

<!-- Google tag (gtag.js) — GA4 with cross-domain measurement -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-NFX6VELY63"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-NFX6VELY63', {
    'linker': {
      'domains': ['apexmarketings.com', 'www.apexmarketings.com', 'apexitsolutions.co', 'www.apexitsolutions.co']
    }
  });
</script>
<?php include __DIR__ . '/schema-org.php'; ?>
<link rel="alternate" type="application/rss+xml" title="Apex Marketings Blog" href="https://apexmarketings.com/blogs/feed.xml">
<style>.apex-skip-link{position:absolute;left:0;top:0;z-index:100000;background:#e6ad02;color:#000;padding:12px 20px;font-weight:600;border-radius:0 0 8px 0;text-decoration:none;transform:translateX(-110%);transition:transform .2s ease;}.apex-skip-link:focus{transform:translateX(0);}</style>
<!-- The brand webfont is pulled in by an @import inside style.css, which makes it a
     three-hop serial fetch (HTML -> style.css -> Google CSS -> font file). The font
     therefore swapped in long after first paint and reflowed the bottom-aligned hero.
     Requesting it directly here starts it at parse time, in parallel; the @import then
     resolves from cache because the URL is identical. -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&amp;family=Poppins:wght@400;600;700&amp;display=swap">

<!-- Favicon Icon -->
<link rel="icon" href="<?php echo $p; ?>assets/img/favicon.png">
<!-- Stylesheets -->
<link rel="stylesheet" href="<?php echo $p; ?>assets/css/plugins/bootstrap.min.css">
<link rel="stylesheet" href="<?php echo $p; ?>assets/css/plugins/fontawesome.min.css">
<link rel="stylesheet" href="<?php echo $p; ?>assets/css/plugins/slick.css">
<link rel="stylesheet" href="<?php echo $p; ?>assets/css/style.min.css?v=<?php echo rawurlencode($asset_version); ?>">
<link rel="stylesheet" href="<?php echo $p; ?>assets/css/motion-system.css?v=<?php echo rawurlencode($asset_version); ?>">
<link rel="stylesheet" href="<?php echo $p; ?>assets/css/apex-aurora.css?v=<?php echo rawurlencode($asset_version); ?>">
<!-- Non-critical stylesheets loaded asynchronously to eliminate render-blocking CSS -->
<link rel="stylesheet" href="<?php echo $p; ?>assets/css/plugins/lightgallery.min.css" media="print" onload="this.media='all'">
<link rel="stylesheet" href="<?php echo $p; ?>assets/css/plugins/animate.css" media="print" onload="this.media='all'">
<link rel="stylesheet" href="<?php echo $p; ?>assets/css/plugins/boxicons.min.css" media="print" onload="this.media='all'">
<noscript>
  <link rel="stylesheet" href="<?php echo $p; ?>assets/css/plugins/lightgallery.min.css">
  <link rel="stylesheet" href="<?php echo $p; ?>assets/css/plugins/animate.css">
  <link rel="stylesheet" href="<?php echo $p; ?>assets/css/plugins/boxicons.min.css">
</noscript>

<!-- WebVitals real-user monitoring (uses GA4) -->
<script src="<?php echo $p; ?>assets/js/web-vitals.js" defer></script>
<script src="<?php echo $p; ?>assets/js/interaction-system.js?v=<?php echo rawurlencode($asset_version); ?>" defer></script>
<script src="<?php echo $p; ?>assets/js/apex-aurora.js?v=<?php echo rawurlencode($asset_version); ?>" defer></script>
<script type="module" src="<?php echo $p; ?>assets/js/webgl-showpiece.js"></script>

<style>
/* Accessibility: visible focus + reduced motion (site-wide) */
a:focus-visible,button:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible{outline:3px solid #e6ad02 !important;outline-offset:2px;}
@media (prefers-reduced-motion: reduce){
  *,*::before,*::after{animation-duration:0.01ms !important;animation-iteration-count:1 !important;transition-duration:0.01ms !important;scroll-behavior:auto !important;}
  .cs-preloader{display:none !important;}
}
</style>

<!-- GA4 engagement & conversion events -->
<script>
document.addEventListener('click', function (e) {
  var a = e.target && e.target.closest ? e.target.closest('a') : null;
  if (!a || typeof gtag !== 'function') return;
  var h = a.getAttribute('href') || '';
  if (h.indexOf('wa.me') > -1 || h.indexOf('whatsapp.com') > -1) {
    gtag('event', 'whatsapp_click', { link_url: h });
  } else if (h.indexOf('tel:') === 0) {
    gtag('event', 'phone_click', { link_url: h });
  } else if (h.indexOf('mailto:') === 0) {
    gtag('event', 'email_click', { link_url: h });
  } else if (h.indexOf('calendly.com') > -1 || /(^|\/)quote\/?(\?|#|$)/.test(h) || h.indexOf('/contact/') > -1) {
    gtag('event', 'booking_initiated', { destination: h, cta_location: (a.classList.contains('apex-frame-cta') || a.classList.contains('apex-header-cta')) ? 'header' : 'content' });
  }
}, true);

// Form submission tracking
document.addEventListener('submit', function (e) {
  if (typeof gtag === 'function') {
    var form = e.target;
    var formId = form.id || form.getAttribute('name') || 'lead_form';
    gtag('event', 'lead_form_submission', { form_id: formId, page_location: window.location.href });
  }
}, true);

if (location.pathname.indexOf('/thank-you/') > -1 && typeof gtag === 'function') {
  gtag('event', 'generate_lead', { form_type: (new URLSearchParams(location.search)).get('type') || 'contact' });
  gtag('event', 'lead_form_submission', { form_type: (new URLSearchParams(location.search)).get('type') || 'contact' });
}
</script>

<style>/* a11y contrast + link distinguishability (audit) */
.cs-portfolio.cs-style1 .cs-portfolio_title,.cs-slider.cs-style3 .cs-portfolio.cs-style1 .cs-portfolio_title{color:#1a1a1a !important;}
.cs-portfolio.cs-style1 .cs-portfolio_subtitle,.cs-slider.cs-style3 .cs-portfolio.cs-style1 .cs-portfolio_subtitle{color:#3a2f00 !important;}
.cs-testimonial_text a{color:#7db9e8 !important;text-decoration:underline;}
article a,.cs-post_text a{text-decoration:underline;}
</style>

<script src="<?php echo $p; ?>assets/js/apex-3d-motion.js?v=20261231" defer></script>
