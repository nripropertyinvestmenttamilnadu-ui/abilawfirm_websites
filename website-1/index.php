<?php
require __DIR__ . '/inc/bootstrap.php';
$page = [
  'title' => 'ABI LAW FIRM | Advocates in Chennai for Property, Family, Civil & NRI Matters',
  'desc'  => 'High Court advocates opposite the Madras High Court, George Town, Chennai. Property, divorce and family, wills and succession, civil and criminal cases, business and NRI matters. Consultations in person or by video.',
  'path'  => '/',
  'nav'   => 'home',
];
include __DIR__ . '/inc/header.php';

// Practice-area groups shown on the home page (services from the old abilawfirm.in).
// [title, icon, intro, [service label => practice-area page slug], main page slug]
$HOME_GROUPS = [
  ['Property &amp; real estate', 'home', 'Buying, selling, checking or defending property in Chennai and across Tamil Nadu.', [
      'Title verification &amp; legal opinion' => 'title-verification',
      'Patta, EC &amp; property documents' => 'title-verification',
      'Sale, gift &amp; settlement deeds, registration' => 'property-registration',
      'Property &amp; land disputes, encroachment' => 'property-disputes',
      'Landlord &amp; tenant disputes' => 'landlord-tenant',
    ], 'property-disputes'],
  ['Divorce &amp; family', 'family', 'Sensitive family matters handled with discretion, by settlement or in court.', [
      'Mutual &amp; contested divorce' => 'divorce-family-law',
      'Child custody &amp; maintenance' => 'divorce-family-law',
      'Domestic violence protection' => 'divorce-family-law',
      'NRI marriage registration' => 'divorce-family-law',
      'Adoption' => 'divorce-family-law',
    ], 'divorce-family-law'],
  ['Wills, succession &amp; partition', 'will', 'Protect your family&#39;s property today and settle inheritance without long disputes.', [
      'Will drafting &amp; registration' => 'wills-estate-planning',
      'Legal heir &amp; succession certificates' => 'succession-partition',
      'Partition &amp; family settlement' => 'succession-partition',
      'Probate &amp; estate planning' => 'wills-estate-planning',
      'Private &amp; charitable trusts' => 'wills-estate-planning',
    ], 'succession-partition'],
  ['Civil, criminal &amp; High Court cases', 'court', 'Representation from the trial court to the Madras High Court, opposite our office.', [
      'Civil suits, injunctions &amp; appeals' => 'civil-litigation',
      'Criminal defence &amp; bail' => 'criminal-defence-bail',
      'Writ petitions in the Madras High Court' => 'high-court',
      'Consumer complaints' => 'consumer-cases',
      'Arbitration &amp; mediation' => 'arbitration-mediation',
    ], 'civil-litigation'],
  ['Business &amp; corporate', 'briefcase', 'Legal support for companies, startups, traders and developers.', [
      'Company &amp; LLP formation' => 'corporate-commercial',
      'Contracts &amp; agreements' => 'corporate-commercial',
      'Corporate compliance' => 'corporate-commercial',
      'Trademarks &amp; intellectual property' => 'corporate-commercial',
      'Commercial disputes' => 'arbitration-mediation',
    ], 'corporate-commercial'],
  ['Banking, tax &amp; compliance', 'percent', 'Recovering money, dealing with banks and answering tax authorities.', [
      'Money recovery &amp; cheque bounce' => 'money-recovery-banking',
      'Disputes with banks &amp; NBFCs' => 'money-recovery-banking',
      'Loan documentation &amp; recovery' => 'money-recovery-banking',
      'GST &amp; income tax notices' => 'tax-gst',
      'Tax appeals' => 'tax-gst',
    ], 'money-recovery-banking'],
];
?>

<!-- HERO -->
<section class="hero home-hero" id="top">
  <div class="wrap">
    <div>
      <div class="eyebrow">High Court Advocates · George Town, Chennai</div>
      <h1>Clear legal help for families, property owners and businesses in Chennai</h1>
      <p class="lead">Property, divorce and family, wills and succession, civil and criminal cases, and business matters. Explained in plain Tamil or English, with a clear next step from the first call.</p>
      <div class="ctas">
        <a href="tel:<?= PHONE ?>" class="btn btn-gold"><?= icon('phone') ?>Call now</a>
        <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-wa"><?= icon('wa') ?>WhatsApp us</a>
        <a href="#contact" class="btn btn-outline">Book a consultation</a>
      </div>
      <div class="chips">
        <span>10+ years in Chennai courts</span>
        <span>Opposite Madras High Court</span>
        <span>Tamil &amp; English</span>
        <span>Video consultations for NRIs</span>
      </div>
    </div>
    <img class="hero-photo" src="/assets/img/founder.jpg" alt="Advocate Abirami Radhakrishnan, Founder of ABI Law Firm" width="449" height="559">
  </div>
</section>

