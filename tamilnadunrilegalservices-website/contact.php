<?php
require __DIR__ . '/inc/layout.php';
page_header(
  'Contact Us | WhatsApp, Call or Book a Video Consultation | ' . BRAND,
  'Contact ' . BRAND . ' from anywhere in the world: WhatsApp or call ' . PHONE_SHOW . ', email, or request a call back. Office opposite the Madras High Court, George Town, Chennai.',
  '/contact', false, [breadcrumb_schema(['Home' => '/', 'Contact' => '/contact'])], 'contact');
?>
<section class="hero hero-inner">
  <div class="wrap one">
    <div>
      <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a> <span>/</span> <span aria-current="page">Contact</span></nav>
      <div class="eyebrow">Contact</div>
      <h1>Talk to us <span class="gold">from anywhere in the world</span></h1>
      <p class="lead">WhatsApp is usually the quickest way to reach us. Or request a call back and we will contact you at a time that suits your time zone.</p>
    </div>
  </div>
</section>

<section class="contact-sec" id="enquire">
  <div class="wrap">
    <div class="contact-grid">
      <div>
        <div class="c-items">
          <a class="c-item" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener"><?= icon('wa') ?><span><b>WhatsApp</b><?= PHONE_SHOW ?></span></a>
          <a class="c-item" href="tel:<?= PHONE ?>"><?= icon('phone') ?><span><b>Call</b><?= PHONE_SHOW ?></span></a>
          <a class="c-item" href="mailto:<?= EMAIL ?>"><?= icon('mail') ?><span><b>Email</b><?= EMAIL ?></span></a>
          <div class="c-item"><?= icon('pin') ?><span><b>Office</b><?= e(ADDRESS) ?> (<?= ADDRESS_NOTE ?>)</span></div>
          <div class="c-item"><?= icon('clock') ?><span><b>Office hours</b><?= HOURS ?></span></div>
        </div>
        <?= timezone_box() ?>
        <iframe class="map" title="<?= BRAND ?> office on Google Maps" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
          src="https://maps.google.com/maps?q=<?= GEO_LAT ?>,<?= GEO_LNG ?>&amp;z=17&amp;output=embed"></iframe>
      </div>
      <?= lead_form('', 'Request a call back') ?>
    </div>
  </div>
</section>

<?php page_footer(false); ?>
