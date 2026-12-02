<?php
require __DIR__ . '/inc/head.php';
page_head('Thank You | ABI LAW FIRM', 'Your consultation request has been received.', '/thank-you', true, [], 'thanks.css');
?>
<body>
<?php if (IS_LIVE && CONV_FORM): ?>
<script>
  // "GC - Lead Form" conversion: fired here, once per real submission. The form sets "leadSent"
  // just before redirecting; it is cleared now, so a refresh or a direct visit does not count again.
  (function () {
    var sent = false;
    try { sent = sessionStorage.getItem('leadSent'); sessionStorage.removeItem('leadSent'); } catch (e) {}
    if (sent) gtag('event', 'conversion', { send_to: '<?= CONV_FORM ?>' });
  })();
</script>
<?php endif; ?>
<header><div class="wrap"><a href="<?= BASE ?>/"><img src="https://landing.abilawfirm.in/images/logo.avif" alt="ABI LAW FIRM" width="197" height="50"></a></div></header>
<main>
  <div class="wrap">
    <div class="box">
      <div class="tick"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></div>
      <h1>Thank You for Your Enquiry</h1>
      <p>Your consultation request has been received. We'll call you back within <?= t(REPLY_TIME) ?>.</p>
      <p style="font-size:14px">All information you share with us is kept strictly confidential.</p>
      <div class="ctas">
        <a href="tel:<?= PHONE ?>" class="btn btn-gold">Call <?= PHONE_SHOW ?></a>
        <a href="https://api.whatsapp.com/send?phone=<?= WA_NUMBER ?>" target="_blank" rel="noopener" class="btn btn-dark">WhatsApp Us</a>
        <a href="<?= BASE ?>/" class="btn btn-line">Back to Home</a>
      </div>
    </div>
  </div>
</main>
<footer>© <?= date('Y') ?> ABI LAW FIRM. All rights reserved.</footer>
<?php site_script(); ?>
</body>
</html>
