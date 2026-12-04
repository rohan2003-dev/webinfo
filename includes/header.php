<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta name="google-site-verification" content="tZ5UyBLC3z15LGA4Z3kD33C438da3nmNV7ZfemramVY" />

  <!-- Google Tag Manager -->
  <script>
    (function(w, d, s, l, i) {
      w[l] = w[l] || [];
      w[l].push({
        'gtm.start': new Date().getTime(),
        event: 'gtm.js'
      });
      var f = d.getElementsByTagName(s)[0],
        j = d.createElement(s),
        dl = l != 'dataLayer' ? '&l=' + l : '';
      j.async = true;
      j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
      f.parentNode.insertBefore(j, f);
    })(window, document, 'script', 'dataLayer', 'GTM-NHS9D9P');
  </script>
  <!-- End Google Tag Manager -->

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#1E1E21">

  <!-- Each page sets $title and $description (optional: $robots, $og_image, $schema, $extra_css) before including this file -->
  <title><?= htmlspecialchars($title ?? 'Best Website Design And Development Service In Guwahati | Web Infotech') ?></title>
  <meta name="description" content="<?= htmlspecialchars($description ?? 'We build fast, secure websites and software solutions in Guwahati.') ?>">
  <meta name="robots" content="<?= htmlspecialchars($robots ?? 'index, follow') ?>">
  <link rel="canonical" href="https://<?= htmlspecialchars($_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>">

  <!-- Open Graph -->
  <meta property="og:site_name" content="Web Infotech">
  <meta property="og:title" content="<?= htmlspecialchars($title ?? 'Web Infotech') ?>">
  <meta property="og:description" content="<?= htmlspecialchars($description ?? '') ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://<?= htmlspecialchars($_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>">
  <meta property="og:image" content="<?= asset($og_image ?? 'assets/image/logo-1.webp') ?>">

  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= htmlspecialchars($title ?? 'Web Infotech') ?>">
  <meta name="twitter:description" content="<?= htmlspecialchars($description ?? '') ?>">
  <meta name="twitter:image" content="<?= asset($og_image ?? 'assets/image/logo-1.webp') ?>">

  <!-- JSON-LD structured data: each page can override $schema, falls back to Organization -->
  <script type="application/ld+json">
    <?= $schema ?? json_encode([
      "@context" => "https://schema.org",
      "@type"    => "Organization",
      "name"     => "Web Infotech",
      "url"      => "https://" . $_SERVER['HTTP_HOST'],
      "logo"     => asset('assets/image/logo-1.webp'),
    ], JSON_UNESCAPED_SLASHES) ?>
  </script>

  <link rel="icon" type="image/webp" sizes="32x32" href="<?= asset('assets/image/fav.webp') ?>">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- CSS: boilerplate style.css (replace with your new redesign files) -->
  <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
  <link rel="stylesheet" href="<?= asset('assets/css/whatsapp.css') ?>">
   <link rel="stylesheet" href="<?= asset('assets/css/header.css') ?>">
  <?php if (!empty($extra_css)): foreach ((array) $extra_css as $css): ?>
    <link rel="stylesheet" href="<?= asset('assets/css/' . $css) ?>">
  <?php endforeach; endif; ?>

</head>






<body>


  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NHS9D9P"
      height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->





<?php
/*
 * Site header + mega menus (included inside includes/header.php, right after the GTM noscript).
 * Each item: [title, description, url, font-awesome icon, tone]
 * Tones: green, orange, blue, purple, cyan, pink, indigo, slate
 */

/* ---------- PRODUCTS (two columns) ---------- */
$wi_prod_left = [
  ['Operation Management System',         'Operation & workflow management',                     '/products/operation-management',  'fa-diagram-project',     'cyan'],
  ['Enterprise Resource Planning Software','Unified inventory, billing, HRMS & accounts',        '/products/erp',                   'fa-building-columns',    'indigo'],
  ['SaaS Platform Development',           'Multi-tenant cloud engineering & billing',            '/products/saas-platforms',        'fa-cloud',               'purple'],
  ['E-Commerce',                          'High-conversion digital storefronts',                 '/products/ecommerce-solutions',   'fa-bag-shopping',        'orange'],
  ['CRM Software Build',                  'Lead pipelines, client CRM & sales workflows',        '/products/crm',                   'fa-users-gear',          'green'],
];

$wi_prod_right = [
  ['Customized Software Build',           'Tailored enterprise software & bespoke workflows',    '/products/custom-software',       'fa-layer-group',         'indigo'],
  ['Mobile Apps Development',             'Native iOS & Android mobile applications',            '/products/mobile-apps',           'fa-mobile-screen',       'blue'],
   ['School Management System',            'Campus management & fee governance',                  '/products/school-erp',            'fa-graduation-cap',      'green'],
  ['Website Development',                 'Bespoke corporate portals & web platforms',           '/products/web-development',       'fa-code',                'purple'],
  ['Website Redesign',                    'Modern UI/UX overhaul & Core Web Vitals speed',       '/products/web-development',       'fa-wand-magic-sparkles', 'pink'],

];

