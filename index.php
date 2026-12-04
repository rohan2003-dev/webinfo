<?php
$__reqPath = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
if ($__reqPath !== '' && $__reqPath !== 'index.php' && strpos($__reqPath, '..') === false) {
    if (is_file(__DIR__ . '/' . $__reqPath . '.php')) {
        require __DIR__ . '/' . $__reqPath . '.php';
        exit;
    }
    if (is_dir(__DIR__ . '/' . $__reqPath) && is_file(__DIR__ . '/' . $__reqPath . '/index.php')) {
        require __DIR__ . '/' . $__reqPath . '/index.php';
        exit;
    }
}

$extra_css   = 'new.css';

require __DIR__ . '/includes/header.php';
?>



<section class="wh-hero">
  <div class="wh-hero__inner">

    <!-- Left: copy -->
    <div class="wh-copy">
      <p class="wh-badge"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Web Infotech · Built to evolve · Est. 2014 · Guwahati, Assam</p>

      <h1 class="wh-title">Building Software That Evolves with your Business & makes your System <span>Faster, Smarter, Efficient & Scalable</span></h1>

      <p class="wh-lead">We turn complex business operations into scalable custom software, intelligent ERPs, and high-performance digital products engineered to evolve with your business.</p>

      <div class="wh-actions">
        <a href="/schedule-a-meeting" class="wh-btn wh-btn--primary" style="width: 100%;">Schedule a Meeting <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
      </div>

      <div class="wh-trust">
        <small>Trusted by teams at</small>
        <span>ITC</span><span>NITI Aayog</span><span>Indian Railways</span><span>APDCL</span> 
      </div>

      <ul class="wh-checks">
        <li><i class="fa-solid fa-check" aria-hidden="true"></i>100% Tailored Workflows</li>
        <li><i class="fa-solid fa-check" aria-hidden="true"></i>Full Source Code Ownership</li>
        <li><i class="fa-solid fa-check" aria-hidden="true"></i>Zero Perpetual License Fees</li>
        <li><i class="fa-solid fa-check" aria-hidden="true"></i>Zero Hidden Cost</li>
      </ul>
    </div>

    <!-- Right: tabbed card (filled by JS) -->
    <div class="wh-card" id="whCard">
      <span class="wh-card__progress" id="whProgress" aria-hidden="true"></span>
      <div class="wh-tabs" role="tablist" aria-label="Product categories" id="whTabs"></div>
      <div id="whPanels"></div>
    </div>

  </div>
</section>


<section class="ws-stats" id="wsStats">
  <div class="ws-stats__inner">

<div class="ws-grid">
    <div class="ws-stat">
        <div class="ws-num"><span class="ws-count" data-to="12">12</span>+ Years</div>
        <div class="ws-label">In Business</div>
        <div class="ws-desc">Founded in 2014 in Guwahati</div>
    </div>

    <div class="ws-stat">
        <div class="ws-num"><span class="ws-count" data-to="3000">3000</span>+</div>
        <div class="ws-label">Projects Delivered</div>
        <div class="ws-desc">Software, web &amp; mobile platforms</div>
    </div>

    <div class="ws-stat">
        <div class="ws-num"><span class="ws-count" data-to="100">100</span>%</div>
        <div class="ws-label">Secure Build & Data Protection</div>
        <div class="ws-desc">Advanced security with protected data and safe transactions.</div>
    </div>
</div>

    <div class="ws-rated">
      <a href="https://share.google/ySk48vkYvQKxIbqgS" target="_blank" rel="noopener" class="ws-google">
        <span class="ws-google__label">Rated on</span>
        <span class="ws-google__brand">Google Reviews <i class="ws-dot" aria-hidden="true"></i></span>
        <br>
        <span class="ws-stars" aria-hidden="true">
          <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star-half-stroke"></i>
        </span>
        <span class="ws-google__num"><span class="ws-count" data-to="4.9" data-decimals="1">4.9</span> Rating</span>
      </a>

      <a href="https://techbehemoths.com/company/web-infotech-guwahati" target="_blank" rel="noopener" class="ws-tb" data-techbehemoths-verification>
        <img src="https://cdn.techbehemoths.com/public/static/validation/tb-verified-logo.svg" alt="TechBehemoths Verification" width="150" height="48" loading="lazy">
      </a>
    </div>

  </div>
</section>




<section id="clients-section" aria-label="Our clients">
  <div class="clients-heading">
    <span class="cs-tag">Our Clients</span>
    <h2>Built for <span>3600</span> Businesses and Counting</h2>
  </div>

  <div class="clients-marquee-wrap">
    <div class="clients-row">
      <div class="clients-track clients-track-rtl" id="clientsRow1"></div>
    </div>
  </div>
</section>


<section class="wi-prod" id="products">
  <div class="wi-prod__inner">
    <div class="wi-prod__head">
      <h2 class="wi-prod__title">Our Products &amp; <span>Core Solutions</span></h2>
      <p class="wi-prod__lead">Tailor-made software solutions, engineered around your actual business operations,<br> not rigid off-the-shelf templates.</p>
    </div>

    <div class="wi-tabs" id="wiPList" role="tablist" aria-label="Products"></div>
    <article class="wi-pstage" id="wiPDetail" role="tabpanel" aria-live="polite"></article>

    <noscript>
      <ul>
        <li><a href="/products/operation-management">OMS - Operation Management System</a></li>
        <li><a href="/products/school-erp">School Management System</a></li>
        <li><a href="/products/erp">ERP - Enterprise Resource Planning</a></li>
        <li><a href="/products/crm">CRM - Customer Relationship Management</a></li>
        <li><a href="/products/ecommerce-solutions">E-Commerce Platforms</a></li>
        <li><a href="/products/saas-platforms">SaaS - Software as a Service</a></li>
        <li><a href="/products/web-development">Website Development &amp; Redesign</a></li>
        <li><a href="/products/mobile-apps">Mobile App Development (iOS &amp; Android)</a></li>
      </ul>
    </noscript>
  </div>
</section>


<section class="wi-cs" id="case-studies">
  <div class="wi-cs__inner">
    <div class="wi-cs__head">
      <div class="wi-cs__intro">
        <p class="wi-cs__kicker">Production Portfolio</p>
        <h2 class="wi-cs__title">Featured Results &amp; <span>Case Studies</span></h2>
        <p class="wi-cs__lead">Measurable impact delivered for institutional pioneers, government organizations, and high-growth enterprises.</p>
      </div>
      <div class="wi-cs__filters" id="wiCsFilters" role="group" aria-label="Filter case studies"></div>
    </div>
    <div class="wi-cs__grid" id="wiCsGrid"></div>
  </div>
</section>


