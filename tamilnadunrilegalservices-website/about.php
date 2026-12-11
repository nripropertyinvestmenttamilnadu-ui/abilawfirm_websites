<?php
require __DIR__ . '/inc/layout.php';
page_header(
  'About Us | Advocate ' . FOUNDER . ' | ' . BRAND,
  BRAND . ' was founded by Advocate ' . FOUNDER . ', who lived in the USA for over five years, to help Indians abroad with legal matters in Tamil Nadu. Office opposite the Madras High Court, Chennai.',
  '/about', false, [breadcrumb_schema(['Home' => '/', 'About Us' => '/about'])], 'about');
?>
<section class="hero hero-inner">
  <div class="wrap one">
    <div>
      <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a> <span>/</span> <span aria-current="page">About Us</span></nav>
      <div class="eyebrow">About us</div>
      <h1>A Chennai practice <span class="gold">built for Indians abroad</span></h1>
      <p class="lead">We help NRIs protect their property, settle family matters and run court cases in Tamil Nadu, without having to be there.</p>
    </div>
  </div>
</section>

<section class="founder">
  <div class="wrap">
    <figure><img src="/assets/img/founder.jpg" alt="Advocate <?= FOUNDER ?>" width="449" height="559"></figure>
    <div>
      <div class="eyebrow">Our founder</div>
      <h2 class="sec-title">Advocate <?= FOUNDER ?></h2>
      <p>Advocate <?= FOUNDER ?> lived in the USA for over five years. That experience showed her the real problems Indians abroad face with legal matters back home: you cannot travel often, relatives handling things in your absence may neglect them, and your movable and immovable assets in India need protecting.</p>
      <p>She founded <?= BRAND ?> to give NRIs a reliable, transparent way to handle these matters, combining her legal practice in Chennai with an understanding of life abroad. The practice works alongside the advocates of ABI Law Firm, from the office opposite the Madras High Court.</p>
    </div>
  </div>
</section>

<section class="practice-bg">
  <div class="wrap">
    <div class="sec-head center"><div class="eyebrow">How we support you</div><h2 class="sec-title">Three things every client gets</h2></div>
    <div class="why-grid three">
      <div class="why-item"><span class="ic"><?= icon('video') ?></span><h3>Consultation</h3><p>A full review of your facts and documents, with legal advice by video, call, email or in person.</p></div>
      <div class="why-item"><span class="ic"><?= icon('court') ?></span><h3>Engagement</h3><p>The full range of work to manage your matter, in court and out of court, across Tamil Nadu.</p></div>
      <div class="why-item"><span class="ic"><?= icon('chat') ?></span><h3>Regular updates</h3><p>Continuous communication by WhatsApp, email or the channel you prefer, so you always know where things stand.</p></div>
    </div>
  </div>
</section>

<?= reviews_section() ?>

<?php page_footer(); ?>