/* ---------- SOLUTIONS ---------- */
$wi_use_case = [
  ['Make a Operation Management System',  'Department workflows, approvals & asset control',     '/products/operation-management',  'fa-diagram-project',     'slate'],
  ['Build An ERP System',                 'Unified inventory, billing, HRMS & accounts',         '/products/erp',                   'fa-building-columns',    'purple'],
  ['Make a Mobile Application',           'Native iOS & Android cross-platform apps',            '/products/mobile-apps',           'fa-mobile-screen',       'cyan'],
   ['Make a Custom Software',              'Tailored enterprise business logic & systems',        '/products/custom-software',       'fa-layer-group',         'indigo'],
    ['Make a E-Commerce Store',             'High-conversion online retail storefronts',           '/products/ecommerce-solutions',   'fa-bag-shopping',        'orange'],
  ['Make a Website',                      'Bespoke corporate web portals & redesign',            '/products/web-development',       'fa-globe',               'purple'],
  
  
];

$wi_org = [
  ['For Educational Institutions',        'Schools, colleges, universities & academies',         '/products',                       'fa-graduation-cap',      'blue'],
  ['For HORECA',                          'Hotels, restaurants, cafes & food catering',          '/products',                       'fa-utensils',            'orange'],
  ['For Medical Institution',             'Hospitals, clinics, diagnostics & telemedicine',      '/products',                       'fa-stethoscope',         'pink'],
  ['For MSME Business',                   'Fast-growth small & medium enterprises',              '/products',                       'fa-briefcase',           'cyan'],
  ['For Large Enterprise',                'Multi-department governance, ERP & security',         '/products',                       'fa-building',            'purple'],
  ['For Industry',                        'Manufacturing plants, assembly & supply lines',       '/products',                       'fa-industry',            'slate'],
];

if (!function_exists('wi_item')) {
  function wi_item(array $i): void { ?>
    <a class="wi-item" href="<?= htmlspecialchars($i[2]) ?>">
      <span class="wi-chip wi-tone-<?= $i[4] ?>"><i class="fa-solid <?= $i[3] ?>" aria-hidden="true"></i></span>
      <span class="wi-item__text">
        <span class="wi-item__title"><?= htmlspecialchars($i[0]) ?></span>
        <span class="wi-item__desc"><?= htmlspecialchars($i[1]) ?></span>
      </span>
    </a>
  <?php }
}
?>

<header class="wi-header" id="site-header">
  <div class="wi-header__inner">

    <a class="wi-logo" href="/" aria-label="Web Infotech home">
      <img src="<?= asset('assets/image/logo-1.webp') ?>" alt="Web Infotech" width="160" height="40">
    </a>

    <button class="wi-burger" id="wi-burger" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="wi-nav">
      <span></span><span></span><span></span>
    </button>

    <nav class="wi-nav" id="wi-nav" aria-label="Main">
      <ul class="wi-nav__list">

        <!-- PRODUCTS -->
        <li class="wi-has-mega">
          <button class="wi-nav__trigger" type="button" aria-expanded="false" aria-controls="wi-mega-products">
            Products <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
          </button>
          <div class="wi-mega wi-mega--products" id="wi-mega-products">
            <div class="wi-mega__top">
              <div class="wi-mega__col">
                <?php foreach ($wi_prod_left as $i) wi_item($i); ?>
              </div>
              <div class="wi-mega__col wi-mega__col--side">
                <?php foreach ($wi_prod_right as $i) wi_item($i); ?>
              </div>
            </div>
            <div class="wi-mega__bottom">
              <a class="wi-mega__footer-link" href="/products">
                <div class="wi-mega__footer-left">
                  <span class="wi-chip wi-tone-indigo"><i class="fa-solid fa-shapes" aria-hidden="true"></i></span>
                  <div class="wi-item__text">
                    <span class="wi-item__title">All Products</span>
                    <span class="wi-item__desc">View all products &amp; software suites on a single page</span>
                  </div>
                </div>
                <span class="wi-mega__view-all">View All <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </a>
            </div>
          </div>
        </li>

        <!-- SOLUTIONS -->
        <li class="wi-has-mega">
          <button class="wi-nav__trigger" type="button" aria-expanded="false" aria-controls="wi-mega-solutions">
            Solutions <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
          </button>
          <div class="wi-mega wi-mega--solutions" id="wi-mega-solutions">
            <div class="wi-mega__top">
              <div class="wi-mega__col">
                <p class="wi-label">By Use Case</p>
                <?php foreach ($wi_use_case as $i) wi_item($i); ?>
              </div>
              <div class="wi-mega__col wi-mega__col--side">
                <p class="wi-label">By Organisation</p>
                <?php foreach ($wi_org as $i) wi_item($i); ?>
              </div>
            </div>
          </div>
        </li>

      </ul>

      <div class="wi-actions">
        <a class="wi-btn wi-btn--ghost" href="/schedule-a-meeting">Schedule a Meeting</a>
        <a class="wi-btn wi-btn--solid" href="/contact">Contact Us</a>
      </div>
    </nav>

  </div>
</header>


  <!-- MAIN -->
  <main id="main">