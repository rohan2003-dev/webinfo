<?php
$title       = 'All Products & Custom Software Solutions | Web Infotech';
$description = 'Explore every software suite, enterprise platform, e-commerce storefront, mobile app, and web solution we build in one place.';
$extra_css   = ['product-page.css', 'products-catalog.css'];
require __DIR__ . '/includes/header.php';

$all_products = [
  'ecommerce-solutions' => [
    'slug'         => 'ecommerce-solutions',
    'tone'         => 'orange',
    'categoryIcon' => 'fa-bag-shopping',
    'pill'         => 'High Conversion',
    'h1Grad'       => 'E-Commerce',
    'h1Rest'       => 'Platforms',
    'lead'         => 'Web Infotech crafts bespoke e-commerce platforms engineered to convert visitors into loyal customers with sub-second product filtering, resilient payment fallbacks, and direct integration with Indian courier services.',
    'previewImg'   => 'assets/image/web-icon/ecommerce-solutions/01-sub-second-product-search-filtering.webp',
    'modules'      => [
      'Sub-Second Product Search & Filtering',
      'Indian Payment Gateways & Cash-on-Delivery (COD)',
      'Automated Courier API Integration',
      'Abandoned Cart Recovery Engine',
      'B2B Wholesale & Bulk Discount Rules',
      'Progressive Web App (PWA) Performance',
    ],
    'caseCount'    => 5,
    'statStrong'   => '99.98%',
    'statRest'     => 'Checkout Transaction Reliability',
  ],
  'operation-management' => [
    'slug'         => 'operation-management',
    'tone'         => 'cyan',
    'categoryIcon' => 'fa-diagram-project',
    'pill'         => 'Enterprise Core',
    'h1Grad'       => 'OMS',
    'h1Rest'       => '- Operation Management System',
    'lead'         => 'Web Infotech’s Operation Management System (OMS) eliminates departmental silos by digitizing complex organizational workflows, automating approval hierarchies, allocating physical and human resources, and providing executive transparency.',
    'previewImg'   => 'assets/image/web-icon/operation-management/01-multi-department-workflow-orchestration.webp',
    'modules'      => [
      'Multi-Department Workflow Orchestration',
      'Real-Time SLA & Bottleneck Monitoring',
      'Asset & Operational Resource Allocation',
      'Automated Ticket & Incident Escalation',
      'Compliance & Audit Trail Recording',
      'Custom KPI & Executive Dashboards',
    ],
    'caseCount'    => 5,
    'statStrong'   => '45%',
    'statRest'     => 'Lift in Process Velocity',
  ],
  'saas-platforms' => [
    'slug'         => 'saas-platforms',
    'tone'         => 'purple',
    'categoryIcon' => 'fa-cloud',
    'pill'         => 'Multi-Tenant',
    'h1Grad'       => 'SaaS',
    'h1Rest'       => '- Software as a Service',
    'lead'         => 'Have a software idea or transforming internal business tools into a commercial subscription product? Web Infotech engineers scalable SaaS foundations built to scale from 10 to 100,000+ active enterprise tenants without architectural rewrites.',
    'previewImg'   => 'assets/image/web-icon/saas-platforms/01-multi-tenant-database-isolation.webp',
    'modules'      => [
      'Multi-Tenant Database Isolation',
      'Subscription Lifecycle & Recurring Billing',
      'Granular Role-Based Access Control (RBAC)',
      'Automated Self-Service Onboarding',
      'Metered Usage Tracking & Overage Invoicing',
      'White-Labeling & Custom Domain Routing',
    ],
    'caseCount'    => 4,
    'statStrong'   => 'Sub-50ms',
    'statRest'     => 'API Microservice Response Time',
  ],
  'erp' => [
    'slug'         => 'erp',
    'tone'         => 'indigo',
    'categoryIcon' => 'fa-building-columns',
    'pill'         => 'Flagship Platform',
    'h1Grad'       => 'ERP',
    'h1Rest'       => '- Enterprise Resource Planning',
    'lead'         => 'Web Infotech’s ERP platform replaces fragmented spreadsheets and disconnected tools with a singular, unified digital backbone. Built specifically to handle Indian regulatory mandates (GST, e-invoicing, TDS) and multi-branch procurement hierarchies.',
    'previewImg'   => 'assets/image/web-icon/erp/01-double-entry-accounting-statutory-gst.webp',
    'modules'      => [
      'Double-Entry Accounting & Statutory GST',
      'Procurement & Vendor Approval Matrices',
      'Comprehensive HRMS & Biometric Payroll',
      'Multi-Branch Inventory & Warehousing',
      'Manufacturing Bill of Materials (BOM)',
      'Executive Real-Time KPI Dashboards',
    ],
    'caseCount'    => 4,
    'statStrong'   => '100%',
    'statRest'     => 'Audit Ready Compliance',
  ],
  'school-erp' => [
    'slug'         => 'school-erp',
    'tone'         => 'green',
    'categoryIcon' => 'fa-graduation-cap',
    'pill'         => 'Campus Automation',
    'h1Grad'       => 'School',
    'h1Rest'       => 'Management System',
    'lead'         => 'Web Infotech’s School Management System (SMS) empowers schools, colleges, and university trusts with modern administrative automation. Say goodbye to manual fee registers, lost report cards, and chaotic admission lines.',
    'previewImg'   => 'assets/image/web-icon/school-erp/01-online-admissions-student-information-sis.webp',
    'modules'      => [
      'Online Admissions & Student Information (SIS)',
      'Digital Fee Collection & Automated Receipts',
      'Biometric Attendance & Leave Tracking',
      'Automated Examination & Grade Book Generation',
      'Parent-Teacher Communication & Push Notifications',
      'School Transport & Live GPS Tracking',
    ],
    'caseCount'    => 4,
    'statStrong'   => '20+',
    'statRest'     => 'Hours Saved Weekly in Admin Operations',
  ],
  'custom-software' => [
    'slug'         => 'custom-software',
    'tone'         => 'indigo',
    'categoryIcon' => 'fa-layer-group',
    'pill'         => '100% Built Around Your Business',
    'h1Grad'       => 'Customized Software',
    'h1Rest'       => 'Solutions',
    'lead'         => 'Off-the-shelf software forces your team to bend around rigid templates and recurring per-seat charges. Web Infotech designs and builds customized software from scratch to match your real operations, approvals, billing rules, and team roles.',
    'previewImg'   => 'assets/image/web-icon/customized-software/01-custom-workflow-approval-automation.webp',
    'modules'      => [
      'Custom Workflow & Approval Automation',
      'Dedicated Multi-Role Portals & Dashboards',
      'Third-Party API & Hardware Integrations',
      'Executive Dashboards & One-Click Reports',
      'Automated GST Billing, Receipts & Ledgers',
      'Legacy Software Modernization & Cloud Migration',
    ],
    'caseCount'    => 5,
    'statStrong'   => '100%',
    'statRest'     => 'Custom Fit Architecture',
  ],
  'mobile-apps' => [
    'slug'         => 'mobile-apps',
    'tone'         => 'blue',
    'categoryIcon' => 'fa-mobile-screen',
    'pill'         => 'Cross Platform',
    'h1Grad'       => 'Mobile App Development',
    'h1Rest'       => '(iOS & Android)',
    'lead'         => 'From enterprise field workforce coordination to high-retention consumer mobile platforms, Web Infotech engineers native-quality iOS and Android applications specializing in offline-first data synchronization and biometric security.',
    'previewImg'   => 'assets/image/web-icon/mobile-apps/01-cross-platform-flutter-react-native-build.webp',
    'modules'      => [
      'Cross-Platform Flutter & React Native Build',
      'Offline-First SQLite Synchronization',
      'Push Notifications & Engagement Automation',
      'Hardware Sensor & Device Integration',
      'Payment Gateway & In-App Purchases',
      'Real-Time Geolocation & Live Map Tracking',
    ],
    'caseCount'    => 5,
    'statStrong'   => '4.9 ★',
    'statRest'     => 'App Store & Play Store User Rating',
  ],
  'web-development' => [
    'slug'         => 'web-development',
    'tone'         => 'purple',
    'categoryIcon' => 'fa-code',
    'pill'         => 'Brand Presence',
    'h1Grad'       => 'Website Development',
    'h1Rest'       => '& Redesign',
    'lead'         => 'Your website is the single most critical touchpoint for potential enterprise clients and institutional partners. Web Infotech designs and builds modern web experiences that load instantaneously, look exceptional on all screens, and convey authority.',
    'previewImg'   => 'assets/image/web-icon/web-development/01-bespoke-ui-ux-tailored-to-your-brand.webp',
    'modules'      => [
      'Bespoke UI/UX Tailored to Your Brand',
      'Sub-Second Page Load Speeds (95+ PageSpeed)',
      'Technical SEO & GEO AI Optimization',
      'Enterprise CMS & Headless Architecture',
      'Interactive Web Tools & Product Configurator',
      'ADA Compliance & Enterprise Security Hardening',
    ],
    'caseCount'    => 4,
    'statStrong'   => '98/100',
    'statRest'     => 'Google Core Web Vitals Benchmark',
  ],
];