<section class="wr" id="testimonials">
  <!-- Google "G" logo, defined once and reused in every card -->
  <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <symbol id="wr-g" viewBox="0 0 48 48">
      <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
      <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
      <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
      <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
    </symbol>
  </svg>

  <div class="wr__inner">

    <div class="wr__head">
      <div class="wr__intro">
        <h2 class="wr__title">Attributable Impact &amp; <span>Partner Endorsements</span></h2>
        <p class="wr__lead">Executive feedback directly tied to delivery timelines, system reliability, and business outcomes.</p>
      </div>

      <div class="wr__side">
        <a class="wr__google" href="https://share.google/ySk48vkYvQKxIbqgS" target="_blank" rel="noopener">
          <svg width="28" height="28" aria-hidden="true"><use href="#wr-g"/></svg>
          <span class="wr__score">
            <b>4.9</b>
            <span class="wr__stars" aria-hidden="true"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></span>
          </span>
          <small>Google Reviews</small>
        </a>
        <div class="wr__nav">
          <button type="button" id="wrPrev" aria-label="Previous reviews"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i></button>
          <button type="button" id="wrNext" aria-label="Next reviews"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
        </div>
      </div>
    </div>

    <div class="wr__track" id="wrTrack" role="region" aria-roledescription="carousel" aria-label="Client reviews" tabindex="0">

      <!-- REVIEW 1 -->
      <figure class="wr-card">
        <div class="wr-card__top">
          <span class="wr-avatar" aria-hidden="true">RS</span>
          <span class="wr-who">
            <span class="wr-name">R. K. Sharma</span>
            <span class="wr-role">Operations Director · FMCG Regional Logistics Network</span>
          </span>
          <svg class="wr-g" width="24" height="24" aria-hidden="true"><use href="#wr-g"/></svg>
        </div>
        <div class="wr-stars" aria-label="5 out of 5 stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
        <blockquote class="wr-quote">“Web Infotech understood our warehouse operational complexity immediately. The custom Order Management System they built reduced our order dispatch turnaround time by 65% and integrated directly with our accounts.”</blockquote>
        <figcaption class="wr-impact"><b>Impact:</b> 310% dispatch throughput increase</figcaption>
      </figure>

      <!-- REVIEW 2 -->
      <figure class="wr-card">
        <div class="wr-card__top">
          <span class="wr-avatar" aria-hidden="true">SW</span>
          <span class="wr-who">
            <span class="wr-name">Senior Welfare Officer</span>
            <span class="wr-role">Divisional Administration · Indian Railways Enterprise Division</span>
          </span>
          <svg class="wr-g" width="24" height="24" aria-hidden="true"><use href="#wr-g"/></svg>
        </div>
        <div class="wr-stars" aria-label="5 out of 5 stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
        <blockquote class="wr-quote">“The Quarters Allotment software designed by Web Infotech brought absolute transparency to our department. Employees can now track application status directly on their mobile phones with zero manual delays.”</blockquote>
        <figcaption class="wr-impact"><b>Impact:</b> Turnaround reduced from 45 days to 48 hours</figcaption>
      </figure>

      <!-- REVIEW 3 -->
      <figure class="wr-card">
        <div class="wr-card__top">
          <span class="wr-avatar" aria-hidden="true">NG</span>
          <span class="wr-who">
            <span class="wr-name">Nirmaan Guwahati</span>
            <span class="wr-role">2 reviews · 4 months ago</span>
          </span>
          <svg class="wr-g" width="24" height="24" aria-hidden="true"><use href="#wr-g"/></svg>
        </div>
        <div class="wr-stars" aria-label="5 out of 5 stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
        <blockquote class="wr-quote">“Excellent service for website designing and Google Business Profile setup. They created a modern, mobile-friendly website and optimized our GMB profile with complete business information. Very professional team with good support throughout the project.”</blockquote>
        <figcaption class="wr-impact"><b>Impact:</b> Modern mobile-friendly website &amp; optimized GMB profile</figcaption>
      </figure>
      <!-- REVIEW 4 -->
      <figure class="wr-card">
        <div class="wr-card__top">
          <span class="wr-avatar" aria-hidden="true">VC</span>
          <span class="wr-who">
            <span class="wr-name">VIBRANT CRYSTAL</span>
            <span class="wr-role">1 review · a year ago</span>
          </span>
          <svg class="wr-g" width="24" height="24" aria-hidden="true"><use href="#wr-g"/></svg>
        </div>
        <div class="wr-stars" aria-label="5 out of 5 stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
        <blockquote class="wr-quote">“Web Infotech did a great job developing our eCommerce website. The team was professional, responsive, and delivered on time. Very happy with the design and functionality. Highly recommended!”</blockquote>
        <figcaption class="wr-impact"><b>Impact:</b> Custom eCommerce website delivered on time</figcaption>
      </figure>
      <!-- REVIEW 3 -->
      <figure class="wr-card">
        <div class="wr-card__top">
          <span class="wr-avatar" aria-hidden="true">BB</span>
          <span class="wr-who">
            <span class="wr-name">Principal B. Barua</span>
            <span class="wr-role">Executive Director · Green Valley Educational Trust</span>
          </span>
          <svg class="wr-g" width="24" height="24" aria-hidden="true"><use href="#wr-g"/></svg>
        </div>
        <div class="wr-stars" aria-label="5 out of 5 stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
        <blockquote class="wr-quote">“Switching to Web Infotech’s School Management System eliminated fee calculation errors and saved our administrative staff over 20 hours each week during quarterly exam admissions.”</blockquote>
        <figcaption class="wr-impact"><b>Impact:</b> Zero fee leakages and 100% digital receipts</figcaption>
      </figure>

      <!-- REVIEW 5 -->
      <figure class="wr-card">
        <div class="wr-card__top">
          <span class="wr-avatar" aria-hidden="true">AV</span>
          <span class="wr-who">
            <span class="wr-name">Aivimart</span>
            <span class="wr-role">1 review · 2 years ago</span>
          </span>
          <svg class="wr-g" width="24" height="24" aria-hidden="true"><use href="#wr-g"/></svg>
        </div>
        <div class="wr-stars" aria-label="5 out of 5 stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
        <blockquote class="wr-quote">“I recently had the pleasure of working with Web Infotech for my website project. From the initial consultation to the final launch, their team exhibited exceptional professionalism and creativity. They not only understood my vision but also added their own innovative ideas to enhance the user experience and design. Thanks for the support”</blockquote>
        <figcaption class="wr-impact"><b>Impact:</b> Enhanced UX &amp; creative website launch</figcaption>
      </figure>

      <!-- REVIEW 6 -->
      <figure class="wr-card">
        <div class="wr-card__top">
          <span class="wr-avatar" aria-hidden="true">RR</span>
          <span class="wr-who">
            <span class="wr-name">Randhir Randhir</span>
            <span class="wr-role">3 reviews · a year ago</span>
          </span>
          <svg class="wr-g" width="24" height="24" aria-hidden="true"><use href="#wr-g"/></svg>
        </div>
        <div class="wr-stars" aria-label="5 out of 5 stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
        <blockquote class="wr-quote">“Web infotech is a good company for making a website. The price is very genuine. Service is also fast. The team is also very supportive. I must recommend this company for making websites”</blockquote>
        <figcaption class="wr-impact"><b>Impact:</b> Genuine pricing, fast delivery &amp; supportive team</figcaption>
      </figure>

      <!-- Add more: copy a whole <figure class="wr-card"> block and change the text. -->

    </div>
  </div>
</section>








<section class="hc" id="contact">
  <div class="hc__inner">

    <!-- Left: info -->
    <div class="hc__info">
      <p class="hc__kicker">Direct Inquiry Desk</p>
      <h2 class="hc__title">Let’s evolve your business with <span>intelligent technology.</span></h2>
      <p class="hc__lead">Visit our Guwahati office or submit your requirements below. Our senior solution engineers will contact you within 24 business hours.</p>

      <ul class="hc__list">
        <li>
          <span class="hc__chip hc-t-orange"><i class="fa-solid fa-envelope" aria-hidden="true"></i></span>
          <div><strong>Email Address</strong><a href="mailto:contact@webinfotech.net.in">info@webinfotech.net.in</a></div>
        </li>
        <li>
          <span class="hc__chip hc-t-green"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
          <div><strong>Direct Phone Lines</strong><span><a href="tel:+917086030335">+91-7086030335</a> / <a href="tel:+919706868355">+91-9706868355</a></span></div>
        </li>
        <li>
          <span class="hc__chip hc-t-purple"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
          <div><strong>Head Office</strong><span>3rd Floor, House No. 03, Rajbari Path, Dispur, Christian Basti, Guwahati, Assam 781006</span></div>
        </li>
      </ul>
    </div>

    <!-- Right: form -->
    <div class="hc__card">
      <form id="hcForm" class="hc-form">
        <input type="text" name="website" class="hc-hp" tabindex="-1" autocomplete="off" aria-hidden="true">

        <div class="hc-grid">
          <div class="hc-field">
            <label for="hc-name">Your Name</label>
            <input id="hc-name" name="name" type="text" placeholder="Enter your name" autocomplete="name" required>
          </div>
          <div class="hc-field">
            <label for="hc-email">Email Address</label>
            <input id="hc-email" name="email" type="email" placeholder="you@example.com" autocomplete="email" required>
          </div>
          <div class="hc-field">
            <label for="hc-phone">Phone Number</label>
            <input id="hc-phone" name="phone" type="tel" placeholder="+91 XXXXX XXXXX" autocomplete="tel">
          </div>
          <div class="hc-field">
            <label for="hc-company">Company / Business</label>
            <input id="hc-company" name="company" type="text" placeholder="Your company name" autocomplete="organization">
          </div>
          <div class="hc-field hc-field--full">
            <label for="hc-service">What do you need?</label>
            <select id="hc-service" name="service" required>
              <option value="" selected disabled>Select a service</option>
              <option value="custom-software-development">Custom Software Development</option>
              <option value="website-development">Website Development</option>
              <option value="digital-marketing">Digital Marketing</option>
              <option value="other">Other</option>
            </select>
          </div>
          <div class="hc-field hc-field--full">
            <label for="hc-message">Project Goals &amp; Context</label>
            <textarea id="hc-message" name="message" rows="5" placeholder="Describe your product roadmap, tech stack constraints, or performance requirements..." required></textarea>
          </div>
        </div>

        <div class="cf-turnstile" data-sitekey="<?= htmlspecialchars(TURNSTILE_SITE_KEY) ?>" data-theme="light" style="margin-top:1rem;"></div>

        <button type="submit" class="hc-btn">
          <span>Dispatch Discovery Brief</span>
          <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
        </button>
        <p class="hc-privacy"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Your information is kept private and used only to respond to your enquiry.</p>
      </form>
    </div>

  </div>
</section>
<div id="hcToast" class="hc-toast" role="status" aria-live="polite"></div>


