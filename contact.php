<?php

$title       = 'Contact Web Infotech | Custom Software & Web Development in Guwahati';
$description = 'Contact Web Infotech in Guwahati, Assam for custom software development, website development, digital marketing, and technology solutions tailored to your business.';
$extra_css   = 'contact.css';

require __DIR__ . '/includes/header.php';

?>

<!-- ==========================================================
     HERO + CONTACT FORM
     ========================================================== -->
<section class="wc-hero" aria-label="Contact Web Infotech">
  <div class="wc-wrap wc-layout">

    <!-- Left: hero copy -->
    <div class="wc-hero__copy">
      <nav class="wc-crumb" aria-label="Breadcrumb">
        <ol>
          <li><a href="/">Home</a></li>
          <li aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></li>
          <li><span aria-current="page">Contact Us</span></li>
        </ol>
      </nav>

      <span class="wc-tag">Let’s Talk</span>
      <h1>Let’s build something <span>that moves your<br>business forward.</span></h1>
      <p>Have a project in mind, need custom software, website, mobile apps or looking to improve your digital presence? Tell us what you’re working on and our team will get back to you.</p>

      <div class="wc-info" id="contact-section">
        <span class="wc-tag">Contact Information</span>
        <h2>We’re here to <span>help.</span></h2>
        <p class="wc-info__lead">Reach out to Web Infotech.</p>

        <ul class="wc-list">
          <li class="wc-item">
            <span class="wc-chip wc-t-purple"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
            <div>
              <span class="wc-item__label">Address</span>
              <p>3rd Floor, House No. - 03, Rajbari Path,<br> Dispur, Christian Basti, Guwahati, Assam 781005</p>
            </div>
          </li>

          <li class="wc-item">
            <span class="wc-chip wc-t-orange"><i class="fa-solid fa-envelope" aria-hidden="true"></i></span>
            <div>
              <span class="wc-item__label">E-mail</span>
              <a href="mailto:info@webinfotech.net.in">info@webinfotech.net.in</a>
              <a href="mailto:webinfotech014@gmail.com">webinfotech014@gmail.com</a>
            </div>
          </li>

          <li class="wc-item">
            <span class="wc-chip wc-t-green"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
            <div>
              <span class="wc-item__label">Phone</span>
              <a href="tel:+917086030335">+91-7086030335</a>
              <a href="tel:+919706868355">+91-9706868355</a>
            </div>
          </li>
        </ul>
      </div>
    </div>

    <!-- Right: Form -->
    <div class="wc-card">
      <span class="wc-tag">Start a Conversation</span>
      <h2>Tell us about <span>your project.</span></h2>
      <p class="wc-card__lead">Fill out the form below and we’ll get in touch with you.</p>

      <form id="contactForm" class="contact-form">
        <input type="text" name="website" style="position:absolute; left:-9999px;" tabindex="-1" autocomplete="off">

        <div class="wc-grid">

          <div class="wc-field">
            <label for="name">Your Name</label>
            <div class="wc-input">
              <i class="fa-regular fa-user" aria-hidden="true"></i>
              <input type="text" id="name" name="name" placeholder="Enter your name" autocomplete="name" required>
            </div>
          </div>

          <div class="wc-field">
            <label for="email">Email Address</label>
            <div class="wc-input">
              <i class="fa-regular fa-envelope" aria-hidden="true"></i>
              <input type="email" id="email" name="email" placeholder="you@example.com" autocomplete="email" required>
            </div>
          </div>

          <div class="wc-field">
            <label for="phone">Phone Number</label>
            <div class="wc-input">
              <i class="fa-solid fa-phone" aria-hidden="true"></i>
              <input type="tel" id="phone" name="phone" placeholder="+91 XXXXX XXXXX" autocomplete="tel">
            </div>
          </div>

          <div class="wc-field">
            <label for="company">Company / Business</label>
            <div class="wc-input">
              <i class="fa-regular fa-building" aria-hidden="true"></i>
              <input type="text" id="company" name="company" placeholder="Your company name" autocomplete="organization">
            </div>
          </div>

          <div class="wc-field wc-field--full">
            <label for="service">What do you need?</label>
            <div class="wc-input wc-input--select">
              <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
              <select id="service" name="service" required>
                <option value="" selected disabled>Select a service</option>
                <option value="custom-software-development">Custom Software Development</option>
                <option value="website-development">Website Development</option>
                <option value="digital-marketing">Digital Marketing</option>
                <option value="other">Other</option>
              </select>
            </div>
          </div>

          <div class="wc-field wc-field--full">
            <label for="message">Tell us about your project</label>
            <div class="wc-input wc-input--area">
              <i class="fa-regular fa-message" aria-hidden="true"></i>
              <textarea id="message" name="message" rows="6" placeholder="Tell us about your requirements, goals, timeline or anything else we should know..." required></textarea>
            </div>
          </div>

        </div>

        <div class="cf-turnstile" data-sitekey="<?= htmlspecialchars(TURNSTILE_SITE_KEY) ?>" data-theme="light" style="margin-top:1rem;"></div>

        <div class="wc-foot">
          <p><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Your information is kept private and used only to respond to your enquiry.</p>
          <button type="submit" class="contact-submit">
            <span>Send Enquiry</span>
            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
          </button>
        </div>
      </form>
    </div>

  </div>
