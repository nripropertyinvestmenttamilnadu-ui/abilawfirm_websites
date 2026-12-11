<?php
require __DIR__ . '/inc/layout.php';
page_header('Thank You | ' . BRAND, 'Your enquiry has been received.', '/thank-you', true);
?>
<section class="thanks">
  <div class="wrap">
    <div class="center-box">
      <div class="tick-ic"><?= icon('check') ?></div>
      <h1>Thank you for your enquiry</h1>
      <p>Your request has been received. Our team will contact you on WhatsApp or by phone, keeping your time zone in mind.</p>
      <p class="muted">Everything you share with us is kept strictly confidential.</p>
      <div class="btns">
        <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-wa"><?= icon('wa') ?>WhatsApp us now</a>
        <a href="/" class="btn btn-outline">Back to home</a>
      </div>
    </div>
  </div>
</section>
<?php page_footer(false); ?>
