<?php
http_response_code(404);
$title       = '404 — Page Not Found | Web Infotech';
$description = 'The page you are looking for does not exist.';
require __DIR__ . '/includes/header.php';
?>

<style>
  /* ============================================================
   404 PAGE — append to your existing CSS
   ============================================================ */
.page-404 {
  min-height: calc(100vh - 82px);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 6rem 1.5rem;
}

.error-card {
  max-width: 480px;
  text-align: center;
  padding: 2.75rem 2.5rem;
  background: rgba(255, 255, 255, 0.03);
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 20px;
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
      display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

.error-card img {
  width: 100%;
  max-width: 400px;
  height: auto;
  border-radius: 12px;
  margin-bottom: 1.75rem;
}

.error-card h1 {
  color: #f1f5f9;
  font-size: 1.6rem;
  font-weight: 600;
  margin: 0 0 0.75rem;
  line-height: 1.3;
}

.error-card p {
  color: #94a3b8;
  font-size: 0.98rem;
  line-height: 1.6;
  margin: 0 0 2rem;
}

.error-actions {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 1rem;
}

.error-link {
  color: #7dabff;
  font-size: 0.9rem;
  text-decoration: none;
  transition: color 0.2s;
}
.error-link:hover { color: #a78bfa; }

@media (max-width: 480px) {
  .error-card { padding: 2.25rem 1.5rem; }
}
</style>

<section class="page-404">
  <div class="error-card">
    <img src="<?= asset('assets/image/404.gif') ?>" alt="Animated illustration of a road looping through a giant 404" width="420" height="210">

    <h1>This page took a detour</h1>
    <p>The page you're looking for isn't here anymore &mdash; it may have moved, or the link is out of date.</p>

    <div class="error-actions">
      <a href="/" class="nav-cta">Back to home</a>
      <a href="/contact" class="error-link">Or talk to us about your project &rarr;</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>