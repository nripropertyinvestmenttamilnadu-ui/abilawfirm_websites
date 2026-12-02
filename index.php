<?php
require __DIR__ . '/inc/head.php';

$ic = [ // practice-area icons (same drawings as before)
  'scale' => '<path d="M12 3v18M5 7h14M5 7l-3 7a4 4 0 0 0 6 0L5 7zm14 0l-3 7a4 4 0 0 0 6 0l-3-7zM8 21h8"/>',
  'home' => '<path d="M3 10l9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
  'court' => '<path d="M3 21h18M5 21V10M9 21V10M15 21V10M19 21V10M2 10l10-6 10 6z"/>',
  'shield' => '<path d="M12 2l8 4v6c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6z"/>',
  'bag' => '<path d="M6 2h12l2 6H4zM4 8v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8M9 13h6"/>',
  'card' => '<path d="M2 7h20v12H2zM16 13h.01M2 11h20"/>',
  'doc' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8zM14 2v6h6M8 13h8M8 17h5"/>',
  'users' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM23 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>',
  'pen' => '<path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/>',
];
// Practice areas: [anchor id, icon, title, text, bullets, link text, form service]
$areas = [
  ['civil', 'scale', 'Civil Litigation', 'Civil suits, injunctions, declarations and appeals before Chennai civil courts.', ['Civil case filing & defence', 'Injunction & declaration suits', 'Civil appeals'], 'Consult a Civil Lawyer', 'Civil Litigation'],
  ['property', 'home', 'Property & Land Disputes', 'Ownership, possession, partition and ancestral property cases, plus title verification.', ['Land & possession disputes', 'Ancestral property partition', 'Document verification'], 'Resolve Your Property Dispute', 'Property / Land Dispute'],
  ['high-court', 'court', 'Madras High Court', 'Writ petitions, civil revisions, appeals and quash petitions before the Madras High Court.', ['Writ petitions', 'Second & civil appeals', 'Quash petitions'], 'Talk to a High Court Advocate', 'High Court Matter'],
  ['criminal', 'shield', 'Criminal Defence & Bail', 'Regular and anticipatory bail, criminal complaints and trial defence.', ['Anticipatory bail', 'Regular bail', 'Criminal trial defence'], 'Get Urgent Bail Help', 'Criminal Case / Bail'],
  ['consumer', 'bag', 'Consumer Cases', 'Complaints against defective products, deficient services, refunds and builders.', ['Consumer complaint filing', 'Refund & service disputes', 'Builder delay cases'], 'File a Consumer Complaint', 'Consumer Complaint'],
  ['recovery', 'card', 'Money & Loan Recovery', 'Recovery of unpaid dues, hand loans, cheque bounce and debt recovery suits.', ['Legal notice for recovery', 'Recovery & summary suits', 'Cheque bounce (Sec. 138)'], 'Recover Your Money', 'Money / Loan Recovery'],
  ['contract', 'doc', 'Contract Disputes', 'Breach of contract, agreement disputes and commercial contract litigation.', ['Breach of contract', 'Agreement disputes', 'Commercial contracts'], 'Discuss Your Contract', 'Contract / Agreement Dispute'],
  ['arbitration', 'users', 'Arbitration', 'Commercial arbitration, Section 9 and Section 34 petitions, and settlement.', ['Commercial arbitration', 'Interim relief petitions', 'Award challenge & execution'], 'Speak to an Arbitration Lawyer', 'Arbitration'],
];
$faqs = [
  ['Do you handle cases in the Madras High Court?', 'Yes. Our advocates appear before the Madras High Court in writ petitions, civil and criminal revisions, appeals, bail and quash petitions.'],
  ['How do I start a property or land dispute case?', 'Share your sale deeds, patta, EC and other documents during the consultation. We verify title, advise on the right remedy (notice, suit, injunction or partition) and file the case in the appropriate court.'],
  ['Do you help with sale deeds and registration?', 'Yes. We draft sale, gift, settlement, partition and release deeds, check the title and documents before you sign, and help you through registration at the Sub-Registrar office. [CONFIRM: whether an advocate accompanies the client]'],
  ['Someone owes me money. What can I do?', 'We usually begin with a legal notice. If the dues are not paid, we file a recovery suit, summary suit or cheque bounce complaint, depending on the documents you hold.'],
  ['Can you help with urgent anticipatory bail?', 'Yes. Call us directly on ' . PHONE_SHOW . ' for urgent bail matters so we can review the FIR or complaint and act quickly.'],
  ['I live abroad. Can you handle my case?', 'Yes. We regularly assist NRI clients with property, document verification and litigation matters through power of attorney and online consultations.'],
  ['What are your consultation fees?', 'Fees depend on the nature of the case. We explain all charges clearly before taking up your matter. Call or WhatsApp us for details.'],
  ['Where is your office and when can I visit?', 'Our office is at ' . ADDRESS . ', opposite the Madras High Court. Opening hours: ' . HOURS_TEXT . '. Please call before visiting so the right advocate is available.'],
];

