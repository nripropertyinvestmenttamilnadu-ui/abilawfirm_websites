<?php
require __DIR__ . '/inc/layout.php';
page_header(
  'NRI Legal Services in Tamil Nadu | Property, Family & Inheritance | ' . BRAND,
  'Legal help for NRIs with property, power of attorney, inheritance, partition, divorce and court matters in Tamil Nadu. Video consultations, no need to travel. Office opposite the Madras High Court, Chennai.',
  '/', false, [], 'home');
?>

<!-- HERO -->
<section class="hero home-hero" id="top">
  <div class="wrap">
    <div class="hero-copy">
      <div class="eyebrow">For Indians living abroad</div>
      <h1>Across the sea, be worry-free. <span class="gold">Your legal team in Tamil Nadu we'll be.</span></h1>
      <p class="lead">Property, power of attorney, inheritance, divorce and court cases, handled by our advocates in Chennai. Consult by video, sign through power of attorney and get updates on WhatsApp, without flying down.</p>
      <ul class="hero-points">
        <li><?= icon('check') ?><span>Founded by an advocate who lived in the USA and knows NRI problems first-hand</span></li>
        <li><?= icon('check') ?><span>Office opposite the Madras High Court, matters across Tamil Nadu</span></li>
        <li><?= icon('check') ?><span>Video consultations at a time that suits your time zone</span></li>
        <li><?= icon('check') ?><span>A clear quote before any work starts</span></li>
      </ul>
      <div class="ctas">
        <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-wa"><?= icon('wa') ?>WhatsApp us</a>
        <a href="tel:<?= PHONE ?>" class="btn btn-outline"><?= icon('phone') ?><?= PHONE_SHOW ?></a>
      </div>
      <p class="hero-countries"><?= icon('plane') ?>Helping NRIs in the USA, UK, Canada, Australia, Singapore, Malaysia, the Gulf and beyond</p>
    </div>
    <div id="enquire"><?= lead_form() ?></div>
  </div>
</section>

<!-- TRUST STRIP -->
<div class="trust">
  <div class="wrap">
    <div class="trust-item"><?= icon('court') ?><span><b>Opposite the Madras High Court</b>Chennai office, cases across Tamil Nadu</span></div>
    <div class="trust-item"><?= icon('video') ?><span><b>Video consultations</b>At a time that suits your time zone</span></div>
    <div class="trust-item"><?= icon('key') ?><span><b>No need to fly down</b>Sign through power of attorney</span></div>
    <div class="trust-item"><?= icon('wa') ?><span><b>Updates on WhatsApp</b>After every step and hearing</span></div>
  </div>
</div>

<!-- SERVICES -->
<section id="services">
  <div class="wrap">
    <div class="sec-head center">
      <div class="eyebrow">How we can help</div>
      <h2 class="sec-title">What do you need help with?</h2>
      <p class="sec-sub">Choose your situation. Each page explains what we do, the documents you need and how it works from abroad.</p>
    </div>
    <div class="svc-grid">
      <?php foreach (['property-verification', 'property-registration', 'property-purchase-sale', 'power-of-attorney', 'partition-inheritance', 'property-disputes', 'divorce-family', 'court-cases'] as $slug) echo service_card($slug); ?>
    </div>

    <div class="svc-directory">
      <div class="dir-head">
        <h3>All <?= count($SERVICES) ?> services</h3>
        <a class="btn btn-wa btn-sm" href="<?= e(wa_link('Hello Tamil Nadu NRI Legal Services, I live abroad and have a legal question about Tamil Nadu.')) ?>" target="_blank" rel="noopener"><?= icon('wa') ?>Not sure? Ask us</a>
      </div>
      <div class="dir-cols">
        <?php foreach ($SERVICE_GROUPS as $gKey => $gLabel): ?>
        <div>
          <h4><?= e($gLabel) ?></h4>
          <ul><?php foreach ($SERVICES as $dSlug => $d): if ($d['group'] !== $gKey) continue; ?><li><a href="/services/<?= $dSlug ?>"><?= icon($d['icon']) ?><?= e($d['title']) ?></a></li><?php endforeach; ?></ul>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- WHY US -->