</section>
<div id="formToast" class="form-toast" role="status" aria-live="polite"></div>


<!-- ==========================================================
     MAP
     ========================================================== -->
<section class="wc-map" aria-label="Web Infotech office location">
  <div class="wc-wrap">

    <div class="wc-map__head">
      <div>
        <span class="wc-tag">Find Us</span>
        <h2>Visit our <span>Guwahati office.</span></h2>
        <p>We’re located in Dispur, Christian Basti, Guwahati, Assam. Get directions to our office directly through Google Maps.</p>
      </div>
      <a class="wc-btn" href="https://maps.app.goo.gl/DttAaejZ5Eftz8AV9" target="_blank" rel="noopener noreferrer">
        <i class="fa-solid fa-diamond-turn-right" aria-hidden="true"></i> Get Directions
      </a>
    </div>

    <div class="wc-map__card">
      <div class="wc-map__frame">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3581.397511162602!2d91.782495!3d26.1511805!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x375a593aa90f7a7d%3A0x2532da64bdc5134f!2sWeb%20Infotech%20Guwahati!5e0!3m2!1sen!2sin!4v1795175975758!5m2!1sen!2sin"
                title="Web Infotech Guwahati office location" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
      </div>
      <div class="wc-map__foot">
        <span class="wc-chip wc-t-purple"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
        <div>
          <strong>Web Infotech Guwahati</strong>
          <span>3rd Floor, House No. - 03, Rajbari Path, Dispur, Ganeshguri, Guwahati, Assam 781005</span>
        </div>
      </div>
    </div>

  </div>
</section>


<!-- ==========================================================
     CAREERS
     ========================================================== -->
<section class="wc-careers" aria-label="Careers at Web Infotech">
  <div class="wc-wrap">
    <div class="wc-careers__card">
      <div>
        <span class="wc-tag wc-tag--dark">Careers</span>
        <h2>Want to join the <span>Web Infotech team?</span></h2>
        <p>Explore upcoming opportunities and become a part of our future team.</p>
      </div>
      <div class="wc-careers__contact">
        <a href="tel:9181042466"><i class="fa-solid fa-phone" aria-hidden="true"></i> 9181042466</a>
        <a href="mailto:hr@webinfotech.net.in"><i class="fa-solid fa-envelope" aria-hidden="true"></i> hr@webinfotech.net.in</a>
      </div>
    </div>
  </div>
</section>


<script>
    function showFormToast(success, message) {
        var toast = document.getElementById('formToast');
        toast.innerHTML =
            '<span class="form-toast__icon ' + (success ? 'success' : 'error') + '">' +
            '<i class="fa-solid fa-' + (success ? 'check' : 'xmark') + '" aria-hidden="true"></i>' +
            '</span>' +
            '<span class="form-toast__message">' + message + '</span>';
        toast.classList.add('show');
        clearTimeout(window._formToastTimer);
        window._formToastTimer = setTimeout(function() {
            toast.classList.remove('show');
        }, 4000);
    }

    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();
        var form = e.target;
        var fd = new FormData(form);
        if (!fd.get('cf-turnstile-response')) {
            showFormToast(false, 'Please complete the security check.');
            return;
        }
        var submitBtn = form.querySelector('.contact-submit');
        var btnLabel = submitBtn.querySelector('span');

        submitBtn.disabled = true;
        btnLabel.textContent = 'Sending...';

        fetch('/ajax/send-contact', {
                method: 'POST',
                body: fd
            })
            .then(function(res) {
                return res.json();
            })
            .then(function(data) {
                showFormToast(data.success, data.message);
                if (data.success) form.reset();
            })
            .catch(function() {
                showFormToast(false, 'Network error. Please try again or WhatsApp us directly.');
            })
            .finally(function() {
                submitBtn.disabled = false;
                btnLabel.textContent = 'Send Enquiry';
                if (window.turnstile) { try { turnstile.reset(form.querySelector('.cf-turnstile')); } catch (err) {} }
            });
    });