<script>
(function () {
  var form = document.getElementById('hcForm'), toast = document.getElementById('hcToast');
  if (!form || !toast) return;
  var btn = form.querySelector('.hc-btn'), label = btn.querySelector('span'), original = label.textContent, timer;

  function showToast(success, message) {
    toast.innerHTML =
      '<span class="hc-toast__icon ' + (success ? 'ok' : 'err') + '">' +
      '<i class="fa-solid fa-' + (success ? 'check' : 'xmark') + '" aria-hidden="true"></i></span>' +
      '<span class="hc-toast__msg"></span>';
    toast.querySelector('.hc-toast__msg').textContent = message;
    toast.classList.add('show');
    clearTimeout(timer);
    timer = setTimeout(function () { toast.classList.remove('show'); }, 4000);
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var fd = new FormData(form);
    if (!fd.get('cf-turnstile-response')) {
      showToast(false, 'Please complete the security check.');
      return;
    }
    btn.disabled = true;
    label.textContent = 'Sending...';

    fetch('/ajax/send-contact', { method: 'POST', body: fd })
      .then(function (res) { return res.json(); })
      .then(function (data) {
        showToast(data.success, data.message);
        if (data.success) form.reset();
      })
      .catch(function () {
        showToast(false, 'Network error. Please try again or WhatsApp us directly.');
      })
      .finally(function () {
        btn.disabled = false;
        label.textContent = original;
        if (window.turnstile) { try { turnstile.reset(form.querySelector('.cf-turnstile')); } catch (err) {} }
      });
  });
})();
</script>



<section class="wq" id="faq">
  <div class="wq__inner">

    <div class="wq__head">
      <h2 class="wq__title">Frequently <span>Inquired Details</span></h2>
      <p class="wq__lead">Probably Your Questions Here.</p>
    </div>

    <div class="wq__list" id="wiFaq">

      <div class="wq-item">
        <h3 class="wq-h">
          <button type="button" class="wq-q" id="wq-q1" aria-expanded="false" aria-controls="wq-a1">
            <span>Where is Web Infotech located and what regions do you serve?</span>
            <span class="wq-icon" aria-hidden="true"></span>
          </button>
        </h3>
        <div class="wq-a" id="wq-a1" role="region" aria-labelledby="wq-q1">
          <div class="wq-a-in">
            <p>Web Infotech is headquartered at Ganeshguri, Dispur in Guwahati, Assam, India. We serve clients across Assam, the Northeast, pan-India government bodies, and international businesses.</p>
          </div>
        </div>
      </div>

      <div class="wq-item">
        <h3 class="wq-h">
          <button type="button" class="wq-q" id="wq-q2" aria-expanded="false" aria-controls="wq-a2">
            <span>Why choose custom software over off-the-shelf SaaS products?</span>
            <span class="wq-icon" aria-hidden="true"></span>
          </button>
        </h3>
        <div class="wq-a" id="wq-a2" role="region" aria-labelledby="wq-q2">
          <div class="wq-a-in">
            <p>Off-the-shelf software forces your business to adapt its real-world operations to someone else’s rigid template, often charging steep monthly per-user fees. Web Infotech designs custom software tailored 100% to your actual workflows, giving you complete ownership with zero perpetual license fees.</p>
          </div>
        </div>
      </div>

      <div class="wq-item">
        <h3 class="wq-h">
          <button type="button" class="wq-q" id="wq-q3" aria-expanded="false" aria-controls="wq-a3">
            <span>Who owns the intellectual property and source code of the project?</span>
            <span class="wq-icon" aria-hidden="true"></span>
          </button>
        </h3>
        <div class="wq-a" id="wq-a3" role="region" aria-labelledby="wq-q3">
          <div class="wq-a-in">
            <p>You retain full and complete ownership of all source code, databases, design files, and intellectual property upon project completion. We provide all repositories and documentation upon handover.</p>
          </div>
        </div>
      </div>

      <div class="wq-item">
        <h3 class="wq-h">
          <button type="button" class="wq-q" id="wq-q4" aria-expanded="false" aria-controls="wq-a4">
            <span>Do you provide ongoing support and feature updates after deployment?</span>
            <span class="wq-icon" aria-hidden="true"></span>
          </button>
        </h3>
        <div class="wq-a" id="wq-a4" role="region" aria-labelledby="wq-q4">
          <div class="wq-a-in">
            <p>Yes. Every project includes complimentary post-launch warranty support, bug remediation, security patches, and optional ongoing annual maintenance contracts (AMC) for continuous feature evolution.</p>
          </div>
        </div>
      </div>

    </div>

  </div>
</section>
<!-- <section id="contact" class="lazy-section" aria-label="Contact"><h2>Contact Us</h2></section> -->

<script>
  // ── HERO FLIP ANIMATION ──
  function initHeroFlip() {
    const track = document.getElementById('heroFlipTrack');
    if (!track) return;

    const words = track.querySelectorAll('.hero-flip-word');
    if (!words.length) return;

    const total = words.length;
    let current = 0;
    let timer = null;
    const DELAY = 2200; // ms between each flip

    // Set initial track height to exactly one word tall
    // so the clip container shows only one word at a time
    const wordH = words[0].offsetHeight;
    track.parentElement.style.height = wordH + 'px';

    function flipTo(index) {
      track.style.transform = `translateY(-${index * wordH}px)`;
      current = index;
    }

    function next() {
      const nextIndex = (current + 1) % total;
      flipTo(nextIndex);
    }

    // Start cycling
    timer = setInterval(next, DELAY);

    // Pause on hover — polite to the user
    track.parentElement.addEventListener('mouseenter', () => clearInterval(timer));
    track.parentElement.addEventListener('mouseleave', () => {
      timer = setInterval(next, DELAY);
    });

    // Clean up if page hidden (tab switch) — battery/performance
    document.addEventListener('visibilitychange', () => {
      if (document.hidden) {
        clearInterval(timer);
      } else {
        timer = setInterval(next, DELAY);
      }
    });
  }

  // Run after load so offsetHeight is accurate
  if (document.readyState === 'complete') {
    initHeroFlip();
  } else {
    window.addEventListener('load', initHeroFlip, {
      once: true
    });
  }
</script>



