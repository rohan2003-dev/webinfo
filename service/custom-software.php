<?php
$title       = 'Custom Software Development | MyCompany';
$description = 'We design, build, and maintain custom software tailored to your business needs.';
$extra_css   = 'custom-software.css'; // loads assets/css/custom-software.css on this page only
require __DIR__ . '/../includes/header.php';
?>

<section class="page-header">
  <h1>Custom Software Development</h1>
</section>

<section class="content">
  <p>This page lives at <code>/service/custom-software</code> — a clean, nested
     URL with no <code>.php</code> anywhere, thanks to a simple <code>.htaccess</code> rule.</p>
  <p>We design and build custom software tailored to how your business actually
     runs: internal dashboards, booking systems, automation tools, and more.</p>
  <ul>
    <li>Requirements &amp; planning</li>
    <li>Design &amp; development</li>
    <li>Testing &amp; deployment</li>
    <li>Ongoing support</li>
  </ul>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