$catalog_order = [
  'ecommerce-solutions',
  'operation-management',
  'saas-platforms',
  'erp',
  'school-erp',
  'custom-software',
  'mobile-apps',
  'web-development',
];

$ordered_products = [];
foreach ($catalog_order as $slug) {
  if (isset($all_products[$slug])) {
    $ordered_products[] = $all_products[$slug];
  }
}
foreach ($all_products as $slug => $prod) {
  if (!in_array($slug, $catalog_order, true)) {
    $ordered_products[] = $prod;
  }
}
?>

<div class="pp">
  <!-- HERO -->
  <section class="pp-hero">
    <div class="pp-hero__copy">
      <p class="pp-pill">
        <i class="fa-solid fa-grip" aria-hidden="true"></i> All Products
      </p>
      <p class="pp-eyebrow">Web Infotech · Built to evolve</p>
      <h1>
        <span class="pp-grad">All Software Products</span> &amp; Digital Solutions
      </h1>
      <p class="pp-lead">
        Explore every software suite, enterprise platform, e-commerce storefront, mobile app, and web solution we build in one place. Select any product below to open its full dedicated page.
      </p>
      <div class="pp-btns">
        <a class="pp-btn pp-btn--grad" href="/schedule-a-meeting">
          <i class="fa-solid fa-arrow-right" aria-hidden="true"></i> Schedule 1-on-1 Walkthrough
        </a>
        <a class="pp-btn pp-btn--ghost" href="/contact">
          Talk With An Expert
        </a>
      </div>
      <ul class="pp-checks">
        <li>100% Tailored Workflows</li>
        <li>Full Source Code Ownership</li>
        <li>Zero Hidden Fee</li>
      </ul>
    </div>

    <div class="pp-hero__visual">
      <div class="pp-bench">
        <p class="pp-mono">All Products Overview</p>
        <p class="pp-stat">
          <strong><?= count($ordered_products) ?></strong> Core Suites
        </p>
        <p class="pp-stat__cap">
          Custom Software, Enterprise ERPs, Web Portals &amp; Mobile Apps
        </p>
        <dl class="pp-specs">
          <div>
            <dt>Enterprise &amp; Operations:</dt>
            <dd>E-Commerce, OMS, SaaS, ERP &amp; School Management</dd>
          </div>
          <div>
            <dt>Custom &amp; Mobility:</dt>
            <dd>Customized Software Builds &amp; iOS/Android Apps</dd>
          </div>
          <div>
            <dt>Web Experience:</dt>
            <dd>Website Development &amp; High-Speed Redesign</dd>
          </div>
        </dl>
        <a class="pp-btn pp-btn--dark" href="/contact">
          Request Custom Architecture Blueprint
        </a>
      </div>
    </div>
  </section>

  <!-- ALL PRODUCTS DIRECTORY -->
  <section class="pp-sec" id="all-products">
    <div class="pp-wrap">
      <div class="pp-head">
        <p class="pp-mono">Complete Product Directory</p>
        <h2>Every Product &amp; Engineering Suite</h2>
        <p>
          Click any product below to explore its full module breakdown, architecture, delivery workflow, and live production case studies.
        </p>
      </div>

      <div class="pp-catalog-grid">
        <?php foreach ($ordered_products as $product): ?>
          <article class="pp-catalog-card">
            <div class="pp-catalog-card__head">
              <span class="wi-chip wi-tone-<?= htmlspecialchars($product['tone']) ?>">
                <i class="fa-solid <?= htmlspecialchars($product['categoryIcon']) ?>" aria-hidden="true"></i>
              </span>
              <span class="pp-mono"><?= htmlspecialchars($product['pill']) ?></span>
            </div>

            <?php if (!empty($product['previewImg'])): ?>
              <a href="/products/<?= htmlspecialchars($product['slug']) ?>" class="pp-catalog-card__preview">
                <img
                  src="<?= asset($product['previewImg']) ?>"
                  alt="<?= htmlspecialchars($product['h1Grad'] . ' ' . $product['h1Rest']) ?>"
                  loading="lazy"
                >
              </a>
            <?php endif; ?>

            <h3 class="pp-catalog-card__title">
              <a href="/products/<?= htmlspecialchars($product['slug']) ?>">
                <?= htmlspecialchars($product['h1Grad']) ?> <?= htmlspecialchars($product['h1Rest']) ?>
              </a>
            </h3>

            <p class="pp-catalog-card__lead">
              <?= htmlspecialchars($product['lead']) ?>
            </p>

            <ul class="pp-catalog-card__modules">
              <?php foreach (array_slice($product['modules'], 0, 3) as $mod): ?>
                <li>
                  <i class="fa-solid fa-check" aria-hidden="true"></i>
                  <span><?= htmlspecialchars($mod) ?></span>
                </li>
              <?php endforeach; ?>
            </ul>

            <div class="pp-catalog-card__foot">
              <div>
                <div class="pp-catalog-card__meta">
                  <?= count($product['modules']) ?> Modules
                  <?= $product['caseCount'] > 0 ? ' · ' . $product['caseCount'] . ' Cases' : '' ?>
                </div>
                <div class="pp-catalog-card__stat">
                  <?= htmlspecialchars($product['statStrong']) ?> <?= htmlspecialchars($product['statRest']) ?>
                </div>
              </div>
              <a href="/products/<?= htmlspecialchars($product['slug']) ?>" class="pp-btn pp-btn--grad pp-catalog-card__btn">
                Explore <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
