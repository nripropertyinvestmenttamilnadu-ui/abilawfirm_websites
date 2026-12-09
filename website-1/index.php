<?php
require __DIR__ . '/inc/bootstrap.php';
$page = [
  'title' => 'ABI LAW FIRM | Advocates in Chennai for Property, Family, Civil & NRI Matters',
  'desc'  => 'High Court advocates opposite the Madras High Court, George Town, Chennai. Property, divorce and family, wills and succession, civil and criminal cases, business and NRI matters. Video consultation ₹2,000.',
  'path'  => '/',
  'nav'   => 'home',
];
include __DIR__ . '/inc/header.php';

// Practice-area groups shown on the home page (services from the old abilawfirm.in)
$HOME_GROUPS = [
  ['Property &amp; real estate', 'Document and title verification · Purchase and sale · Patta, EC and other documents · Property disputes · Landlord–tenant disputes', 'property-disputes'],
  ['Divorce &amp; family', 'Mutual and contested divorce · Child custody · Maintenance · NRI marriage registration · Adoption', 'divorce-family-law'],
  ['Wills, succession &amp; partition', 'Will drafting and execution · Legal heir and succession certificates · Partition and family settlement · Estate planning · Trusts', 'succession-partition'],
  ['Civil, criminal &amp; High Court cases', 'Civil suits and appeals · Criminal cases and bail · Writ petitions in the Madras High Court · Consumer complaints · Arbitration and mediation', 'civil-litigation'],
  ['Business &amp; corporate', 'Company formation and registration · Contracts and agreements · Corporate compliance · Intellectual property · Commercial disputes and recovery', 'corporate-commercial'],
  ['Banking, tax &amp; compliance', 'Disputes with banks and financial institutions · Loan documentation and recovery · GST and tax compliance · Tax disputes', 'money-recovery-banking'],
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
        <a href="#contact" class="btn btn-outline">Book video consultation · ₹2,000</a>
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
      <?php foreach ($HOME_GROUPS as [$gTitle, $gItems, $gSlug]): ?>
      <a class="grp" href="/practice-areas/<?= $gSlug ?>"><h3><?= $gTitle ?></h3><p><?= $gItems ?></p><span class="more">See details →</span></a>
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
        <div class="facts">
          <div><span>Practice</span><b>10+ years</b></div>
          <div><span>Courts</span><b>Madras High Court, Chennai courts</b></div>
          <div><span>Languages</span><b>Tamil, English</b></div>
          <div><span>Office</span><b>Opposite Madras High Court</b></div>
        </div>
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

<!-- FAQ -->
<section class="practice" id="faq">
  <div class="wrap">
    <h2 class="sec-title">Common questions</h2>
    <?= faq([
      ['How much is a consultation?', 'A detailed consultation by video call is ₹2,000. After it, you get a quote for your matter before any work starts.'],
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
