<?php
require __DIR__ . '/inc/layout.php';
page_header('Thank You | ' . BRAND, 'Your consultation request has been received.', '/thank-you', true);
?>
<?php if (IS_LIVE && CONV_FORM): ?>
<script>
  // Lead form conversion. Fired here (not on the form page) because the form redirects straight
  // to this page, and a hit sent just before a redirect can be lost. site.js sets "leadSent" only
  // after a successful submit, so refreshing or visiting this page directly does not count again.
  (function () {
    var sent = false;
    try { sent = sessionStorage.getItem('leadSent'); sessionStorage.removeItem('leadSent'); } catch (e) {}
    if (sent) gtag('event', 'conversion', { send_to: '<?= CONV_FORM ?>' });
  })();
</script>
<?php endif; ?>
<section>
  <div class="wrap">
    <div class="center-box">
      <div class="tick-ic">✓</div>
      <h1>Thank You for Your Enquiry</h1>
      <p>Your request has been received. We'll reply within 1 working day <mark class="confirm">[CONFIRM: reply time]</mark> on WhatsApp or by phone, keeping your time zone in mind.</p>
      <p style="font-size:14px">Tamil Nadu matters only. All information you share with us is kept strictly confidential.</p>
      <p style="font-size:15px">Need to talk sooner? Message us on WhatsApp.</p>
      <div class="btns">
        <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-wa"><?= icon('wa') ?>WhatsApp Us</a>
        <a href="/" class="btn btn-outline">Back to Home</a>
      </div>
    </div>
  </div>
</section>
<?php page_footer(false); ?>