<!-- new js james deisgn -->
<!-- hero -->
<script>
  (function() {
    var DATA = [{
        tab: "OMS",
        url: "/products/operation-management",
        kicker: "Business Operations & Workflow Automation",
        title: "OMS - Operation Management System",
        desc: "Eliminates departmental silos by digitizing complex organizational workflows, automating approval hierarchies, and allocating physical and human resources.",
        label: "Operational Efficiency & Process Velocity",
        num: "45% Lift",
        impact: "End-to-End Workflow Orchestration & Resource Scheduling"
      },
      {
        tab: "ERP",
        url: "/products/erp",
        kicker: "Unified Enterprise Operations",
        title: "ERP - Enterprise Resource Planning",
        desc: "Eliminates siloed spreadsheets by connecting inventory, billing, purchase approvals, and employee attendance in real time.",
        label: "Financial & Procurement Transparency",
        num: "100% Audit Ready",
        impact: "End-to-End Accounting & HRMS Payroll"
      },
      {
        tab: "CRM",
        url: "/products/crm",
        kicker: "Unified Customer Lifecycle Management",
        title: "CRM - Customer Relationship Management",
        desc: "Custom CRM platforms built around how your sales and client-servicing teams close deals and retain accounts with zero per-user seat fees.",
        label: "Lead-to-Deal Response & Follow-Up Velocity",
        num: "3.4x Faster",
        impact: "Zero Missed Follow-Ups & Full 360° Client History"
      },
      {
        tab: "SaaS",
        url: "/products/saas-platforms",
        kicker: "Multi-Tenant Cloud Platforms",
        title: "SaaS - Software as a Service",
        desc: "Scalable subscription platforms architected to grow from 10 to 100,000+ active enterprise tenants without code rewrites.",
        label: "API Microservice Response Time",
        num: "Sub-50ms",
        impact: "Role-Based Access Control (RBAC) & Billing"
      },
      {
        tab: "Mobile Apps",
        url: "/products/mobile-apps",
        kicker: "Cross-Platform Native Experience",
        title: "Mobile Apps (iOS & Android)",
        desc: "High-performance React Native and Flutter mobile applications built for field operations, customer loyalty, and real-time backend synchronization.",
        label: "App Store & Play Store User Rating",
        num: "4.9 ★",
        impact: "Offline-First Architecture & Push Automation"
      },
      {
        tab: "E-Com",
        url: "/products/ecommerce-solutions",
        kicker: "Scalable Digital Storefronts",
        title: "E-Commerce Platforms",
        desc: "Custom online shopping experiences engineered for high conversion, lightning-fast product search, and automated inventory sync.",
        label: "Checkout Transaction Reliability",
        num: "99.98%",
        impact: "Seamless Razorpay & Courier API Sync"
      },
      {
        tab: "Web",
        url: "/products/web-development",
        kicker: "High-Impact Brand Experience",
        title: "Website Development & Redesign",
        desc: "Custom corporate portals designed to engage decision-makers, load instantaneously, and convert qualified business inquiries.",
        label: "Google Core Web Vitals Benchmark",
        num: "98/100",
        impact: "GEO & Search Engine Optimized Delivery"
      },
      {
        tab: "School MGMT",
        url: "/products/school-erp",
        kicker: "Institutional Academic Governance",
        title: "School Management System",
        desc: "Complete paperless campus management from student admissions and gradebook calculation to parent communication apps.",
        label: "Admin Labor Saved During Admissions",
        num: "20+ Hrs / Wk",
        impact: "Digital Fee Collection & Biometric Records"
      }
    ];

    var tabsEl = document.getElementById('whTabs'),
      panelsEl = document.getElementById('whPanels');
    var card = document.getElementById('whCard'),
      progress = document.getElementById('whProgress');
    if (!tabsEl || !panelsEl) return;
    var tabs = [],
      panels = [],
      current = 0,
      auto = false;
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    DATA.forEach(function(d, i) {
      var t = document.createElement('button');
      t.className = 'wh-tab';
      t.type = 'button';
      t.id = 'wh-tab-' + i;
      t.textContent = d.tab;
      t.setAttribute('role', 'tab');
      t.setAttribute('aria-controls', 'wh-panel-' + i);
      t.setAttribute('aria-selected', 'false');
      t.tabIndex = -1;
      tabsEl.appendChild(t);
      tabs.push(t);

      var p = document.createElement('div');
      p.className = 'wh-panel';
      p.id = 'wh-panel-' + i;
      p.hidden = true;
      p.setAttribute('role', 'tabpanel');
      p.setAttribute('aria-labelledby', t.id);
      p.innerHTML =
        '<div class="wh-panel__meta"><span class="wh-panel__kicker"></span><span class="wh-pill">Production Suite</span></div>' +
        '<h3 class="wh-panel__title"></h3><p class="wh-panel__desc"></p>' +
        '<div class="wh-result"><div class="wh-result__row"><span class="wh-result__label"></span><span class="wh-verified">Verified Result</span></div>' +
        '<div class="wh-result__num"></div><div class="wh-result__impact">Feature Impact: <b></b></div></div>' +
        '<div class="wh-panel__foot">' +
        '<a href="#contact" class="wh-btn wh-btn--dark" style="width: 100%; text-align: center; justify-content: center;">Schedule a 1-on-1 Walkthrough</a>' +
        '</div>';
      p.querySelector('.wh-panel__kicker').textContent = d.kicker;
      p.querySelector('.wh-panel__title').textContent = d.title;
      p.querySelector('.wh-panel__desc').textContent = d.desc;
      p.querySelector('.wh-result__label').textContent = d.label;
      p.querySelector('.wh-result__num').textContent = d.num;
      p.querySelector('.wh-result__impact b').textContent = d.impact;
      panelsEl.appendChild(p);
      panels.push(p);

      t.addEventListener('click', function() {
        stopAuto();
        select(i, true);
      });
      t.addEventListener('keydown', function(e) {
        var n = null;
        if (e.key === 'ArrowRight') n = (i + 1) % DATA.length;
        else if (e.key === 'ArrowLeft') n = (i - 1 + DATA.length) % DATA.length;
        else if (e.key === 'Home') n = 0;
        else if (e.key === 'End') n = DATA.length - 1;
        if (n !== null) {
          e.preventDefault();
          stopAuto();
          select(n, true);
          tabs[n].focus();
        }
      });
    });

    function select(i, animate) {
      tabs[current].setAttribute('aria-selected', 'false');
      tabs[current].tabIndex = -1;
      panels[current].hidden = true;
      panels[current].classList.remove('is-in');
      current = i;
      tabs[i].setAttribute('aria-selected', 'true');
      tabs[i].tabIndex = 0;
      panels[i].hidden = false;
      if (animate) panels[i].classList.add('is-in');
      // keep the active tab visible in the scrollable bar (mobile)
      tabsEl.scrollTo({
        left: tabs[i].offsetLeft - (tabsEl.clientWidth - tabs[i].offsetWidth) / 2,
        behavior: 'smooth'
      });
      if (auto) runProgress();
    }

    // Auto-rotate: the progress bar's animation end moves to the next tab.
    function runProgress() {
      progress.classList.remove('is-run');
      void progress.offsetWidth; // restart the animation
      progress.classList.add('is-run');
    }

    function startAuto() {
      if (reduce) return;
      auto = true;
      runProgress();
    }

    function stopAuto() {
      auto = false;
      progress.classList.remove('is-run');
    }

    progress.addEventListener('animationend', function() {
      if (auto) select((current + 1) % DATA.length, true);
    });
    card.addEventListener('mouseenter', stopAuto);
    card.addEventListener('touchstart', stopAuto, {
      passive: true
    });

    select(0, false);
    startAuto();
  })();
</script>


<!-- stats -->
<script>
(function () {
  var root = document.getElementById('wsStats');
  if (!root) return;

  // No animation for reduced-motion users or very old browsers:
  // the final numbers are already in the HTML, so nothing else is needed.
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduce || !('IntersectionObserver' in window)) return;

  var items = Array.prototype.map.call(root.querySelectorAll('.ws-count'), function (el) {
    var decimals = Number(el.getAttribute('data-decimals')) || 0;
    el.textContent = (0).toFixed(decimals);                 // start at 0
    return { el: el, to: parseFloat(el.getAttribute('data-to')), decimals: decimals };
  });

  root.classList.add('ws-ready');                           // enables the fade-up start state

  function easeOut(t) { return 1 - Math.pow(1 - t, 3); }

  function run() {
    root.classList.add('is-in');
    var DURATION = 1800, start = null;

    // one requestAnimationFrame loop updates every counter together
    function frame(now) {
      if (start === null) start = now;
      var p = Math.min((now - start) / DURATION, 1), e = easeOut(p);
      for (var i = 0; i < items.length; i++) {
        items[i].el.textContent = (items[i].to * e).toFixed(items[i].decimals);
      }
      if (p < 1) requestAnimationFrame(frame);
    }
    requestAnimationFrame(frame);
  }

  // one observer, runs once, then stops watching
  var io = new IntersectionObserver(function (entries) {
    if (entries[0].isIntersecting) { io.disconnect(); run(); }
  }, { threshold: 0.15, rootMargin: '0px 0px -10% 0px' });
  io.observe(root);
})();
</script>




<!-- testimonial -->
<script>
(function () {
  var track = document.getElementById('wrTrack');
  var prev = document.getElementById('wrPrev'), next = document.getElementById('wrNext');
  if (!track || !prev || !next) return;

  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var behavior = reduce ? 'auto' : 'smooth';

  // distance of one card + gap
  function step() {
    var c = track.children;
    return c.length > 1 ? c[1].offsetLeft - c[0].offsetLeft : track.clientWidth;
  }
  function go(dir) { track.scrollBy({ left: dir * step(), behavior: behavior }); }

  prev.addEventListener('click', function () { go(-1); });
  next.addEventListener('click', function () { go(1); });

  // enable/disable the buttons (one rAF per scroll burst)
  var ticking = false;
  function update() {
    prev.disabled = track.scrollLeft <= 2;
    next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
    ticking = false;
  }
  track.addEventListener('scroll', function () {
    if (!ticking) { ticking = true; requestAnimationFrame(update); }
  }, { passive: true });
  window.addEventListener('resize', update);
  update();

  // keyboard: left/right arrows while the carousel is focused
  track.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowRight') { e.preventDefault(); go(1); }
    else if (e.key === 'ArrowLeft') { e.preventDefault(); go(-1); }
  });

  // mouse drag (touch already scrolls natively)
  var down = false, startX = 0, startLeft = 0;
  track.addEventListener('pointerdown', function (e) {
    if (e.pointerType !== 'mouse' || e.button !== 0) return;
    down = true; startX = e.clientX; startLeft = track.scrollLeft;
    track.classList.add('is-drag');
  });
  window.addEventListener('pointermove', function (e) {
    if (down) track.scrollLeft = startLeft - (e.clientX - startX);
  });
  function release() {
    if (!down) return;
    down = false;
    track.classList.remove('is-drag');
    // settle on the nearest card
    var s = step(), i = Math.round(track.scrollLeft / s);
    track.scrollTo({ left: i * s, behavior: behavior });
  }
  window.addEventListener('pointerup', release);
  window.addEventListener('pointercancel', release);
})();
</script>


<!-- testimonial -->