<!-- PRACTICE AREAS -->
<section id="services">
  <div class="wrap">
    <div class="eyebrow">Practice Areas</div>
    <h2 class="sec-title">What do you need help with?</h2>
    <p class="sec-sub">Pick your matter. Each page explains the process, the documents you need and what to expect.</p>
    <div class="groups">
      <?php foreach ($HOME_GROUPS as [$gTitle, $gIcon, $gIntro, $gItems, $gSlug]): ?>
      <div class="grp">
        <div class="grp-head"><span class="ic"><?= icon($gIcon) ?></span><h3><a href="/practice-areas/<?= $gSlug ?>"><?= $gTitle ?></a></h3></div>
        <p><?= $gIntro ?></p>
        <ul>
          <?php foreach ($gItems as $iLabel => $iSlug): ?><li><a href="/practice-areas/<?= $iSlug ?>"><?= $iLabel ?></a></li><?php endforeach; ?>
        </ul>
        <a class="more" href="/practice-areas/<?= $gSlug ?>">See details →</a>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="svc-cta"><a href="/practice-areas/" class="btn btn-outline">View all <?= count($SERVICES) ?> practice areas</a></div>
  </div>
</section>

<!-- NRI -->
<section class="nri-home practice" id="nri">
  <div class="wrap">
    <div>
      <div class="eyebrow">NRI Legal Services</div>
      <h2 class="sec-title">Living abroad? We handle your Tamil Nadu matter without you travelling.</h2>
      <p>Consult by video, share documents on email or WhatsApp, and get regular updates on your case from wherever you live.</p>
      <div class="ctas" style="display:flex;flex-wrap:wrap;gap:12px">
        <a href="<?= e(wa_link('Hello Abi Law Firm, I am an NRI and need help with a legal matter in Tamil Nadu.')) ?>" target="_blank" rel="noopener" class="btn btn-wa"><?= icon('wa') ?>Talk to us on WhatsApp</a>
        <a href="/practice-areas/nri-legal-services" class="btn btn-outline">NRI legal services</a>
      </div>
    </div>
    <div class="nri-tiles">
      <div><b>Property checks &amp; purchase</b><span>Title and document verification before you buy or sell.</span></div>
      <div><b>Family property &amp; partition</b><span>Your share in inherited property, settled or in court.</span></div>
      <div><b>Marriage &amp; divorce</b><span>NRI marriage registration, divorce and custody.</span></div>
      <div><b>Documents &amp; disputes</b><span>Getting property documents, tenant and boundary disputes.</span></div>
    </div>
  </div>
</section>

<?= how_we_work() ?>

<!-- ABOUT + TEAM -->
<section class="about-home" id="about">
  <div class="wrap">
    <div class="about-row">
      <img src="/assets/img/team-img1.avif" alt="Advocate Abirami Radhakrishnan" width="449" height="559" loading="lazy">
      <div>
        <div class="eyebrow">About the Firm</div>
        <h2 class="sec-title">Abirami Radhakrishnan, Founder &amp; Principal Advocate</h2>
        <p>Advocate Abirami Radhakrishnan leads ABI Law Firm from George Town, opposite the Madras High Court. For more than 10 years she has represented clients in the Madras High Court and Chennai courts in property, family, civil and commercial matters, including many NRI clients who run their cases from abroad.</p>
      </div>
    </div>
    <h3 class="team-title" id="team">Our team</h3>
    <div class="team-grid">
      <?php foreach (array_slice($TEAM, 1) as [$tName, $tRole, $tImg]): ?>
      <div class="tm"><img src="/assets/img/<?= e($tImg) ?>" alt="<?= e($tName) ?>" loading="lazy" width="300" height="375"><div><h4><?= e($tName) ?></h4><span><?= e($tRole) ?></span></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?= testimonials(6, 'What our clients say') ?>

<!-- FAQ -->
<section class="practice" id="faq">
  <div class="wrap">
    <h2 class="sec-title">Common questions</h2>
    <?= faq([
      ['What happens in the first consultation?', 'The advocate reviews your documents, explains your legal position and options in plain language, and tells you the next steps. You then get a quote for your matter before any work starts.'],
      ['Can I consult from abroad?', 'Yes. Many of our clients are NRIs. Consultations are by video, documents can be shared by email or WhatsApp, and you get regular updates on your case.'],
      ['What documents should I bring?', 'Your ID proof and every paper related to the matter: notices, deeds, agreements or court papers. If you are unsure, send them on WhatsApp first and we will tell you what is needed.'],
      ['Which courts do you appear in?', 'The Madras High Court and the courts in Chennai.'],
      ['How long does a mutual consent divorce take?', 'Usually at least six months after the first joint petition, because the law sets a waiting period, which the court can waive in some cases. We explain the timeline for your situation at the consultation.'],
      ['Is what I share kept confidential?', 'Yes. Everything you share with the advocate is confidential.'],
    ]) ?>
  </div>
</section>

<!-- CONTACT -->
<section class="contact-home" id="contact">
  <div class="wrap">
    <div class="contact-grid">
      <div>
        <h2 class="sec-title">Visit or message us</h2>
        <div class="addr">
          <b><?= SITE_NAME ?></b>
          <span><?= e(ADDRESS) ?><br>(<?= ADDRESS_NOTE ?>)</span>
          <a href="tel:<?= PHONE ?>"><?= PHONE_SHOW ?></a>
          <a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a>
          <span><?= HOURS ?></span>
        </div>
        <iframe class="map" title="ABI Law Firm on Google Maps" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
          src="https://www.google.com/maps?q=13.0900751,80.2881926&z=17&output=embed"></iframe>
      </div>
      <?= lead_form('', 'Request a call back', false, true) ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
