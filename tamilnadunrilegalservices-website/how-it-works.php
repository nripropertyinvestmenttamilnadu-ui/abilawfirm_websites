<?php
require __DIR__ . '/inc/layout.php';
page_header(
  'How It Works for NRIs: Consultation, Power of Attorney & Updates | ' . BRAND,
  'How we handle your legal matter in Tamil Nadu while you live abroad: video consultation, a clear quote, power of attorney step by step, sending documents and regular updates.',
  '/how-it-works', false, [breadcrumb_schema(['Home' => '/', 'How It Works' => '/how-it-works'])], 'how');
?>
<section class="hero hero-inner">
  <div class="wrap one">
    <div>
      <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a> <span>/</span> <span aria-current="page">How It Works</span></nav>
      <div class="eyebrow">How it works</div>
      <h1>Handled in Tamil Nadu, <span class="gold">while you stay where you are</span></h1>
      <p class="lead">Most NRI matters finish without a trip to India. Here is exactly how we work, how a power of attorney is made, and how you stay in control from abroad.</p>
    </div>
  </div>
</section>

<section class="process">
  <div class="wrap">
    <div class="sec-head center"><div class="eyebrow">The process</div><h2 class="sec-title">Four steps, from anywhere in the world</h2></div>
    <?= process_steps() ?>
    <?= timezone_box() ?>
  </div>
</section>

<section id="power-of-attorney">
  <div class="wrap">
    <div class="split">
      <div>
        <div class="eyebrow">Power of attorney</div>
        <h2 class="sec-title">How a power of attorney from abroad works</h2>
        <p class="sec-sub">A power of attorney (POA) lets someone you trust in Tamil Nadu sign and appear for you. We draft it for the exact task, so it gives no more power than needed.</p>
        <p class="note">General guidance only. The exact steps depend on your country and the purpose of the power of attorney; we confirm them for your case.</p>
      </div>
      <ol class="poa-steps">
        <li><b>We draft it</b><span>Specific to your task: selling a property, a court case, getting documents. You review it before signing.</span></li>
        <li><b>You sign it abroad</b><span>Before an Indian embassy or consulate officer, or before a local notary followed by an apostille, depending on your country.</span></li>
        <li><b>Courier the original to India</b><span>We tell you where to send it. Scans alone are not enough for this step.</span></li>
        <li><b>Stamping in Tamil Nadu</b><span>The power of attorney is stamped (adjudicated) within three months of arriving in India.</span></li>
        <li><b>Registration, if needed</b><span>If it will be used to sell or transfer property, it is also registered at the Sub-Registrar office.</span></li>
      </ol>
    </div>
  </div>
</section>

<section class="practice-bg">
  <div class="wrap">
    <div class="sec-head center"><div class="eyebrow">Working together from abroad</div><h2 class="sec-title">What to expect</h2></div>
    <div class="why-grid">
      <div class="why-item"><span class="ic"><?= icon('video') ?></span><h3>Video consultations</h3><p>On Zoom, Google Meet or WhatsApp video, at a time that suits your time zone.</p></div>
      <div class="why-item"><span class="ic"><?= icon('folder') ?></span><h3>Sending documents</h3><p>Scans on WhatsApp or email to start. We tell you exactly which originals are needed, if any, and how to courier them.</p></div>
      <div class="why-item"><span class="ic"><?= icon('chat') ?></span><h3>Regular updates</h3><p>A WhatsApp or email update after every step or hearing, with copies of documents and orders.</p></div>
      <div class="why-item"><span class="ic"><?= icon('register') ?></span><h3>A clear quote first</h3><p>After the consultation you receive a written quote for your matter. No work starts until you agree.</p></div>
      <div class="why-item"><span class="ic"><?= icon('court') ?></span><h3>Court appearances</h3><p>Our advocates appear at hearings for you. If your own presence is ever needed, we tell you early and ask for video conferencing where the court allows.</p></div>
      <div class="why-item"><span class="ic"><?= icon('lock') ?></span><h3>Confidentiality</h3><p>Everything you share stays confidential, in keeping with the professional duties of advocates.</p></div>
    </div>
  </div>
</section>

<section class="faq-sec">
  <div class="wrap narrow">
    <div class="sec-head center"><div class="eyebrow">FAQs</div><h2 class="sec-title">Common questions</h2></div>
    <?= faq($FAQS) ?>
  </div>
</section>

<?php page_footer(); ?>