<script>
  (function() {
    var DATA = [{
        name: "OMS - Operation Management System",
        short: "OMS",
        icon: "fa-diagram-project",
        tone: "blue",
        url: "/products/operation-management",
        img: "<?= asset('assets/image/projects/oms/7.webp') ?>",
        time: "4-8 Weeks",
        est: "Est: 4-8 Weeks typical deployment",
        desc: "Eliminates departmental silos by digitizing complex organizational workflows, automating approval hierarchies, allocating physical and human resources, and providing executive transparency through real-time operational telemetry.",
        items: ["Multi-department workflow orchestration", "Real-time SLA & bottleneck monitoring", "Asset & operational resource allocation", "Automated compliance & audit logs"]
      },

      {
        name: "ERP - Enterprise Resource Planning",
        short: "ERP",
        icon: "fa-building-columns",
        tone: "purple",
        url: "/products/erp",
        img: "<?= asset('assets/image/projects/erp/1.webp') ?>",
        time: "8-14 Weeks",
        est: "Est: 8-14 Weeks tailored implementation",
        desc: "A unified operations backbone that connects inventory, billing, purchase approvals, and employee attendance in real time, replacing siloed spreadsheets with one source of truth.",
        items: ["Inventory, billing & purchase approval workflows", "End-to-end accounting & financial reporting", "HRMS payroll & attendance management", "Role-based dashboards & audit trails"]
      },

      {
        name: "CRM - Customer Relationship Management",
        short: "CRM",
        icon: "fa-users-gear",
        tone: "green",
        url: "/products/crm",
        img: "<?= asset('assets/image/projects/7.webp') ?>",
        time: "3-6 Weeks",
        est: "Est: 3-6 Weeks phased delivery",
        desc: "Custom CRM platforms built around how your sales and client-servicing teams close deals and retain accounts. Manage leads, follow-ups, quotations, support tickets, and AMC renewals with zero per-user seat fees.",
        items: ["Visual sales pipeline & lead scoring", "360° customer directory & activity timeline", "Automated WhatsApp & email follow-up reminders", "GST quotation builder & AMC renewal tracker"]
      },
      {
        name: "SaaS - Software as a Service",
        short: "SaaS",
        icon: "fa-cloud",
        tone: "indigo",
        url: "/products/saas-platforms",
        img: "<?= asset('assets/image/projects/saas/8.webp') ?>",
        time: "6-12 Weeks",
        est: "Est: 6-12 Weeks full development cycle",
        desc: "Architecting multi-tenant, cloud-native software products with subscription lifecycle management, granular access permissions (RBAC), and high-throughput REST/GraphQL APIs.",
        items: ["Multi-tenant database schema isolation", "Subscription tiering & recurring automated billing", "High-availability containerized microservices", "Comprehensive developer API documentation"]
      },

      {
        name: "Mobile App Development (iOS & Android)",
        short: "Mobile Apps",
        icon: "fa-mobile-screen",
        tone: "cyan",
        url: "/products/mobile-apps",
        img: "<?= asset('assets/image/projects/app/8.webp') ?>",
        time: "6-10 Weeks",
        est: "Est: 6-10 Weeks typical delivery",
        desc: "Native and cross-platform mobile apps engineered with Flutter and React Native for offline-first performance, push notifications, and seamless device hardware integration.",
        items: ["Cross-platform iOS & Android deployment", "Offline-first SQLite local caching & sync", "Biometric login & push notification engine", "Secure payment gateway & in-app purchases"]
      },

        {
        name: "E-Commerce Platforms",
        short: "E-Commerce",
        icon: "fa-bag-shopping",
        tone: "orange",
        url: "/products/ecommerce-solutions",
        img: "<?= asset('assets/image/projects/ecom/8.webp') ?>",
        time: "4-6 Weeks",
        est: "Est: 4-6 Weeks typical delivery",
        desc: "Scalable B2B and B2C digital storefronts featuring ultra-fast checkout flows, inventory reconciliation, localized payment integrations (Razorpay, Stripe), and omni-channel customer accounts.",
        items: ["Mobile-optimized progressive web app (PWA)", "Real-time cart recovery & customer analytics", "Multi-currency & localized shipping calculation", "Custom product configurator & bulk discount rules"]
      },


      {
        name: "Website Development & Redesign",
        short: "Websites",
        icon: "fa-globe",
        tone: "pink",
        url: "/products/web-development",
        img: "<?= asset('assets/image/projects/web/8.webp') ?>",
        time: "2-4 Weeks",
        est: "Est: 2-4 Weeks typical delivery",
        desc: "High-performance corporate portals, dynamic web applications, and conversion-focused landing pages optimized for top Core Web Vitals, modern SEO, and Generative Engine Optimization (GEO).",
        items: ["Sub-second page load times with 95+ PageSpeed", "Fully responsive mobile-first typography", "Interactive CMS for seamless internal updates", "Technical SEO & structured Schema.org markup"]
      },

      {
        name: "School Management System",
        short: "School MGMT",
        icon: "fa-graduation-cap",
        tone: "green",
        url: "/products/school-erp",
        img: "<?= asset('assets/image/projects/8.webp') ?>",
        time: "2-4 Weeks",
        est: "Est: 2-4 Weeks typical deployment",
        desc: "Complete institutional governance platform covering online student admissions, digital fee collection, biometric attendance, examination grading, and interactive parent-teacher portals.",
        items: ["Automated fee receipts & online payment gateway", "Digital report cards & gradebook calculations", "Staff payroll & biometric attendance tracking", "Secure cloud student information system (SIS)"]
      },
    ];

    var tabsEl = document.getElementById('wiPList'),
      stageEl = document.getElementById('wiPDetail');
    if (!tabsEl || !stageEl) return;
    var tabs = [],
      current = 0,
      bar = document.createElement('span');
    var BARS = [45, 70, 55, 85, 60, 92, 75];

    function esc(s) {
      var d = document.createElement('div');
      d.textContent = s;
      return d.innerHTML;
    }

    function pad(n) {
      return (n < 10 ? '0' : '') + n;
    }

    bar.className = 'wi-tabs__bar';
    bar.setAttribute('aria-hidden', 'true');
    tabsEl.appendChild(bar);

    DATA.forEach(function(d, i) {
      var b = document.createElement('button');
      b.type = 'button';
      b.className = 'wi-tab';
      b.id = 'wi-tab-' + i;
      b.setAttribute('role', 'tab');
      b.setAttribute('aria-selected', 'false');
      b.tabIndex = -1;
      b.innerHTML = '<i class="fa-solid ' + d.icon + '" aria-hidden="true"></i><span>' + esc(d.short) + '</span>';
      b.addEventListener('click', function() {
        select(i, true);
      });
      b.addEventListener('keydown', function(e) {
        var n = null,
          k = e.key;
        if (k === 'ArrowRight' || k === 'ArrowDown') n = (i + 1) % DATA.length;
        else if (k === 'ArrowLeft' || k === 'ArrowUp') n = (i - 1 + DATA.length) % DATA.length;
        else if (k === 'Home') n = 0;
        else if (k === 'End') n = DATA.length - 1;
        if (n !== null) {
          e.preventDefault();
          select(n, true);
          tabs[n].focus();
        }
      });
      tabsEl.appendChild(b);
      tabs.push(b);
    });

    function mock(i) {
      var heights = BARS.map(function(_, k) {
        return BARS[(k + i) % BARS.length];
      });
      return '<div class="wi-mock" aria-hidden="true">' +
        '<div class="wi-mock__bar"><i></i><i></i><i></i></div>' +
        '<div class="wi-mock__body">' +
        '<div class="wi-mock__side"><b></b><b></b><b></b><b></b><b></b></div>' +
        '<div class="wi-mock__main">' +
        '<div class="wi-mock__kpis"><span></span><span></span><span></span></div>' +
        '<div class="wi-mock__chart">' + heights.map(function(h) {
          return '<i style="height:' + h + '%"></i>';
        }).join('') + '</div>' +
        '<div class="wi-mock__rows"><u></u><u></u><u></u></div>' +
        '</div>' +
        '</div></div>';
    }

    function render(i, animate) {
      var d = DATA[i];
      stageEl.setAttribute('aria-labelledby', 'wi-tab-' + i);
      stageEl.className = 'wi-pstage' + (animate ? ' is-in' : '');
      stageEl.innerHTML =
        '<div class="wi-pstage__main">' +
        '<div class="wi-pstage__top">' +
        '<p class="wi-pcount"><b>' + pad(i + 1) + '</b> / ' + pad(DATA.length) + '<span class="wi-pstatus">Production Ready Delivery</span></p>' +
        '<div class="wi-pnav">' +
        '<button type="button" data-dir="-1" aria-label="Previous product"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i></button>' +
        '<button type="button" data-dir="1" aria-label="Next product"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>' +
        '</div>' +
        '</div>' +
        '<h3 class="wi-pstage__name">' + esc(d.name) + '</h3>' +
        '<p class="wi-pstage__desc">' + esc(d.desc) + '</p>' +
        '<ul class="wi-pstage__list">' +
        d.items.map(function(t) {
          return '<li><i class="fa-solid fa-check" aria-hidden="true"></i><span>' + esc(t) + '</span></li>';
        }).join('') +
        '</ul>' +
        '<div class="wi-pstage__foot">' +
        '<a class="wi-pbtn wi-pbtn--solid" href="' + esc(d.url) + '">Explore ' + esc(d.short) + ' <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>' +
        '<a class="wi-pbtn wi-pbtn--ghost" href="/contact">Talk to an Expert</a>' +
        '<span class="wi-pchip">' + esc(d.est) + '</span>' +
        '</div>' +
        '</div>';

      Array.prototype.forEach.call(stageEl.querySelectorAll('.wi-pnav button'), function(btn) {
        btn.addEventListener('click', function() {
          select((current + Number(btn.getAttribute('data-dir')) + DATA.length) % DATA.length, true);
        });
      });
    }

    function moveBar() {
      var t = tabs[current];
      bar.style.width = t.offsetWidth + 'px';
      bar.style.transform = 'translateX(' + t.offsetLeft + 'px)';
    }

    function select(i, animate) {
      tabs[current].setAttribute('aria-selected', 'false');
      tabs[current].tabIndex = -1;
      current = i;
      tabs[i].setAttribute('aria-selected', 'true');
      tabs[i].tabIndex = 0;
      render(i, animate);
      moveBar();
      // on mobile the tab bar scrolls sideways: keep the active tab centred
      if (tabsEl.scrollWidth > tabsEl.clientWidth) {
        tabsEl.scrollTo({
          left: tabs[i].offsetLeft - (tabsEl.clientWidth - tabs[i].offsetWidth) / 2,
          behavior: 'smooth'
        });
      }
    }

    select(0, false);
    window.addEventListener('resize', moveBar);
    window.addEventListener('load', moveBar); // fonts can change tab widths
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(moveBar);
  })();