</script>

<style>
    /* ===== Contact page (prefix wc-) ===== */
.wc-hero, .wc-main, .wc-map, .wc-careers { --ink:#0c0c0c; --mut:#5f6673; --line:#e6e7ec; --g:linear-gradient(90deg,#7c3aed,#c24fd6 55%,#f97b3d);
  font-family:"Inter",sans-serif; color:var(--ink); }
.wc-hero *, .wc-main *, .wc-map *, .wc-careers * { box-sizing:border-box; }
.wc-wrap { max-width:1200px; margin:0 auto; padding:0 1.5rem; }

/* shared bits */
.wc-tag { display:inline-block; padding:.35rem .9rem; border-radius:999px; background:#fff; border:1px solid var(--line);
  font-family:"DM Mono",monospace; font-size:.7rem; letter-spacing:.14em; text-transform:uppercase; color:#7c3aed; }
.wc-tag--dark { background:rgba(255,255,255,.1); border-color:rgba(255,255,255,.2); color:#e7e1f3; }
.wc-hero h1, .wc-main h2, .wc-map h2, .wc-careers h2 { font-family:"Plus Jakarta Sans",sans-serif; line-height:1.12; font-weight:700; letter-spacing:-.02em; }
.wc-hero h1 span, .wc-main h2 span, .wc-map h2 span, .wc-careers h2 span { background:var(--g); -webkit-background-clip:text; background-clip:text; color:transparent; }
.wc-chip { display:inline-flex; align-items:center; justify-content:center; flex:none; width:44px; height:44px; border-radius:14px; font-size:1rem; }
.wc-t-purple { background:#f1e8ff; color:#7c3aed; } .wc-t-orange { background:#fff1e0; color:#f08a1c; } .wc-t-green { background:#e6f7ef; color:#16a368; }
.wc-btn { display:inline-flex; align-items:center; justify-content:center; gap:.55rem; padding:.9rem 1.5rem; border-radius:999px; background:var(--g); color:#fff;
  font:600 .9rem "Inter",sans-serif; text-decoration:none; box-shadow:0 10px 24px rgba(160,70,210,.3); transition:transform .15s; }
.wc-btn:hover { transform:translateY(-2px); }
.wc-btn:focus-visible, .wc-info a:focus-visible, .wc-crumb a:focus-visible, .contact-submit:focus-visible { outline:2px solid #7c3aed; outline-offset:3px; }
.wc-btn--light { background:#fff; color:#0c0c0c; box-shadow:none; }
.wc-btn i { font-size:.75rem; }

/* Hero */
.wc-hero { padding:clamp(28px,5vw,56px) 0 clamp(40px,6vw,72px);
  background:linear-gradient(180deg,#fff0ea,#fff7f3 60%,#f3f3f3); }
.wc-crumb { margin-bottom:2rem; }
.wc-crumb ol { display:flex; flex-wrap:wrap; align-items:center; gap:.6rem; list-style:none; }
.wc-crumb a, .wc-crumb span { font-size:.82rem; font-weight:600; color:var(--mut); text-decoration:none; }
.wc-crumb a:hover { color:var(--ink); }
.wc-crumb i { font-size:.6rem; color:#c24fd6; }
.wc-hero h1 { max-width:none; margin:1.1rem 0 1rem; font-size:clamp(1.9rem,3.3vw,2.75rem); min-height:0; }
.wc-hero h1 span { display:block; }
.wc-hero__copy > p { max-width:52ch; margin-bottom:1.25rem; font-size:clamp(1rem,1.4vw,1.08rem); line-height:1.7; color:#3d4048; }

/* Main layout */
.wc-layout { display:grid; grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr); gap:clamp(2.5rem,6vw,5.5rem); align-items:start; }

/* Info */
.wc-hero__copy .wc-info { margin-top:2rem; }
.wc-info h2 { margin:.85rem 0 .6rem; font-size:clamp(1.5rem,2.5vw,2rem); }
.wc-card h2 { margin:1rem 0 .8rem; font-size:clamp(1.8rem,3.4vw,2.5rem); }
.wc-info__lead, .wc-card__lead { font-size:.95rem; line-height:1.6; color:var(--mut); }
.wc-list { display:grid; gap:1rem; margin:1.25rem 0 0; list-style:none; border-top:0; }
.wc-item { display:flex; gap:1rem; padding:0; border-bottom:0; }
.wc-item__label { display:block; margin-bottom:.3rem; font-family:"DM Mono",monospace; font-size:.66rem; letter-spacing:.12em; text-transform:uppercase; color:#8a8f98; }
.wc-item p, .wc-item a { display:block; font-size:.95rem; line-height:1.6; color:#2b3340; text-decoration:none; }
.wc-item a { font-weight:600; width:fit-content; }
.wc-item a:hover { color:#7c3aed; }
.wc-note { padding:1.1rem 1.25rem; border-radius:18px; border:1px solid #eee4f6; background:linear-gradient(135deg,#faf5ff,#fff6f0); }
.wc-note strong, .wc-note span { display:block; }
.wc-note strong { margin-bottom:.2rem; font-family:"Plus Jakarta Sans",sans-serif; font-size:.95rem; }
.wc-note span { font-size:.85rem; line-height:1.5; color:var(--mut); }

/* Form card */
.wc-card { position:sticky; top:96px; width:100%; max-width:580px; margin-left:auto; padding:clamp(1.5rem,3.5vw,2.6rem); border-radius:28px; background:#fff; border:1px solid var(--line);
  box-shadow:0 24px 60px -30px rgba(60,30,90,.3); }
.wc-card__lead { margin-bottom:1.8rem; }
.wc-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:1.1rem; }
.wc-field { min-width:0; }
.wc-field--full { grid-column:1 / -1; }
.wc-field label { display:block; margin-bottom:.45rem; font-size:.78rem; font-weight:600; color:var(--ink); }

.wc-input { position:relative; }
.wc-input > i { position:absolute; top:50%; left:1rem; transform:translateY(-50%); z-index:1; font-size:.85rem; color:#8d96a5;
  pointer-events:none; transition:color .2s; }
.wc-input--area > i { top:1.15rem; transform:none; }
.wc-input input, .wc-input select, .wc-input textarea { width:100%; border:1px solid var(--line); border-radius:14px; outline:0; background:#f7f7fa;
  font:.92rem "Inter",sans-serif; color:var(--ink); transition:border-color .2s, box-shadow .2s, background .2s; }
.wc-input input, .wc-input select { height:52px; padding:0 1rem 0 2.7rem; }
.wc-input textarea { min-height:150px; padding:1rem 1rem 1rem 2.7rem; line-height:1.65; resize:vertical; }
.wc-input input::placeholder, .wc-input textarea::placeholder { color:#9aa1ae; }
.wc-input:focus-within > i { color:#7c3aed; }
.wc-input input:focus, .wc-input select:focus, .wc-input textarea:focus { border-color:#7c3aed; background:#fff; box-shadow:0 0 0 4px rgba(124,58,237,.12); }
.wc-input select { appearance:none; -webkit-appearance:none; cursor:pointer; padding-right:2.6rem;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%238d96a5' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
  background-repeat:no-repeat; background-position:right 1rem center; }

.wc-foot { display:flex; align-items:center; justify-content:space-between; gap:1.25rem; margin-top:1.6rem; }
.wc-foot p { max-width:360px; font-size:.76rem; line-height:1.6; color:#8a8f98; }
.wc-foot p i { margin-right:.35rem; color:#7c3aed; }
.contact-submit { display:inline-flex; align-items:center; justify-content:center; gap:.6rem; flex:none; padding:.95rem 1.7rem; border:0; border-radius:999px;
  background:var(--g); color:#fff; font:600 .92rem "Inter",sans-serif; cursor:pointer; box-shadow:0 10px 24px rgba(160,70,210,.3);
  transition:transform .15s, opacity .2s; }
.contact-submit:hover { transform:translateY(-2px); }
.contact-submit:disabled { opacity:.65; cursor:wait; transform:none; }
.contact-submit i { font-size:.75rem; }

/* Map */
.wc-map { padding:clamp(40px,6vw,72px) 0 clamp(40px,6vw,80px); }
.wc-map__head { display:flex; flex-wrap:wrap; align-items:flex-end; justify-content:space-between; gap:1.5rem; margin-bottom:2rem; }
.wc-map__head > div { max-width:620px; }
.wc-map h2 { margin:1rem 0 .8rem; font-size:clamp(1.8rem,3.4vw,2.5rem); }
.wc-map__head p { font-size:.98rem; line-height:1.7; color:var(--mut); }
.wc-map__card { overflow:hidden; border-radius:28px; background:#fff; border:1px solid var(--line); box-shadow:0 24px 60px -30px rgba(60,30,90,.3); }
.wc-map__frame { height:clamp(300px,42vw,440px); background:#ededf0; }
.wc-map__frame iframe { display:block; width:100%; height:100%; border:0; }
.wc-map__foot { display:flex; align-items:center; gap:1rem; padding:1.1rem 1.4rem; border-top:1px solid var(--line); }
.wc-map__foot strong, .wc-map__foot span { display:block; }
.wc-map__foot strong { margin-bottom:.15rem; font-family:"Plus Jakarta Sans",sans-serif; font-size:.95rem; }
.wc-map__foot span:not(.wc-chip) { font-size:.84rem; line-height:1.5; color:var(--mut); }

/* Careers */
.wc-careers { padding:0 0 clamp(48px,7vw,96px); }
.wc-careers__card { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:1.5rem 2rem; padding:clamp(1.8rem,4vw,3rem);
  border-radius:32px; color:#fff;
  background:radial-gradient(circle at 20% 0%,#7c3aed 0%,transparent 55%),radial-gradient(circle at 90% 100%,#f97b3d 0%,transparent 55%),#1b1030; }
.wc-careers h2 { margin:1rem 0 .6rem; font-size:clamp(1.6rem,3.4vw,2.3rem); color:#fff; }
.wc-careers h2 span { background:linear-gradient(90deg,#d9b8ff,#ffc29a); -webkit-background-clip:text; background-clip:text; color:transparent; }
.wc-careers p { max-width:46ch; font-size:.98rem; line-height:1.6; color:#e7e1f3; }
.wc-careers__contact { display:flex; flex-direction:column; gap:.65rem; }
.wc-careers__contact a { display:inline-flex; align-items:center; gap:.6rem; color:#fff; font-size:1rem; font-weight:600; text-decoration:none; }
.wc-careers__contact a:hover { color:#ffc29a; text-decoration:underline; }
.wc-careers__contact i { color:#d9b8ff; }

/* Toast (success / error message) */
.form-toast { position:fixed; left:50%; bottom:-100px; transform:translateX(-50%); display:flex; align-items:center; gap:12px;
  min-width:280px; max-width:90vw; padding:14px 18px; border-radius:16px; background:#fff; box-shadow:0 12px 40px rgba(0,0,0,.18);
  z-index:100000; transition:bottom .35s cubic-bezier(.34,1.56,.64,1); }
.form-toast.show { bottom:24px; }
.form-toast__icon { display:flex; align-items:center; justify-content:center; flex-shrink:0; width:34px; height:34px; border-radius:50%; color:#fff; font-size:15px; }
.form-toast__icon.success { background:#22c55e; }
.form-toast__icon.error { background:#ef4444; }
.form-toast__message { font-size:.88rem; line-height:1.4; color:#1e293b; }

/* Responsive */
@media (max-width:991px) {
  .wc-layout { grid-template-columns:1fr; gap:2.5rem; }
  .wc-card { position:static; top:auto; max-width:none; margin-left:0; }
  .wc-info { max-width:640px; }
}
@media (max-width:640px) {
  .wc-wrap { padding:0 1rem; }
  .wc-grid { grid-template-columns:1fr; }
  .wc-field--full { grid-column:auto; }
  .wc-foot { flex-direction:column; align-items:stretch; }
  .wc-foot p { max-width:none; }
  .contact-submit, .wc-map__head .wc-btn, .wc-careers .wc-btn { width:100%; }
  .wc-card, .wc-careers__card, .wc-map__card { border-radius:22px; }
  .wc-map__foot { padding:1rem; }
}
@media (max-width:480px) {
  .form-toast { left:12px; right:12px; transform:none; min-width:0; }
  .form-toast.show { bottom:16px; }
}
@media (prefers-reduced-motion:reduce) {
  .wc-btn, .contact-submit, .form-toast { transition:none; }
}
</style>

<?php require __DIR__ . '/includes/footer.php'; ?>