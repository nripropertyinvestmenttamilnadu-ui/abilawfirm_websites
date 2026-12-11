<?php
require_once __DIR__ . '/inc/layout.php';
if (!headers_sent()) http_response_code(404);
page_header('Page Not Found | ' . BRAND, 'The page you are looking for could not be found.', '/404', true);
?>
<section class="thanks">
  <div class="wrap">
    <div class="center-box">
      <h1>Page not found</h1>
      <p>The page you are looking for has moved or does not exist.</p>
      <div class="btns">
        <a href="/services/" class="btn btn-gold">See our services</a>
        <a href="/" class="btn btn-outline">Back to home</a>
      </div>
    </div>
  </div>
</section>
<?php page_footer(false); ?>