</script>



<!-- case study -->

<script>
(function () {
  var PAGE_SIZE = 9;                                   // cards shown first, and added on every "Load more"
  var IMG = '<?= asset('assets/image/portfolio/') ?>'; // image n = position of the case in the list below (1.webp ... 25.webp)

  var FILTERS = ['All Deployments', 'OMS', 'School MGMT', 'ERP', 'Custom Software', 'E-Commerce', 'SaaS', 'Websites', 'Mobile Apps'];

  // Each card opens the case-study section of its product page
  var PAGES = {
    'OMS': '/products/operation-management', 'School MGMT': '/products/school-erp', 'ERP': '/products/erp',
    'Custom Software': '/products/custom-software', 'E-Commerce': '/products/ecommerce-solutions',
    'SaaS': '/products/saas-platforms', 'Websites': '/products/web-development', 'Mobile Apps': '/products/mobile-apps'
  };

  var CLIENTS = '<?= asset('assets/image/clients/') ?>';

  function c(cat, sector, name, sub, desc, result, logo) {
    return { cat: cat, sector: sector, name: name, sub: sub, desc: desc, result: result, logo: logo || '' };
  }

  var CASES = [
    /* ---------- OMS ---------- */
    c('OMS', 'Advertising & Print Media', 'Rupam Art & Advertising',
      'Full-Cycle Advertising Operations Management System',
      'A unified operations system that lets the owner run the entire advertising business from one centralized dashboard. Covers sales from start to finish, including quotation generation, client approvals, converting quotes into confirmed sales, inventory raw stock, product listings, client CRM records, and order fulfillment. Each department has its own login with role-assigned tasks.',
      'Runs Entire Business Operations from Quotation to Fulfillment in One Place',
      'rupam.webp'),
    c('OMS', 'Apparel & Garment Manufacturing', 'Bindu Tailor',
      'Tailoring Operations Management & Multi-Panel Workshop Software',
      'A specialized four-panel system (Admin, Cutting, Stitching, and Finishing) orchestrating the complete tailoring workflow. Admin manages fabric inventory, task delegation, deadlines, work shifts, overtime, finances, and advance payments with auto-calculated delivery dates. Cutting tracks material consumption per order, Stitchers mark tasks complete, and Finishing prepares items for customer pickup.',
      'Eliminated Delivery Delays with Auto-Calculated Lead Times',
      'bindu.webp'),
    c('OMS', 'Healthcare & Clinical Practice', 'DPRC (Diganta’s Physiotherapy & Rehabilitation Centre)',
      'Physiotherapy Clinic & Doorstep Home-Visit Booking Software',
      'A comprehensive clinic management and booking software for specialized physiotherapy (sports injuries, post-surgery rehab, manual therapy, and mobility care). Patients register and book a therapist for home visits or onsite clinic appointments. The clinic owner manages therapist assignments, clinical progress notes, patient billing, and promotional packages.',
      'Unified Onsite Clinic Appointments & Home Visit Therapist Dispatch',
      'dprc1.webp'),
    c('OMS', 'Government Cultural Institution', 'Sankaradeva Kalakshetra',
      'Entrance Ticketing & Visitor Telemetry Software',
      'Computerized entrance verification and visitor flow tracking software deployed at the state cultural complex. Ensures high-velocity ticket validation, minimizes entrance queues, and maintains accurate digital footfall records for institutional audits.',
      'High-Throughput Digital Entry Validation & 100% Accurate Footfall Audit',
      'srimanta.webp'),
    c('OMS', 'National Public Sector Transport', 'Indian Railway',
      'Rail Quarter Allotment & Infrastructure Governance System',
      'Digital quarter allotment and tenant governance system for railway personnel. Replaces manual paper registers with an automated, trackable process managing housing applications, seniority entitlement scoring, flat allotments, maintenance work orders, and vacation inspections.',
      'Replaced Cumbersome Manual Paperwork with 100% Trackable Digital Process',
      'railway.webp'),

    /* ---------- School MGMT ---------- */
    c('School MGMT', 'School Education & Campus Governance', 'Kuari Pukhuri Jatiya Vidyalaya',
      'Complete School Website & Institutional Management System',
      'A complete school website with a custom CMS and comprehensive administrative panel, engineered with dedicated, role-separated logins for students, teachers, and staff. It manages student fees and pending dues, uniforms, textbooks, and digital marksheet downloads, and handles paper recheck requests. It also manages teacher and staff salaries, school achievements, and inventory stock management for books and school supplies. The unified admin dashboard displays total fee revenue and institutional expenses in one place.',
      'Admin Dashboard Shows Total Fee Revenue & Expenses in One Central Place',
      'kuari.webp'),
    c('School MGMT', 'Higher Education & Teacher Training Institute', 'College of Education, Boko',
      'College Website & Academic Administration Platform',
      'A complete collegiate website with CMS and admin panel, built with comprehensive academic management features. The college administrator can add, edit, and reorganize tabs and pages across the website without needing a software developer. Professors can update the syllabus, publish study materials, assign student coursework, and post institutional notices.',
      'Admin Can Add & Change Tabs and Pages on Website Without a Developer',
      'boko.webp'),
    c('School MGMT', 'Institutional Sports & Hostel Facility', 'NFR Sports Association',
      'Sports Department Admission & Hostel Accommodation System',
      'An online system built for the Railway sports department, where athletes and trainees apply for admission through a clean digital form instead of physical paperwork. The same system manages hostel room booking, allowing administrative staff to see real-time room availability, confirm allotments, and keep admission and accommodation records in one place.',
      'Simple Digital Form Replaced Paperwork; Admission & Hostel Rooms in One Place',
      'NFR.webp'),
    c('School MGMT', 'College CMS & Multi-Role Portal', 'M.M. College of Science, Arts & Commerce',
      'Full-Stack College Website, Dynamic CMS & Multi-Role Academic Portal',
      'A complete frontend and backend platform engineered for M.M. College of Science, Arts & Commerce (Nilbagan, Assam). The system provides dedicated login portals for administrators, teachers, and students, enabling admins to update and manage the entire website CMS effortlessly, while giving students direct access to track individual attendance, manage leave requests, and receive official campus decorum notifications and circulars.',
      'Unified Frontend & Backend with Full Admin CMS Control and Student Attendance, Leave & Decorum Tracking',
      'mm.webp'),

    /* ---------- ERP ---------- */
    c('ERP', 'Public Sector Power Infrastructure', 'APDCL (Assam Power Distribution Company Ltd)',
      'Centralised Enterprise Project Management & Task Orchestration Suite',
      'A centralised system that helps APDCL’s engineering and administrative teams plan large-scale electrical infrastructure projects, assign tasks to the right personnel, and set strict deadlines in one place. Managers follow progress in real time, spot delays early, and view clear cross-department reports, so work across power circles stays organized and on schedule.',
      'Real-Time Progress Tracking & Early Bottleneck Prevention Across Departments',
      'apdecl.webp'),
    c('ERP', 'Corporate FMCG Manufacturing', 'ITC Dark Fantasy (ITC Limited)',
      'Industrial Biscuit Processing Tracking & Cab Logistics System',
      'A high-precision biscuit processing system for manufacturing floor production tracking, paired with an automated employee cab booking and transport logistics system where factory staff and managers request and track rides across shifts.',
      'Unified Factory Production Floor Tracking & Automated Employee Cab Logistics',
      'itc.webp'),
    c('ERP', 'Multi-Location Commercial Enterprise', 'FINTRA',
      'Multi-Branch Commercial Business Management Platform',
      'A complete multi-branch enterprise business management platform. Branch managers place branch orders, maintain localized stock records, register sales, collect customer payments, and request replenishment from central godowns. The business owner monitors all branches and operations from one master dashboard, with integrated delivery logistics.',
      'One Unified System Running an Entire Multi-Branch Chain of Outlets',
      'fintra.webp'),

    /* ---------- Custom Software ---------- */
    c('Custom Software', 'Incubation & Impact Programs', 'SELCO Foundation (AIC - NITI Aayog)',
      'Custom Digital Portal & Program Showcase System',
      'A bespoke digital platform built for the Atal Incubation Centre (SELCO Foundation, NITI Aayog) to manage startup cohorts, showcase sustainable energy innovations, and streamline applicant and partner inquiries.',
      'Streamlined Program Visibility & Self-Managed Institutional Publishing',
      'nitiyog.webp'),
    c('Custom Software', 'Healthcare Caregiving & Domestic Staffing', 'Ashroi',
      'Multi-Location Domestic Staffing & Caregiver Dispatch System',
      'A complete customized software system for a care and domestic help agency operating in multiple locations, covering maid service, domestic workers, child care, patient care, and elderly assistance. Job seekers sign up on the platform to join the workforce, and the owner assigns them to client jobs across cities. Every check-in and check-out is GPS-verified along with leaves and offs, while the system settles caregiver salaries and tracks commissions.',
      'GPS Check-In/Check-Out Attendance; Whole Staffing Business Runs from One Place',
      'ashroi.webp'),

    /* ---------- E-Commerce ---------- */
    c('E-Commerce', 'Multi-Seller Digital Marketplace', 'AiviMart',
      'Multi-Vendor E-Commerce Marketplace Platform',
      'One unified e-commerce marketplace where multiple independent sellers list and sell their products. Complete marketplace infrastructure enabling data management, order tracking, real-time stock management, and automated payment collection.',
      'One Marketplace Enabling Multiple Sellers to List, Sell & Track Orders',
      'aivimart.webp'),
    c('E-Commerce', 'Fashion & Apparel Retail', 'The Rhino Culture',
      'Streetwear Direct-to-Consumer E-Commerce Storefront',
      'An online store for an Assam-born streetwear brand selling oversized tees and polo shirts. Customers can browse collections, pick their size and style, and place orders smoothly from any device, while the brand manages products, stock, and customer orders from one simple dashboard.',
      'Shop from Any Device with Simple Merchant Product & Order Dashboard',
      'rhino.webp'),
    c('E-Commerce', 'Quick Commerce & Modern Supermarket', 'Santirekha Modern Grocery',
      'In-Store Barcode Scan & Hyperlocal Grocery Delivery Platform',
      'A grocery platform where customers can scan products inside the shop to add them to their cart automatically for self-checkout, or choose their nearest neighborhood outlet and order for doorstep delivery. Features built-in payment collection, wallet, stock management, and delivery logistics, so the shop runs everything from one place.',
      'In-Shop Scan Carting + Nearest Store Delivery Managed in One Place',
      'santirekha.webp'),
    c('E-Commerce', 'Academic Literature & Professional Bookstore', 'Dr. Mall',
      'Specialized Medical & Paramedical Academic Book Selling Platform',
      'A dedicated online store for browsing and ordering textbooks, clinical guides, and reference manuals specifically related to medical, nursing, dental, and paramedical courses.',
      'Dedicated Digital Bookstore for Medical & Paramedical Education',
      'drmall.webp'),
    c('E-Commerce', 'FoodTech & Meal Subscriptions', 'A Plus Meals',
      'Cloud Kitchen Food Delivery & Recurring Meal Subscription App',
      'A complete food delivery app for a home-style meal service. Customers can subscribe to weekly or monthly Thali plans, or order single meals anytime, and cancel an upcoming delivery in a few taps. Built every feature the kitchen needs, from subscriptions and ordering to order management.',
      'Built Every Feature the App Needs from Subscriptions to Order Management',
      'ameal.webp'),

    /* ---------- SaaS ---------- */
    c('SaaS', 'HealthTech & Telemedicine SaaS', 'Medifio',
      'Home Healthcare Platform & Clinical Operations Backend',
      'A mobile and digital health platform connecting patients with doorstep medical care, including post-surgery care, elderly and palliative care, home nursing, physiotherapy, attendant & yoga services, and online doctor consultations. Web Infotech built the complete backend software managing bookings, medical staff rosters, and day-to-day operations from one place.',
      'Built Backend Managing All Healthcare Services, Bookings & Staff from One Place',
      'medifio.webp'),
    c('SaaS', 'Beauty & Lifestyle Marketplace SaaS', 'SalonEase',
      'Multi-Vendor Salon Appointment & Chair Booking SaaS',
      'A multi-vendor appointment booking platform where customers discover beauty services and book appointments with different salons across the city, while partner salons independently manage their own stylist schedules, chair availability, and service menus.',
      'Customers Book Appointments with Different Salons; Salons Manage Own Schedules',
      'solon.webp'),
    c('SaaS', 'Digital Learning & Education SaaS', 'Gyaano',
      'EdTech Learning & Online Examination Platform',
      'An EdTech platform where learners and professionals can access courses, study resources, and industry insights in one place. Built with robust SaaS features, it lets users download courses for offline study, take timed mock tests, and access question papers, keeping learning flexible and easy to follow.',
      'Built with SaaS Features: Download Courses, Take Mock Tests & Study Online',
      'gyanno.webp'),

    /* ---------- Websites ---------- */
    c('Websites', 'Tourism & Travel Operations', 'Paul Brother Tours and Travels',
      'Travel Website with Integrated Lead Management System',
      'A dynamic travel website with an administrative panel where the internal team can update and manage all page content independently. They can publish promotions, seasonal discounts, bestseller tour packages, and custom itineraries. A built-in lead management system captures customer inquiries entered on the site and from online ads, enabling centralized sales follow-ups directly inside the website.',
      'Built-In Lead Management Captures Site & Ad Inquiries for Internal Follow-Up',
      'paul brothers.webp'),
    c('Websites', 'Creative Studio & Event Management', 'SLAC (From Concept to Creation)',
      'Creative Event Website with Digital Invitation Booking System',
      'A sleek, modern corporate website integrated with a digital invitation booking system that makes event invites, guest reservations, and booking management simple and streamlined.',
      'Integrated Invitation Booking System Makes Event Invites Simple to Manage',
      'slack.webp'),

    /* ---------- Mobile Apps ---------- */
    c('Mobile Apps', 'On-Demand Gig Economy & Field Services', 'Fixzo Agent / Worker App',
      'On-Demand Field Service Network Mobile Management App',
      'A dedicated mobile application built for the Fixzo field service network with a unified dual interface for agents and field technicians. Agents onboard skilled workers and track their business volume, while workers manage their service jobs, profile verifications, and daily earnings. Built every feature the network owner needs to operate from one place.',
      'Built Every Feature the Service Network Owner Needs to Run from One Place',
      'fixzo.webp')
  ];

  /* ================= nothing below needs editing ================= */
  var filtersEl = document.getElementById('wiCsFilters'), gridEl = document.getElementById('wiCsGrid');
  if (!filtersEl || !gridEl) return;

  var ARROW = '<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>';
  var filter = FILTERS[0], limit = PAGE_SIZE;

  function esc(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }

  // Cards are built once; the filter and "Load more" only show or hide them.
  var cards = CASES.map(function (d, i) {
    var a = document.createElement('a');
    a.className = 'wi-case';
    a.href = PAGES[d.cat] + '#proof';
    a.hidden = true;
    a.innerHTML =
      '<div class="wi-case__media">' +
        '<img src="' + IMG + (i + 1) + '.webp" alt="' + esc(d.name) + ' project" loading="lazy" width="800" height="500">' +
      '</div>' +
      '<div class="wi-case__body">' +
        '<div class="wi-case__head">' +
          '<div class="wi-case__titles">' +
            '<p class="wi-case__meta">' + esc(d.cat) + ' &nbsp;·&nbsp; ' + esc(d.sector) + '</p>' +
            '<h3 class="wi-case__name">' + esc(d.name) + '</h3>' +
          '</div>' +
          '<span class="wi-case__arrow" aria-hidden="true">' + ARROW + '</span>' +
        '</div>' +
        '<p class="wi-case__sub">' + esc(d.sub) + '</p>' +
        '<p class="wi-case__desc">' + esc(d.desc) + '</p>' +
        '<div class="wi-case__result">' +
          '<div class="wi-case__label">Verified Result</div>' +
          '<div class="wi-case__text">' + esc(d.result) + '</div>' +
        '</div>' +
      '</div>';
    // if a project image is missing, keep the soft gradient placeholder
    a.querySelector('img').addEventListener('error', function () { this.style.display = 'none'; });
    gridEl.appendChild(a);
    return a;
  });

  // Filter pills
  var pills = FILTERS.map(function (name, i) {
    var b = document.createElement('button');
    b.type = 'button'; b.className = 'wi-cs__pill'; b.textContent = name;
    b.setAttribute('aria-pressed', i === 0 ? 'true' : 'false');
    b.addEventListener('click', function () {
      filter = name; limit = PAGE_SIZE;
      pills.forEach(function (p) { p.setAttribute('aria-pressed', p === b ? 'true' : 'false'); });
      update(0);                                   // 0 = animate every visible card
    });
    filtersEl.appendChild(b);
    return b;
  });

  // Footer: Load more button
  var foot = document.createElement('div');
  foot.className = 'wi-cs__more';
  foot.innerHTML = '<button type="button" class="wi-cs__btn">Load more</button>';
  gridEl.parentNode.appendChild(foot);
  var moreBtn = foot.querySelector('.wi-cs__btn');

  moreBtn.addEventListener('click', function () {
    var before = Math.min(limit, matching().length);
    limit += PAGE_SIZE;
    var first = update(before);                    // only the new cards animate
    if (first) first.focus();                      // keyboard users land on the first new card
  });

  var FEATURED_ALL = [
    'Indian Railway',
    'ITC Dark Fantasy (ITC Limited)',
    'Sankaradeva Kalakshetra',
    'M.M. College of Science, Arts & Commerce',
    'The Rhino Culture',
    'Medifio',
    'NFR Sports Association',
    'Fixzo Agent / Worker App',
    'Gyaano'
  ];

  function matching() {
    if (filter !== FILTERS[0]) {
      return cards.filter(function (card, i) {
        return CASES[i].cat === filter;
      });
    }
    var featured = [], rest = [];
    FEATURED_ALL.forEach(function (name) {
      var idx = CASES.findIndex(function (c) { return c.name === name; });
      if (idx !== -1) featured.push(cards[idx]);
    });
    cards.forEach(function (card, i) {
      if (FEATURED_ALL.indexOf(CASES[i].name) === -1) rest.push(card);
    });
    return featured.concat(rest);
  }

  // prev = how many cards were already visible (those don't animate again)
  function update(prev) {
    var list = matching(), shown = Math.min(limit, list.length);
    cards.forEach(function (card) { card.hidden = true; card.classList.remove('is-new'); card.style.order = ''; });
    list.forEach(function (card, k) {
      card.style.order = k;
      if (k < shown) { card.hidden = false; if (k >= prev) card.classList.add('is-new'); }
    });
    var remaining = list.length - shown;
    moreBtn.hidden = remaining <= 0;
    moreBtn.textContent = 'Load more';
    return list[prev] && !list[prev].hidden ? list[prev] : null;
  }

  update(Infinity);                                // first paint: no animation
})();
</script>
<style>
  /* ----- extra pieces for the new cards + Load more ----- */