<section class="why" id="why">
  <div class="wrap">
    <div class="sec-head center">
      <div class="eyebrow">Why NRIs choose us</div>
      <h2 class="sec-title">Built around the problems of living abroad</h2>
    </div>
    <div class="why-grid">
      <div class="why-item"><span class="ic"><?= icon('plane') ?></span><h3>No need to travel</h3><p>Power of attorney, video consultations and court representation mean most matters finish without you flying to India.</p></div>
      <div class="why-item"><span class="ic"><?= icon('user') ?></span><h3>An advocate who has lived abroad</h3><p>Our founder lived in the USA for over five years, so she understands time zones, distance and relatives who don't follow up.</p></div>
      <div class="why-item"><span class="ic"><?= icon('court') ?></span><h3>Opposite the Madras High Court</h3><p>Our Chennai office sits across from the High Court, with matters handled across Tamil Nadu.</p></div>
      <div class="why-item"><span class="ic"><?= icon('chat') ?></span><h3>Updates you can count on</h3><p>A WhatsApp or email update after every step or hearing, with copies of documents and orders.</p></div>
      <div class="why-item"><span class="ic"><?= icon('lock') ?></span><h3>Confidential and transparent</h3><p>Your family matters stay private, and you get a clear quote before any work begins.</p></div>
      <div class="why-item"><span class="ic"><?= icon('shield') ?></span><h3>Your property protected</h3><p>We act fast on encroachment, misuse of power of attorney and fraudulent deeds.</p></div>
    </div>
  </div>
</section>

<!-- PROCESS -->
<section class="process" id="process">
  <div class="wrap">
    <div class="sec-head center">
      <div class="eyebrow">How it works</div>
      <h2 class="sec-title">From your first message to a resolved matter</h2>
    </div>
    <?= process_steps() ?>
    <?= timezone_box() ?>
    <div class="center-cta"><a href="/how-it-works" class="btn btn-outline-light">See the full process &amp; power of attorney guide <?= icon('arrow') ?></a></div>
  </div>
</section>

<!-- FOUNDER -->
<section class="founder" id="about">
  <div class="wrap">
    <figure><img src="/assets/img/founder.jpg" alt="Advocate <?= FOUNDER ?>, founder of <?= BRAND ?>" width="449" height="559" loading="lazy"></figure>
    <div>
      <div class="eyebrow">About the founder</div>
      <h2 class="sec-title">Advocate <?= FOUNDER ?></h2>
      <p>Having lived in the USA for over five years, Advocate <?= FOUNDER ?> saw first-hand how hard it is for Indians abroad to manage legal matters back home: you cannot travel often, relatives handling things may neglect them, and your property in India needs protecting.</p>
      <p>That experience led her to found <?= BRAND ?>, a practice dedicated to NRIs with matters in Tamil Nadu, working alongside the advocates of ABI Law Firm from the Chennai office opposite the Madras High Court.</p>
      <div class="ctas"><a href="/about" class="btn btn-outline">About us <?= icon('arrow') ?></a></div>
    </div>
  </div>
</section>

<?= reviews_section() ?>

<!-- FAQ -->
<section class="faq-sec" id="faq">
  <div class="wrap narrow">
    <div class="sec-head center"><div class="eyebrow">FAQs</div><h2 class="sec-title">Common questions from NRIs</h2></div>
    <?= faq($FAQS) ?>
  </div>
</section>

<!-- CONTACT -->
<section class="contact-sec" id="contact">
  <div class="wrap">
    <div class="contact-grid">
      <div>
        <div class="eyebrow">Contact</div>
        <h2 class="sec-title">Talk to us from anywhere</h2>
        <div class="c-items">
          <a class="c-item" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener"><?= icon('wa') ?><span><b>WhatsApp</b><?= PHONE_SHOW ?></span></a>
          <a class="c-item" href="tel:<?= PHONE ?>"><?= icon('phone') ?><span><b>Call</b><?= PHONE_SHOW ?></span></a>
          <a class="c-item" href="mailto:<?= EMAIL ?>"><?= icon('mail') ?><span><b>Email</b><?= EMAIL ?></span></a>
          <div class="c-item"><?= icon('pin') ?><span><b>Office</b><?= e(ADDRESS) ?> (<?= ADDRESS_NOTE ?>)</span></div>
        </div>
        <?= timezone_box() ?>
      </div>
      <?= lead_form('', 'Request a call back') ?>
    </div>
  </div>
</section>

<?php page_footer(false); ?>
