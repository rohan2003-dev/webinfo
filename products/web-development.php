<?php
$title       = 'Website Development & Redesign | Web Infotech';
$description = 'Web Infotech designs and builds fast, SEO-optimized websites that look exceptional on all screens and convey authority.';
$extra_css   = 'product-page.css'; // reusable for every product page
require __DIR__ . '/../includes/header.php';
?>

<div class="pp">

  <!-- HERO -->
  <section class="pp-hero">
    <div class="pp-hero__copy">
      <p class="pp-pill"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Brand Presence</p>
      <p class="pp-eyebrow">High-Impact Brand Experience</p>
      <h1><span class="pp-grad">Website Development</span> &amp; Redesign</h1>
      <p class="pp-lead">Your website is the single most critical touchpoint for potential enterprise clients and institutional partners. Web Infotech designs and builds modern web experiences that load instantaneously, look exceptional on all screens, and convey authority.</p>
      <div class="pp-btns">
        <a class="pp-btn pp-btn--grad" href="/schedule-a-meeting"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i> Schedule 1-on-1 Walkthrough</a>
        <a class="pp-btn pp-btn--ghost" href="/contact">Talk With An Expert</a>
      </div>
      <ul class="pp-checks">
        <li>100% Tailored Workflows</li>
        <li>Full Source Code Ownership</li>
        <li>Zero Recurring Seat Fees</li>
      </ul>
    </div>

    <div class="pp-hero__visual">
      <img class="pp-float pp-float--b" src="<?= asset('assets/image/projects/7.webp') ?>" alt="" width="120" height="120">
      <div class="pp-bench">
        <p class="pp-mono">Verified Performance Benchmark</p>
        <p class="pp-stat"><strong>98/100</strong></p>
        <p class="pp-stat__cap">Google Core Web Vitals Benchmark</p>
        <dl class="pp-specs">
          <div><dt>Discovery &amp; Information Architecture</dt><dd>We audit your site and optimize navigation for conversions.</dd></div>
          <div><dt>Interactive Figma Prototype</dt><dd>High-fidelity desktop and mobile designs for your approval.</dd></div>
          <div><dt>Modern Frontend Engineering</dt><dd>Built with clean code, lightweight CMS, and pixel-perfect responsiveness.</dd></div>
          <div><dt>SEO Audit &amp; Launch Handoff</dt><dd>301 redirects, SEO indexing, analytics setup, and CMS training.</dd></div>
        </dl>
        <a class="pp-btn pp-btn--dark" href="/contact">Request Custom Demo Session</a>
      </div>
    </div>
  </section>

  <!-- KEY MODULES -->
  <section class="pp-sec" id="modules">
    <div class="pp-wrap">
      <div class="pp-head">
        <p class="pp-mono">Engineered Capabilities</p>
        <h2>Key Modules &amp; Core Architecture</h2>
        <p>Every module in Web Development is built from scratch around your actual departmental operations, eliminating unnecessary complexity.</p>
      </div>

      <div class="pp-cards">
        <article class="pp-card">
          <div class="pp-card__img"><img src="<?= asset('assets/image/web-icon/web-development/01-bespoke-ui-ux-tailored-to-your-brand.webp') ?>" alt="" loading="lazy" width="150" height="150"></div>
          <div class="pp-card__body">
            <p class="pp-tags"><span class="pp-tag pp-tag--blue">Figma to Code</span><span class="pp-tag pp-tag--purple">Zero Slop</span></p>
            <h3>Bespoke UI/UX Tailored to Your Brand</h3>
            <p>Never generic stock templates. Every layout, typography scale, and color harmony is tailored to reflect your industry standing.</p>
          </div>
        </article>

        <article class="pp-card">
          <div class="pp-card__img"><img src="<?= asset('assets/image/web-icon/web-development/02-sub-second-page-load-speeds-95-pagespeed.webp') ?>" alt="" loading="lazy" width="150" height="150"></div>
          <div class="pp-card__body">
            <p class="pp-tags"><span class="pp-tag pp-tag--green">Core Web Vitals</span><span class="pp-tag pp-tag--pink">Ultra Fast</span></p>
            <h3>Sub-Second Page Load Speeds (95+ PageSpeed)</h3>
            <p>Optimized server-side rendering, asset minification, modern WebP/AVIF formats, and clean semantic markup.</p>
          </div>
        </article>

        <article class="pp-card">
          <div class="pp-card__img"><img src="<?= asset('assets/image/web-icon/web-development/03-technical-seo-geo-ai-optimization.webp') ?>" alt="" loading="lazy" width="150" height="150"></div>
          <div class="pp-card__body">
            <p class="pp-tags"><span class="pp-tag pp-tag--purple">Schema.org</span><span class="pp-tag pp-tag--blue">GEO Ready</span></p>
            <h3>Technical SEO &amp; GEO AI Optimization</h3>
            <p>Rich Schema.org structured data, OpenGraph cards, optimized canonical tags, and content structured for Generative Search engines.</p>
          </div>
        </article>

        <article class="pp-card">
          <div class="pp-card__img"><img src="<?= asset('assets/image/web-icon/web-development/04-intuitive-content-management-cms.webp') ?>" alt="" loading="lazy" width="150" height="150"></div>
          <div class="pp-card__body">
            <p class="pp-tags"><span class="pp-tag pp-tag--pink">Easy Updates</span><span class="pp-tag pp-tag--green">No Code Needed</span></p>
            <h3>Intuitive Content Management (CMS)</h3>
            <p>Easily update case studies, blogs, team members, and testimonials without touching a single line of code.</p>
          </div>
        </article>

        <article class="pp-card">
          <div class="pp-card__img"><img src="<?= asset('assets/image/web-icon/web-development/05-interactive-lead-generation-whatsapp-ctas.webp') ?>" alt="" loading="lazy" width="150" height="150"></div>
          <div class="pp-card__body">
            <p class="pp-tags"><span class="pp-tag pp-tag--blue">WhatsApp Sync</span><span class="pp-tag pp-tag--purple">Lead Ingestion</span></p>
            <h3>Interactive Lead Generation &amp; WhatsApp CTAs</h3>
            <p>One-click WhatsApp chat triggers, direct phone dialers, interactive quote calculators, and automated email notifications.</p>
          </div>
        </article>

        <article class="pp-card">
          <div class="pp-card__img"><img src="<?= asset('assets/image/web-icon/web-development/06-enterprise-security-ssl-hardening.webp') ?>" alt="" loading="lazy" width="150" height="150"></div>
          <div class="pp-card__body">
            <p class="pp-tags"><span class="pp-tag pp-tag--green">Anti-Spam</span><span class="pp-tag pp-tag--pink">Daily Backups</span></p>
            <h3>Enterprise Security &amp; SSL Hardening</h3>
            <p>Content Security Policies (CSP), spam-protected forms with Turnstile/reCAPTCHA, and daily cloud backup routines.</p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- STACK -->
  <section class="pp-sec" id="stack">
    <div class="pp-wrap pp-stack">
      <div>
        <p class="pp-mono">Stack &amp; Deployment</p>
        <h2>Modern Tech Infrastructure</h2>
        <p class="pp-stack__lead">Built on production-hardened languages and database engines. Deployable on your own AWS/GCP cloud tenant or on-premise servers.</p>
        <ul class="pp-secure">
          <li><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Zero-Trust Role-Based Access Control (RBAC)</li>
          <li><i class="fa-solid fa-database" aria-hidden="true"></i> Automated Daily Backups &amp; Point-in-Time Recovery</li>
          <li><i class="fa-solid fa-lock" aria-hidden="true"></i> SSL/TLS End-to-End Cryptographic Encryption</li>
        </ul>
      </div>
      <div class="pp-panel">
        <div class="pp-panel__top"><p class="pp-mono">// Core Stack Deliverables</p><span class="pp-owned">100% Owned by Client</span></div>
        <ul class="pp-chips">
          <li>React</li><li>Tailwind CSS</li><li>Vite</li><li>TypeScript</li>
          <li>Schema.org</li><li>Cloudflare CDN</li><li>Docker Container Ready</li><li>CI/CD Automated Testing</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- PROVEN DEPLOYMENTS -->
  <section class="pp-sec" id="proof">
    <div class="pp-wrap">
      <div class="pp-head">
        <p class="pp-mono">Proven Production Deployments</p>
        <h2>Real Systems Built for Web Development</h2>
        <p>For over 12 years, Web Infotech has engineered bespoke systems for government bodies, educational institutes, corporates, and fast-growing businesses across Assam and beyond.</p>
        <p class="pp-count"><i class="fa-solid fa-layer-group" aria-hidden="true"></i> 4 Demonstrated Case Studies in this category</p>
      </div>

      <div class="pp-cases">

        <!-- CASE 1 -->
        <article class="pp-case">
          <div class="pp-case__top">
            <a class="pp-logo" href="https://example.com/" target="_blank" rel="noopener noreferrer" aria-label="Visit SELCO Foundation">
              <img src="<?= asset('assets/image/clients/21.webp') ?>" alt="SELCO Foundation logo" width="64" height="64" loading="lazy">
            </a>
            <div>
              <p class="pp-mono">Client Deployment #1</p>
              <h3>SELCO Foundation (Atal Incubation Centre - NITI Aayog)</h3>
            </div>
          </div>
          <p class="pp-tag pp-tag--blue">National Innovation &amp; Startup Ecosystem</p>
          <p class="pp-case__sub">Incubation Centre Dynamic Content Management Portal</p>
          <p class="pp-case__text">A high-impact website engineered on an intuitive Content Management System, enabling the incubation team to publish ongoing startup cohorts, incubation programmes, workshop announcements, and partner updates rapidly without needing a software developer.</p>
          <p class="pp-case__label">Key Delivered Architecture &amp; Features:</p>
          <ul class="pp-case__list">
            <li>No-Code Content Management System (CMS) for instant editorial updates</li>
            <li>Startup Incubation Programme &amp; Cohort Application Funnels</li>
            <li>Comprehensive Event Calendar, Mentorship Directory &amp; Announcement Hub</li>
            <li>Ultra-Fast Loading Performance compliant with government accessibility standards</li>
            <li>Search Engine Optimized (SEO) institutional web presence for national reach</li>
          </ul>
          <p class="pp-case__result"><i class="fa-solid fa-chart-line" aria-hidden="true"></i> Team Publishes Updates, Programmes &amp; Announcements Quickly Without Developers</p>
        </article>

        <!-- CASE 2 -->
        <article class="pp-case">
          <div class="pp-case__top">
            <a class="pp-logo" href="https://example.com/" target="_blank" rel="noopener noreferrer" aria-label="Visit Paul Brother Tours and Travels">
              <img src="<?= asset('assets/image/clients/22.webp') ?>" alt="Paul Brother Tours and Travels logo" width="64" height="64" loading="lazy">
            </a>
            <div>
              <p class="pp-mono">Client Deployment #2</p>
              <h3>Paul Brother Tours and Travels</h3>
            </div>
          </div>
          <p class="pp-tag pp-tag--purple">Tourism &amp; Travel Operations</p>
          <p class="pp-case__sub">Travel Website with Integrated Lead Management System</p>
          <p class="pp-case__text">A dynamic travel website with an administrative panel where the internal team can update and manage all page content independently. They can publish promotions, seasonal discounts, bestseller tour packages, and custom itineraries. A built-in lead management system captures customer inquiries entered on the site and from online ads, enabling centralized sales follow-ups directly inside the website.</p>
          <p class="pp-case__label">Key Delivered Architecture &amp; Features:</p>
          <ul class="pp-case__list">
            <li><strong>Self-Managed Tour Package CMS:</strong> Publish itineraries, promotions &amp; seasonal discounts</li>
            <li><strong>Integrated Lead Management System:</strong> Captures inquiry details directly on the website</li>
            <li><strong>Digital Ad Lead Ingestion:</strong> Direct ad campaign leads flow into the same internal dashboard</li>
            <li>Customer Follow-Up Pipeline with status tags, notes &amp; call scheduling</li>
            <li>Conversion-Focused Itinerary Pages with instant WhatsApp &amp; booking inquiry buttons</li>
          </ul>
          <p class="pp-case__result"><i class="fa-solid fa-chart-line" aria-hidden="true"></i> Built-In Lead Management Captures Site &amp; Ad Inquiries for Internal Follow-Up</p>
        </article>

        <!-- CASE 3 -->
        <article class="pp-case">
          <div class="pp-case__top">
            <a class="pp-logo" href="http://www.collegeofeducationboko.in/" target="_blank" rel="noopener noreferrer" aria-label="Visit College of Education, Boko">
              <img src="<?= asset('assets/image/clients/22.webp') ?>" alt="College of Education, Boko logo" width="64" height="64" loading="lazy">
            </a>
            <div>
              <p class="pp-mono">Client Deployment #3</p>
              <h3>College of Education, Boko</h3>
            </div>
          </div>
          <p class="pp-tag pp-tag--green">Collegiate Education &amp; Teacher Training</p>
          <p class="pp-case__sub">Academic College Website &amp; Dynamic Notice Management System</p>
          <p class="pp-case__text">A complete college website with CMS and admin panel. The college administration can add and customize navigation tabs and pages on the website without a developer. Professors can update syllabi, share digital study resources, assign coursework, and publish notices for students.</p>
          <p class="pp-case__label">Key Delivered Architecture &amp; Features:</p>
          <ul class="pp-case__list">
            <li><strong>Autonomous Tab &amp; Page Manager:</strong> College admin creates pages without a developer</li>
            <li><strong>Faculty Academic Hub:</strong> Professors publish syllabi, assignments &amp; study materials</li>
            <li><strong>Instant Student Noticeboard:</strong> Real-time broadcast of circulars, exams &amp; results</li>
            <li>Mobile-Responsive Layout optimized for students across diverse devices</li>
            <li>Comprehensive Institutional Accreditation &amp; Faculty Profile Showcase</li>
          </ul>
          <p class="pp-case__result"><i class="fa-solid fa-chart-line" aria-hidden="true"></i> Admin Adds &amp; Changes Tabs and Pages on Website Without a Developer</p>
        </article>

        <!-- CASE 4 -->
        <article class="pp-case">
          <div class="pp-case__top">
            <a class="pp-logo" href="https://example.com/" target="_blank" rel="noopener noreferrer" aria-label="Visit SLAC">
              <img src="<?= asset('assets/image/clients/23.webp') ?>" alt="SLAC logo" width="64" height="64" loading="lazy">
            </a>
            <div>
              <p class="pp-mono">Client Deployment #4</p>
              <h3>SLAC (From Concept to Creation)</h3>
            </div>
          </div>
          <p class="pp-tag pp-tag--pink">Creative Studio &amp; Event Management</p>
          <p class="pp-case__sub">Creative Event Website with Digital Invitation Booking System</p>
          <p class="pp-case__text">A sleek, modern corporate website integrated with a digital invitation booking system that makes event invites, guest reservations, and booking management simple and streamlined.</p>
          <p class="pp-case__label">Key Delivered Architecture &amp; Features:</p>
          <ul class="pp-case__list">
            <li><strong>Interactive Invitation Booking:</strong> Streamlined event RSVP and guest confirmations</li>
            <li>Automated Guest Capacity Tracking and instant digital pass delivery</li>
            <li>Creative Portfolio Showcase displaying past installations and events</li>
            <li>Minimalist High-Impact Visual Design aligned with contemporary creative standards</li>
            <li>Lead Generation Engine routing customer event inquiries directly to management</li>
          </ul>
          <p class="pp-case__result"><i class="fa-solid fa-chart-line" aria-hidden="true"></i> Integrated Invitation Booking System Makes Event Invites Simple to Manage</p>
        </article>

      </div>

      <p class="pp-partners"><strong>Notable Client Partners:</strong> Indian Railways, APDCL, ITC Limited, SELCO Foundation (NITI Aayog AIC), Sankaradeva Kalakshetra, The Rhino Culture, AiviMart, Medifio, FINTRA, Fixzo, Ashroi, Kuari Pukhuri Jatiya Vidyalaya, College of Education Boko.</p>

      <div class="pp-btns pp-btns--center">
        <a class="pp-btn pp-btn--grad" href="/contact">Build a custom system like this for your organization</a>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="pp-sec" id="faq">
    <div class="pp-wrap pp-faq">
      <div class="pp-head">
        <p class="pp-mono">Common Inquiries</p>
        <h2>Frequently Asked Questions About Web Development</h2>
      </div>
      <div class="pp-faq__list">
        <details>
          <summary>Will our existing SEO rankings drop if we redesign our website?</summary>
          <p>No. We perform strict URL mapping and set up automated 301 redirects to ensure your existing search engine rankings and backlink authority are 100% preserved.</p>
        </details>
        <details>
          <summary>Can our internal team edit text and photos after launch?</summary>
          <p>Answer to be added.</p>
        </details>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="pp-sec">
    <div class="pp-wrap">
      <div class="pp-cta">
        <h2>Ready to Build or Customize Your Web Development?</h2>
        <p>Our systems engineers analyze your exact workflows and provide an architectural blueprint with timeline and fixed-price quotation.</p>
        <div class="pp-btns pp-btns--center">
          <a class="pp-btn pp-btn--grad" href="/schedule-a-meeting">Schedule Architecture Meeting</a>
          <a class="pp-btn pp-btn--light" href="/products">Browse Other Products</a>
        </div>
      </div>
    </div>
  </section>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>