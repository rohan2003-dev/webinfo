<?php
$title       = 'Our Services | MyCompany';
$description = 'Explore the services we offer, including custom software and web development.';
require __DIR__ . '/includes/header.php';
?>

<section class="page-header">
  <h1>Our Services</h1>
</section>

<section class="cards">
  <div class="card">
    <h3><a href="/service/custom-software">Custom Software Development</a></h3>
    <p>From internal tools to full platforms, built to your spec.</p>
  </div>
  <div class="card">
    <h3><a href="/service/web-development">Web Development</a></h3>
    <p>Marketing sites, business sites, and web apps — fast and SEO-ready.</p>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
