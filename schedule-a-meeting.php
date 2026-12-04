<?php

$title       = 'Schedule a Meeting | Solution Architecture Call | Web Infotech';
$description = 'Book a focused 30-minute 1-on-1 architecture and workflow walkthrough with Web Infotech’s Guwahati engineering leads: live demos, timelines and custom architecture options.';
$extra_css   = 'meeting.css';

require __DIR__ . '/includes/header.php';

?>

<!-- ==========================================================
     HERO + BOOKING FORM
     ========================================================== -->
<section class="mt-hero" aria-label="Schedule a meeting">
  <div class="mt-wrap mt-layout">

    <!-- Left: hero copy -->
    <div class="mt-hero__copy">
      <nav class="mt-crumb" aria-label="Breadcrumb">
        <ol>
          <li><a href="/">Home</a></li>
          <li aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></li>
          <li><span aria-current="page">Schedule a Meeting</span></li>
        </ol>
      </nav>

      <h1>Schedule a <span>1 on 1 developement &amp;<br>workflow walkthrough.</span></h1>
      <p>Book a focused 30-minute session with our engineering leads to review live product demos, timeline estimates, and custom software options.</p>

      <div class="mt-help">
        <div>
          <strong>Prefer Immediate Assistance?</strong>
          <span>Call <a href="tel:+917086030335">+91-7086030335</a> or <a href="tel:+919706868355">+91-9706868355</a> <br>(Mon to Sat, 10 AM to 6:30 PM IST).</span>
        </div>
        <span class="mt-help__icon"><i class="fa-solid fa-phone-volume" aria-hidden="true"></i></span>
      </div>

      <div class="mt-info">
        <span class="mt-tag">What We Cover</span>
        <h2>Structured discovery, <span>zero sales jargons.</span></h2>
        <p class="mt-info__lead">Every session is led directly by a senior expert who maps your operational requirements to a concrete delivery plan.</p>

        <ol class="mt-steps">
          <li>
            <span class="mt-step__n">Step 01</span>
            <h3>Workflow &amp; Bottleneck Review</h3>
            <p>Identify where, why & what your system needs <br>or what your system should look like</p>
          </li>
          <li>
            <span class="mt-step__n">Step 02</span>
            <h3>Live demo referencing walkthrough</h3>
            <p>See what we have already built for others and what features will be the best for your business.</p>
          </li>
          <li>
            <span class="mt-step__n">Step 03</span>
            <h3>Fixed Timeline &amp; IP Ownership Scope</h3>
            <p>Receive a clear milestone plan with full source code transfer and zero recurring per-seat license lock-in.</p>
          </li>
        </ol>
      </div>
    </div>

    <!-- Right: booking card -->
    <div class="mt-card" id="mtCard">

      <div id="mtFormWrap">
        <span class="mt-tag">Booking Request</span>
        <h2>Pick your <span>preferred slot.</span></h2>

        <form id="meetingForm" class="mt-form" novalidate>
          <input type="text" name="website" class="mt-hp" tabindex="-1" autocomplete="off" aria-hidden="true">

          <div class="mt-grid">

            <div class="mt-field mt-field--full">
              <label for="mt-area">Solution Area</label>
              <div class="mt-input mt-input--select">
                <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                <select id="mt-area" name="area">
                  <option value="" selected disabled>Select a solution area</option>
                  <option value="custom-erp-accounting">Custom ERP &amp; Accounting System</option>
                  <option value="crm">CRM - Customer Relationship Management</option>
                  <option value="oms">OMS - Order &amp; Operations Management</option>
                  <option value="school-erp">School Management System (School ERP)</option>
                  <option value="ecommerce">E-Commerce Storefront / App</option>
                  <option value="saas">SaaS Platform Architecture</option>
                  <option value="website-seo">Website Development &amp; Redesign</option>
                  <option value="mobile-app">Mobile App (iOS &amp; Android)</option>
                </select>
              </div>
            </div>

            <div class="mt-field">
              <label for="mt-date">Preferred Date</label>
              <div class="mt-input">
                <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                <input type="date" id="mt-date" name="date">
              </div>
            </div>

            <div class="mt-field">
              <label for="mt-time">Preferred Time Slot (IST)</label>
              <div class="mt-input mt-input--select">
                <i class="fa-regular fa-clock" aria-hidden="true"></i>
                <select id="mt-time" name="time">
                  <option value="" selected disabled>Select a time slot</option>
                  <option value="1st-half">10:00 to 14:00 IST (1st Half)</option>
                  <option value="2nd-half">15:00 to 18:00 IST (2nd Half)</option>
                </select>
              </div>
            </div>

            <div class="mt-field mt-field--full">
              <label for="mt-format">Meeting Format</label>
              <div class="mt-input mt-input--select">
                <i class="fa-solid fa-video" aria-hidden="true"></i>
                <select id="mt-format" name="format">
                  <option value="google-meet" selected>Google Meet Video Call</option>
                  <option value="in-person">In-Person (Guwahati Office)</option>
                  <option value="phone">Phone Consultation</option>
                </select>
              </div>
            </div>

            <div class="mt-field">
              <label for="mt-name">Your Name</label>
              <div class="mt-input">
                <i class="fa-regular fa-user" aria-hidden="true"></i>
                <input type="text" id="mt-name" name="name" placeholder="Enter your name" autocomplete="name">
              </div>
            </div>

            <div class="mt-field">
              <label for="mt-email">Email *</label>
              <div class="mt-input">
                <i class="fa-regular fa-envelope" aria-hidden="true"></i>
                <input type="email" id="mt-email" name="email" placeholder="you@company.com" autocomplete="email" required>
              </div>
            </div>

            <div class="mt-field mt-field--full">
              <label for="mt-phone">Phone / WhatsApp Number</label>
              <div class="mt-input">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                <input type="tel" id="mt-phone" name="phone" placeholder="+91 XXXXX XXXXX" autocomplete="tel">
              </div>
            </div>

            <div class="mt-field mt-field--full">
              <label for="mt-notes">Agenda / Notes (Optional)</label>
              <div class="mt-input mt-input--area">
                <i class="fa-regular fa-message" aria-hidden="true"></i>
                <textarea id="mt-notes" name="notes" rows="4" placeholder="Tell us what you would like to cover in the call..."></textarea>
              </div>
            </div>

          </div>

          <div class="cf-turnstile" data-sitekey="<?= htmlspecialchars(TURNSTILE_SITE_KEY) ?>" data-theme="light" style="margin-top:1rem;"></div>

          <p class="mt-error" id="mtError" role="alert" aria-live="assertive"></p>

          <div class="mt-foot">
            <p><i class="fa-regular fa-calendar-check" aria-hidden="true"></i> Calendar confirmation sent within 2 business hours.</p>
            <button type="submit" class="mt-submit">
              <span>Confirm Meeting Slot</span>
              <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </button>
          </div>
        </form>
      </div>

      <!-- Shown after a successful booking -->
      <div class="mt-success" id="mtSuccess" hidden>
        <span class="mt-success__icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
        <h2>Request <span>received.</span></h2>
        <p class="mt-success__lead">Thanks! Our team will confirm your slot shortly. We have also emailed you a copy.</p>
        <dl class="mt-summary">
          <div><dt>Solution area</dt><dd id="sArea"></dd></div>
          <div><dt>Date</dt><dd id="sDate"></dd></div>
          <div><dt>Time</dt><dd id="sTime"></dd></div>
          <div><dt>Format</dt><dd id="sFormat"></dd></div>
        </dl>
        <p class="mt-success__note"><i class="fa-regular fa-calendar-check" aria-hidden="true"></i> Calendar confirmation sent within 2 business hours.</p>
        <button type="button" class="mt-again" id="mtAgain">Book another slot</button>
      </div>

    </div>

  </div>