.wi-case__client-badge {
  position: absolute;
  bottom: 0.8rem;
  left: 0.8rem;
  width: 54px;
  height: 54px;
  padding: 6px;
  border-radius: 14px;
  background: #ffffff;
  border: 1px solid rgba(0, 0, 0, 0.08);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 2;
  overflow: hidden;
}

.wi-case__client-badge img {
  width: 100%;
  height: 100%;
  object-fit: contain;
  border-radius: 8px;
}

.wi-case__sub { margin-bottom:.55rem; font-size:.84rem; font-weight:600; line-height:1.45; color:#3d4048; }

.wi-case__label { margin-bottom:.3rem; font-family:"DM Mono",monospace; font-size:.64rem; letter-spacing:.14em; text-transform:uppercase;
  background:var(--g); -webkit-background-clip:text; background-clip:text; color:transparent; width:fit-content; }
.wi-case__text { font-size:.86rem; font-weight:600; line-height:1.5; color:#5b21b6; }

.wi-case.is-new { animation:wiCsIn .4s ease both; }

.wi-cs__more { display:flex; flex-direction:column; align-items:flex-start; gap:1rem; margin-top:2.5rem; text-align:left; }
.wi-cs__count { font-size:.86rem; color:var(--mut); }
.wi-cs__btn { padding:.9rem 1.8rem; border:1px solid var(--line); border-radius:999px; background:#fff; color:var(--ink);
  font:600 .9rem "Inter",sans-serif; cursor:pointer; box-shadow:0 6px 18px rgba(17,24,39,.05); transition:background .2s, color .2s, border-color .2s, transform .15s; }
.wi-cs__btn:hover { background:var(--g); color:#fff; border-color:transparent; transform:translateY(-2px); }
.wi-cs__btn:focus-visible { outline:2px solid #7c3aed; outline-offset:3px; }
.wi-cs__btn[hidden] { display:none; }
@media (prefers-reduced-motion:reduce) { .wi-case.is-new { animation:none; } .wi-cs__btn { transition:none; } }
</style>


<!-- case study -->



<script>
  (function() {
    var form = document.getElementById('wiContactForm'),
      statusEl = document.getElementById('wiFormStatus');
    if (!form) return;
    var btn = form.querySelector('.wi-form__btn'),
      label = btn.querySelector('span'),
      idle = label.textContent;

    function setErr(input, msg) {
      var wrap = input.closest('.wi-field'),
        err = wrap.querySelector('.wi-field__err');
      wrap.classList.toggle('has-error', !!msg);
      if (err) err.textContent = msg || '';
      input.setAttribute('aria-invalid', msg ? 'true' : 'false');
    }

    function validate() {
      var ok = true,
        n = form.elements.name,
        e = form.elements.email,
        m = form.elements.message;
      setErr(n, n.value.trim() ? '' : 'Please enter your name.');
      setErr(e, /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(e.value.trim()) ? '' : 'Enter a valid work email.');
      setErr(m, m.value.trim().length >= 10 ? '' : 'Tell us a little about your project (10+ characters).');
      [n, e, m].forEach(function(f) {
        if (f.getAttribute('aria-invalid') === 'true') ok = false;
      });
      if (!ok) {
        var first = form.querySelector('[aria-invalid="true"]');
        if (first) first.focus();
      }
      return ok;
    }

    function show(msg, type) {
      statusEl.textContent = msg;
      statusEl.className = 'wi-form__status ' + (type ? 'is-' + type : '');
    }

    ['name', 'email', 'message'].forEach(function(k) {
      form.elements[k].addEventListener('input', function() {
        if (this.getAttribute('aria-invalid') === 'true') setErr(this, '');
      });
    });

    form.addEventListener('submit', function(ev) {
      ev.preventDefault();
      show('', '');
      if (form.elements.website.value) return; // honeypot: bots only
      if (!validate()) return;
      btn.disabled = true;
      label.textContent = 'Sending…';
      fetch(form.getAttribute('action'), {
          method: 'POST',
          body: new FormData(form),
          headers: {
            'X-Requested-With': 'XMLHttpRequest'
          }
        })
        .then(function(r) {
          if (!r.ok) throw new Error(r.status);
          form.reset();
          show('Thank you. Your brief has been received. We will contact you within 24 business hours.', 'ok');
        })
        .catch(function() {
          show('Could not send your brief. Please email contact@webinfotech.net.in or call +91-7086030335.', 'err');
        })
        .then(function() {
          btn.disabled = false;
          label.textContent = idle;
        });
    });
  })();
</script>

<script>
(function () {
  var list = document.getElementById('wiFaq');
  if (!list) return;

  function setOpen(item, open) {
    item.classList.toggle('is-open', open);
    item.querySelector('.wq-q').setAttribute('aria-expanded', open ? 'true' : 'false');
  }

  // one listener for the whole list; one answer open at a time
  list.addEventListener('click', function (e) {
    var btn = e.target.closest('.wq-q');
    if (!btn) return;
    var item = btn.closest('.wq-item'), willOpen = !item.classList.contains('is-open');
    Array.prototype.forEach.call(list.querySelectorAll('.wq-item.is-open'), function (it) { setOpen(it, false); });
    if (willOpen) setOpen(item, true);
  });

  // keyboard: arrow keys move between questions, Home/End jump to first/last
  list.addEventListener('keydown', function (e) {
    var btn = e.target.closest('.wq-q');
    if (!btn) return;
    var qs = Array.prototype.slice.call(list.querySelectorAll('.wq-q')), i = qs.indexOf(btn), n = null;
    if (e.key === 'ArrowDown') n = (i + 1) % qs.length;
    else if (e.key === 'ArrowUp') n = (i - 1 + qs.length) % qs.length;
    else if (e.key === 'Home') n = 0;
    else if (e.key === 'End') n = qs.length - 1;
    if (n !== null) { e.preventDefault(); qs[n].focus(); }
  });
})();
</script>









<!-- seo -->
 <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    { "@type": "Question", "name": "Where is Web Infotech located and what regions do you serve?",
      "acceptedAnswer": { "@type": "Answer", "text": "Web Infotech is headquartered at Ganeshguri, Dispur in Guwahati, Assam, India. We serve clients across Assam, the Northeast, pan-India government bodies, and international businesses." } },
    { "@type": "Question", "name": "Why choose custom software over off-the-shelf SaaS products?",
      "acceptedAnswer": { "@type": "Answer", "text": "Off-the-shelf software forces your business to adapt its real-world operations to someone else’s rigid template, often charging steep monthly per-user fees. Web Infotech designs custom software tailored 100% to your actual workflows, giving you complete ownership with zero perpetual license fees." } },
    { "@type": "Question", "name": "Who owns the intellectual property and source code of the project?",
      "acceptedAnswer": { "@type": "Answer", "text": "You retain full and complete ownership of all source code, databases, design files, and intellectual property upon project completion. We provide all repositories and documentation upon handover." } },
    { "@type": "Question", "name": "Do you provide ongoing support and feature updates after deployment?",
      "acceptedAnswer": { "@type": "Answer", "text": "Yes. Every project includes complimentary post-launch warranty support, bug remediation, security patches, and optional ongoing annual maintenance contracts (AMC) for continuous feature evolution." } }
  ]
}
</script>
<!-- seo -->

<?php require __DIR__ . '/includes/footer.php'; ?>