$clean = fn($s) => trim(preg_replace('/\s*\[CONFIRM[^\]]*\]/', '', $s));   // schema never carries placeholders
$org = ['@context' => 'https://schema.org', '@type' => 'LegalService', 'name' => 'ABI Law Firm', 'url' => SITE_URL . '/',
  'telephone' => PHONE, 'email' => EMAIL, 'image' => 'https://landing.abilawfirm.in/images/logo.avif',
  'address' => ['@type' => 'PostalAddress', 'streetAddress' => "1st Floor, Rahman Manzil, 105/51, Armenian St, Parry's Corner, George Town",
    'addressLocality' => 'Chennai', 'addressRegion' => 'Tamil Nadu', 'postalCode' => '600001', 'addressCountry' => 'IN'],
  'geo' => ['@type' => 'GeoCoordinates', 'latitude' => GEO_LAT, 'longitude' => GEO_LNG],
  'openingHours' => HOURS_SCHEMA, 'areaServed' => ['@type' => 'City', 'name' => 'Chennai'],
  'founder' => ['@type' => 'Person', 'name' => 'Abirami Radhakrishnan'], 'sameAs' => [GBP_URL]];
$faqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn($f) => [
  '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $clean($f[1])]], $faqs)];

function svg($path) { return '<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>'; }
function lead_form($id, $selected, $withPhoto) {
    global $SERVICES; ob_start(); ?>
      <div class="form-head">
        <div><h2 class="fh">Talk to a Lawyer Today</h2><p>We will get back to you.</p></div>
        <?php if ($withPhoto): ?><img src="https://landing.abilawfirm.in/images/abilawfirm.png" alt="Advocate Abirami Radhakrishnan" width="159" height="164"><?php endif; ?>
      </div>
      <form class="lead-form" novalidate>
        <input type="text" name="website" tabindex="-1" autocomplete="off" class="hp" aria-hidden="true">
        <div class="field"><input type="text" name="name" placeholder="Name" autocomplete="name" required aria-label="Name"><div class="err"></div></div>
        <div class="field"><input type="tel" name="mobile" placeholder="Phone Number" autocomplete="tel" required aria-label="Phone number"><div class="err"></div></div>
        <div class="field">
          <label class="float" for="matter-<?= $id ?>">Services</label>
          <select name="matter" id="matter-<?= $id ?>"><option value="">Select a service</option><?php foreach ($SERVICES as $s): ?><option<?= $s === $selected ? ' selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?></select>
        </div>
        <button type="submit" class="btn btn-gold">Book Consultation</button>
        <p class="fee-note"><b>Consultation fee: <?= t(CONSULT_FEE) ?></b> – full fees explained upfront before we start, no hidden charges.</p>
        <p class="form-note">Your information is kept strictly confidential. <a href="https://landing.abilawfirm.in/privacy-policy">Privacy Policy</a></p>
      </form>
    <?php return ob_get_clean();
}

page_head($PAGE['title'], $PAGE['desc'], '/', false, [$org, $faqSchema]);
?>
<body>
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="i-phone" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></symbol>
  <symbol id="i-wa" viewBox="0 0 24 24" fill="currentColor"><path d="M17.5 14.4c-.3-.1-1.8-.9-2-1-.3-.1-.5-.1-.7.1-.2.3-.8 1-.9 1.2-.2.2-.3.2-.6.1-.3-.1-1.3-.5-2.4-1.5-.9-.8-1.5-1.8-1.7-2.1-.2-.3 0-.5.1-.6l.4-.5c.2-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.5s1.1 2.9 1.2 3.1c.1.2 2.1 3.2 5.1 4.5.7.3 1.3.5 1.7.6.7.2 1.4.2 1.9.1.6-.1 1.8-.7 2-1.4.2-.7.2-1.3.2-1.4-.1-.1-.3-.2-.6-.3zM12 21.8c-1.8 0-3.5-.5-5-1.4l-.4-.2-3.7 1 1-3.6-.2-.4A9.8 9.8 0 1 1 12 21.8zm8.4-18.2A11.8 11.8 0 0 0 1.7 17.8L0 24l6.3-1.7A11.8 11.8 0 0 0 24 12c0-3.2-1.2-6.1-3.6-8.4z"/></symbol>
  <symbol id="i-pin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0zM12 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/></symbol>
  <symbol id="i-clock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></symbol>
  <symbol id="i-nav" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11l19-9-9 19-2-8z"/></symbol>
</svg>

<!-- TOP BAR -->
<div class="topbar">
  <div class="wrap">
    <div class="kw">Civil Lawyers Near Me | Civil Lawyers In Chennai | Madras High Court Advocates | Property Dispute Lawyers | Criminal &amp; Consumer Lawyers</div>
    <a href="tel:<?= PHONE ?>"><?= PHONE_SHOW ?></a>
  </div>
</div>

<!-- NAV -->
<header class="nav">
  <div class="wrap">
    <a href="#top" class="logo"><img src="https://landing.abilawfirm.in/images/logo.avif" alt="ABI LAW FIRM" width="205" height="52"></a>
    <ul id="menu">
      <li><a href="#about">About</a></li>
      <li><a href="#services">Practice Areas</a></li>
      <li><a href="#registration">Deeds</a></li>
      <li><a href="#team">Team</a></li>
      <li><a href="#faq">FAQs</a></li>
      <li><a href="#visit">Visit Us</a></li>
    </ul>
    <a href="tel:<?= PHONE ?>" class="btn btn-gold call-btn"><svg aria-hidden="true"><use href="#i-phone"/></svg>Call Now</a>
    <button class="burger" aria-label="Menu" aria-expanded="false" aria-controls="menu">
      <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
    </button>
  </div>
</header>

<?php if (!empty($PAGE['urgent'])): ?>
<a class="urgent" href="tel:<?= PHONE ?>"><svg aria-hidden="true"><use href="#i-phone"/></svg><span><b>Urgent bail help?</b> Call now <?= PHONE_SHOW ?></span></a>
<?php endif; ?>

<main id="main">
<!-- HERO (text changes with ?service=civil|property|criminal|registration|high-court, see inc/config.php) -->
<section class="hero" id="top">
  <div class="wrap">
    <div>
      <div class="eyebrow"><?= e($PAGE['eyebrow']) ?></div>
      <h1><?= e($PAGE['h1'][0]) ?><span class="gold"><?= e($PAGE['h1'][1]) ?></span><?= e($PAGE['h1'][2]) ?></h1>
      <p class="lead"><?= e($PAGE['lead']) ?></p>
      <ul class="hero-points"><?php foreach ($PAGE['points'] as $p): ?><li><?= e($p) ?></li><?php endforeach; ?></ul>
      <div class="ctas">
        <a href="#contact" class="btn btn-gold"<?= $PAGE['service'] ? ' data-service="' . e($PAGE['service']) . '"' : '' ?>><?= e($PAGE['cta']) ?></a>
        <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-wa"><svg aria-hidden="true"><use href="#i-wa"/></svg>WhatsApp Us</a>
      </div>
      <a class="sec-link" href="#<?= e($PAGE['section']) ?>"><?= e($PAGE['sectionLabel']) ?> ↓</a>
      <?= tamil(true) ?>
      <div class="hero-visit">
        <p><svg aria-hidden="true"><use href="#i-pin"/></svg><span><?= e(ADDRESS_SHORT) ?></span></p>
        <p><svg aria-hidden="true"><use href="#i-clock"/></svg><span><?= t(HOURS_TEXT) ?></span></p>
        <a href="<?= e(directions_link()) ?>" target="_blank" rel="noopener" data-directions class="btn btn-outline btn-sm"><svg aria-hidden="true"><use href="#i-nav"/></svg>Directions</a>
      </div>
      <div class="chips">
        <span>Civil Litigation</span><span>Property Disputes</span><span>Deeds &amp; Registration</span><span>Madras High Court</span><span>Bail &amp; Criminal</span><span>Consumer Court</span><span>Money Recovery</span>
      </div>
    </div>

    <div class="form-card" id="contact"><?= lead_form('hero', $PAGE['service'], true) ?></div>
  </div>
</section>

<!-- STATS -->
<div class="stats">
  <div class="wrap">
    <div><b>10+ Years</b><span>Practice in Chennai Courts</span></div>
    <div><b>500+</b><span>Cases Handled</span></div>
    <div><b>9</b><span>Practice Areas</span></div>
    <div><b>100%</b><span>Commitment to Confidentiality</span></div>
  </div>
</div>

<!-- ABOUT -->
<section class="about" id="about">
  <div class="wrap">
    <figure>
      <img src="<?= BASE ?>/assets/founder.jpg" alt="Advocate Abirami Radhakrishnan, Founder of ABI Law Firm" width="449" height="559" loading="lazy" decoding="async">
      <figcaption>Founder &amp; Lead Advocate</figcaption>
    </figure>
    <div>
      <div class="eyebrow">Who We Are</div>
      <h2 class="sec-title">ABI Law Firm – Civil &amp; Litigation Lawyers in Chennai</h2>
      <?= tamil() ?>
      <p>ABI Law Firm is led by Advocate Abirami Radhakrishnan and a team of associate advocates practising before the Madras High Court, City Civil Courts, Criminal Courts and Consumer Commissions in Chennai.</p>
      <p>Whether it is a property dispute, an unpaid loan, a breach of contract, a consumer grievance or a High Court petition, we listen to your problem, explain your legal options in plain language and handle the case from notice to final order.</p>
      <ul class="ticks">
        <li>Experienced Litigation Lawyers</li>
        <li>Madras High Court Practice</li>
        <li>Honest &amp; Practical Legal Advice</li>
        <li>Complete Legal Process Handled</li>
      </ul>
      <a href="#contact" class="btn btn-gold">Talk to Advocate Abirami</a>
    </div>
  </div>
</section>

<!-- PRACTICE AREAS (each card has its own anchor, e.g. #criminal) -->
<section class="practice" id="services">
  <div class="wrap">
    <div class="eyebrow">Practice Areas</div>
    <h2 class="sec-title">Civil, Property &amp; Litigation Services in Chennai</h2>
    <?= tamil() ?>
    <p class="sec-sub">End-to-end legal support, from legal notice and documentation to court representation and execution of orders.</p>
    <div class="grid-4">
      <?php foreach ($areas as [$id, $icon, $title, $text, $bullets, $link, $svc]): ?>
      <div class="pa" id="<?= $id ?>">
        <div class="ic"><?= svg($ic[$icon]) ?></div>
        <h3><?= e($title) ?></h3>
        <p><?= e($text) ?></p>
        <ul><?php foreach ($bullets as $b): ?><li><?= e($b) ?></li><?php endforeach; ?></ul>
        <a href="#contact" class="more" data-service="<?= e($svc) ?>"><?= e($link) ?> →</a>
      </div>
      <?php endforeach; ?>
      <div class="pa pa-reg">
        <div class="ic"><?= svg($ic['pen']) ?></div>
        <h3>Deeds &amp; Registration</h3>
        <p>Sale, gift, settlement, partition and release deeds, drafted and registered correctly.</p>
        <ul><li>Deed drafting</li><li>Title check before signing</li><li>Registration support</li></ul>
        <a href="#registration" class="more">See Deeds &amp; Registration →</a>
      </div>
    </div>
  </div>
</section>

<!-- DEEDS & REGISTRATION -->
<section class="reg" id="registration">
  <div class="wrap">
    <div class="eyebrow">Deeds &amp; Registration</div>
    <h2 class="sec-title">Deeds Drafted and Registered Correctly</h2>
    <?= tamil() ?>
    <p class="sec-sub">A mistake in a deed can cause problems for years. We draft your deed, check the title and documents before you sign, and help you through registration.</p>
    <div class="reg-grid">
      <div class="reg-box">
        <h3>Deeds We Draft and Register</h3>
        <ul class="ticks">
          <li>Sale deed</li><li>Gift deed</li><li>Settlement deed</li><li>Partition deed</li>
          <li>Release deed</li><li>Power of attorney</li><li>Will registration</li><li>Document &amp; title check before signing</li>
        </ul>
        <p class="reg-note"><?= t('We accompany you at the Sub-Registrar office. [CONFIRM: accompany at the Sub-Registrar office]') ?></p>
      </div>
      <div class="reg-box">
        <h3>How It Works</h3>
        <ol class="steps">
          <li><b>Share your documents</b><span>Parent documents, patta, EC and the details of the deal or family arrangement.</span></li>
          <li><b>Title check and drafting</b><span>We check the title and documents, then draft the deed and explain each clause to you.</span></li>
          <li><b>Registration</b><span>We prepare everything for registration at the Sub-Registrar office and guide you through the day.</span></li>
        </ol>
        <div class="reg-cta">
          <a href="#contact" class="btn btn-gold" data-service="Deed / Registration">Get Your Deed Drafted</a>
          <a href="<?= e(wa_link('Hello Abi Law Firm, I need help with a deed / registration.')) ?>" target="_blank" rel="noopener" class="btn btn-wa"><svg aria-hidden="true"><use href="#i-wa"/></svg>WhatsApp</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TEAM -->
<section id="team">
  <div class="wrap">
    <div class="eyebrow">Our Team</div>
    <h2 class="sec-title">Meet Our Lawyers</h2>
    <?= tamil() ?>
    <p class="sec-sub">A team of advocates and staff handling civil, property, criminal and High Court matters across Chennai.</p>
    <div class="team-grid">
      <?php foreach ([['team-img1.avif', 'Abirami Radhakrishnan', 'Founder &amp; Principal Advocate'], ['team-img2.avif', 'Harini', 'Associate Advocate'],
        ['team-img3.avif', 'Yuvaraj', 'Associate Advocate'], ['team-img4.avif', 'Gayathri Srinivasan', 'Associate Advocate'],
        ['team-img5.avif', 'Pritha Lakshmi', 'Associate Advocate'], ['team-img7.jpg', 'Rajesh', 'Associate Advocate'],
        ['team-img6.avif', 'Sivasakthi Paramasivam', 'Firm Administrator']] as [$img, $name, $role]): ?>
      <div class="tm"><img src="https://landing.abilawfirm.in/images/<?= $img ?>" alt="<?= e($name) ?>" width="205" height="205" loading="lazy" decoding="async"><div><h3><?= e($name) ?></h3><span><?= $role ?></span></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- WHY US -->
<section class="why" id="why">
  <div class="wrap">
    <div class="eyebrow">Why Us</div>
    <h2 class="sec-title">Why Clients Trust ABI Law Firm</h2>
    <?= tamil() ?>
    <p class="sec-sub">Legal disputes cost time, money and peace of mind. We focus on clear advice and steady progress on your case.</p>
    <div class="why-list">
      <div class="why-item"><b>01</b><h3>10+ Years of Litigation</h3><p>A decade of practice before Chennai civil, criminal and consumer courts.</p></div>
      <div class="why-item"><b>02</b><h3>Madras High Court Practice</h3><p>Writs, appeals, revisions and quash petitions handled by our own advocates.</p></div>
      <div class="why-item"><b>03</b><h3>500+ Cases Handled</h3><p>Experience across property, recovery, contract and consumer disputes.</p></div>
      <div class="why-item"><b>04</b><h3>Transparent Fees</h3><p>Fees explained upfront before we begin, with no hidden charges.</p></div>
      <div class="why-item"><b>05</b><h3>NRI Clients Supported</h3><p>Property and document matters handled remotely for clients abroad.</p></div>
      <div class="why-item"><b>06</b><h3>Personal Attention</h3><p>You speak to the advocate handling your case and get regular updates.</p></div>
    </div>
  </div>
</section>

<!-- REVIEWS -->
<section class="reviews">
  <div class="wrap">
    <div>
      <h2 class="eyebrow">Client Reviews</h2>
      <div style="display:flex;align-items:center;gap:16px"><span class="rating">4.5</span><div><div class="stars" aria-hidden="true">★★★★★</div><span style="color:var(--muted)">Based on Google reviews</span></div></div>
    </div>
    <a class="btn btn-outline" target="_blank" rel="noopener" href="<?= e(REVIEWS_URL) ?>">View All Google Reviews</a>
  </div>
</section>

<!-- FAQ -->
<section id="faq">
  <div class="wrap">
    <div class="eyebrow">FAQs</div>
    <h2 class="sec-title">Frequently Asked Questions</h2>
    <?= tamil() ?>
    <div class="faq-list">
      <?php foreach ($faqs as [$q, $a]): ?><details><summary><?= e($q) ?></summary><p><?= t($a) ?></p></details><?php endforeach; ?>
    </div>
  </div>
</section>

<!-- VISIT US -->
<section class="visit" id="visit">
  <div class="wrap">
    <div>
      <div class="eyebrow">Visit Us</div>
      <h2 class="sec-title">Our Office Opposite the Madras High Court</h2>
      <?= tamil() ?>
      <ul class="visit-list">
        <li><svg aria-hidden="true"><use href="#i-pin"/></svg><span><b>Address</b><?= e(ADDRESS) ?></span></li>
        <li><svg aria-hidden="true"><use href="#i-clock"/></svg><span><b>Opening hours</b><?= t(HOURS_TEXT) ?></span></li>
        <li><svg aria-hidden="true"><use href="#i-phone"/></svg><span><b>Phone</b><a href="tel:<?= PHONE ?>"><?= PHONE_SHOW ?></a></span></li>
      </ul>
      <div class="visit-cta">
        <a href="<?= e(directions_link()) ?>" target="_blank" rel="noopener" data-directions class="btn btn-gold"><svg aria-hidden="true"><use href="#i-nav"/></svg>Get Directions</a>
        <a href="tel:<?= PHONE ?>" class="btn btn-outline"><svg aria-hidden="true"><use href="#i-phone"/></svg>Call <?= PHONE_SHOW ?></a>
      </div>
    </div>
    <iframe class="map" title="Map: ABI Law Firm, George Town, Chennai" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
      src="https://maps.google.com/maps?q=<?= GEO_LAT ?>,<?= GEO_LNG ?>&amp;z=17&amp;output=embed"></iframe>
  </div>
</section>

<!-- CTA -->
<section class="cta">
  <div class="wrap">
    <h2>Let Us Help You Resolve Your Legal Dispute</h2>
    <p>Schedule a confidential consultation with our lawyers today.</p>
    <div class="btns">
      <a href="tel:<?= PHONE ?>" class="btn btn-dark"><svg aria-hidden="true"><use href="#i-phone"/></svg>Call <?= PHONE_SHOW ?></a>
      <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-wa"><svg aria-hidden="true"><use href="#i-wa"/></svg>WhatsApp</a>
    </div>
  </div>
</section>
</main>

<!-- FOOTER -->
<footer id="footer">
  <div class="wrap">
    <div class="foot">
      <div>
        <img src="https://landing.abilawfirm.in/images/logo.avif" alt="ABI LAW FIRM" width="197" height="50" loading="lazy" style="margin-bottom:18px">
        <p>Civil, property, deeds &amp; registration, High Court, criminal, consumer, recovery, contract and arbitration lawyers in Chennai.</p>
      </div>
      <div>
        <h3>Contact</h3>
        <p><a href="tel:<?= PHONE ?>"><?= PHONE_SHOW ?></a></p>
        <p><a href="https://api.whatsapp.com/send?phone=<?= WA_NUMBER ?>" target="_blank" rel="noopener">WhatsApp Us</a></p>
        <p><a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a></p>
      </div>
      <div>
        <h3>Office</h3>
        <p><?= e(ADDRESS) ?></p>
        <p><a href="<?= e(directions_link()) ?>" target="_blank" rel="noopener" data-directions>Get directions →</a></p>
      </div>
    </div>
    <p class="disclaimer">Disclaimer: As per the rules of the Bar Council of India, advocates are not permitted to solicit work or advertise. This website is for general information only and does not constitute legal advice or create an advocate–client relationship.</p>
    <div class="foot-bottom">
      <span>© <?= date('Y') ?> ABI LAW FIRM. All rights reserved.</span>
      <nav aria-label="Legal">
        <a href="https://landing.abilawfirm.in/privacy-policy">Privacy Policy</a>
        <a href="https://landing.abilawfirm.in/terms-and-conditions">Terms &amp; Conditions</a>
        <a href="https://landing.abilawfirm.in/disclaimer">Disclaimer</a>
      </nav>
    </div>
  </div>
</footer>

<!-- MOBILE STICKY BAR -->
<div class="mbar">
  <a href="tel:<?= PHONE ?>"><svg aria-hidden="true"><use href="#i-phone"/></svg>Call Now</a>
  <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener"><svg aria-hidden="true"><use href="#i-wa"/></svg>WhatsApp</a>
</div>

<!-- POPUP FORM -->
<div class="modal" id="popup" role="dialog" aria-modal="true" aria-label="Book a consultation">
  <div class="form-card">
    <button class="x" aria-label="Close">×</button>
    <?= lead_form('popup', $PAGE['service'], false) ?>
  </div>
</div>

<?php site_script(); ?>
</body>
</html>