</section>

<div id="mtToast" class="mt-toast" role="status" aria-live="polite"></div>


<script>
(function () {
  var form = document.getElementById('meetingForm'), toast = document.getElementById('mtToast');
  var formWrap = document.getElementById('mtFormWrap'), success = document.getElementById('mtSuccess');
  var errorEl = document.getElementById('mtError'), dateInput = document.getElementById('mt-date');
  var btn = form.querySelector('.mt-submit'), label = btn.querySelector('span'), original = label.textContent, timer;

  // Earliest date = today (local), and Sundays are not bookable (Mon to Sat)
  var now = new Date(); now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
  dateInput.min = now.toISOString().slice(0, 10);
  dateInput.addEventListener('change', function () {
    var v = dateInput.value;
    var sunday = v && new Date(v + 'T00:00:00').getDay() === 0;
    dateInput.setCustomValidity(sunday ? 'We are available Monday to Saturday. Please pick another date.' : '');
  });

  function showToast(ok, message) {
    toast.innerHTML = '<span class="mt-toast__icon ' + (ok ? 'ok' : 'err') + '"><i class="fa-solid fa-' + (ok ? 'check' : 'xmark') + '" aria-hidden="true"></i></span><span class="mt-toast__msg"></span>';
    toast.querySelector('.mt-toast__msg').textContent = message;
    toast.classList.add('show');
    clearTimeout(timer);
    timer = setTimeout(function () { toast.classList.remove('show'); }, 4000);
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    errorEl.textContent = '';
    if (!form.checkValidity()) { form.reportValidity(); return; }
    var fd = new FormData(form);
    if (!fd.get('cf-turnstile-response')) {
      var msg = 'Please complete the security check.';
      errorEl.textContent = msg; showToast(false, msg);
      return;
    }

    btn.disabled = true; label.textContent = 'Booking...';

    fetch('/ajax/send-meeting', { method: 'POST', body: fd })
      .then(function (res) {
        return res.text().then(function (txt) {
          var data;
          try { data = JSON.parse(txt); }
          catch (err) {
            console.error('send-meeting returned a non-JSON response (HTTP ' + res.status + '):', txt);
            throw new Error('server-' + res.status);
          }
          return data;
        });
      })
      .then(function (data) {
        if (data.success) {
          document.getElementById('sArea').textContent   = data.area   || '';
          document.getElementById('sDate').textContent   = data.date   || '';
          document.getElementById('sTime').textContent   = data.time   || '';
          document.getElementById('sFormat').textContent = data.format || '';
          formWrap.hidden = true; success.hidden = false;
          form.reset();
          showToast(true, data.message);
          success.querySelector('h2').scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else {
          errorEl.textContent = data.message;
          showToast(false, data.message);
        }
      })
      .catch(function (err) {
        console.error('Meeting request failed:', err);
        var m = /^server-/.test(err.message)
          ? 'The server could not process the request (' + err.message.replace('server-', 'HTTP ') + '). Please try again or call us directly.'
          : 'Network error. Please try again or call us directly.';
        errorEl.textContent = m; showToast(false, m);
      })
      .finally(function () {
        btn.disabled = false; label.textContent = original;
        if (window.turnstile) { try { turnstile.reset(form.querySelector('.cf-turnstile')); } catch (err) {} }
      });
  });

  document.getElementById('mtAgain').addEventListener('click', function () {
    success.hidden = true; formWrap.hidden = false;
    document.getElementById('mt-area').focus();
  });
})();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>