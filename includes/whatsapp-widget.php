<?php
/*
 * Floating WhatsApp chat widget.
 * Include once, in includes/footer.php, before </body>:
 *   <?php require __DIR__ . '/whatsapp-widget.php'; ?>
 *
 * Optional: a page can set  $wa_topic = 'School Management System';
 * before including header.php, and the direct-chat message will mention it.
 */
$wa_phone = '917086030335';   // country code + number, digits only (no + or spaces)
?>
<div class="ww" id="wwRoot" data-phone="<?= htmlspecialchars($wa_phone, ENT_QUOTES) ?>" data-topic="<?= htmlspecialchars($wa_topic ?? '', ENT_QUOTES) ?>">

  <div class="ww-panel" id="wwPanel" role="dialog" aria-label="Chat with Web Infotech on WhatsApp" aria-hidden="true" tabindex="-1">
    <div class="ww-head">
      <span class="ww-head__title"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Chat with us</span>
      <button type="button" class="ww-close" id="wwClose" aria-label="Close chat"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
    </div>
    <div class="ww-body" id="wwBody" aria-live="polite"></div>
    <div class="ww-foot" id="wwFoot"></div>
  </div>

  <div class="ww-actions">
    <a class="ww-call" href="tel:+917086030335" aria-label="Call +91 70860 30335">
      <span class="ww-call__icon"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
      <span class="ww-launcher__text"><small>Call Us</small><b>+91 70860 30335</b></span>
      <span class="ww-call__go"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
    </a>

    <button type="button" class="ww-launcher" id="wwLauncher" aria-expanded="false" aria-controls="wwPanel" aria-label="Chat with us on WhatsApp">
      <span class="ww-launcher__icon"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></span>
      <span class="ww-launcher__text"><small>Need help?</small><b>Chat with us</b></span>
      <span class="ww-launcher__go"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
    </button>
  </div>

</div>
<script src="<?= asset('assets/js/whatsapp.js') ?>" defer></script>