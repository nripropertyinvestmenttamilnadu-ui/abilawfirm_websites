<?php
require __DIR__ . '/inc/layout.php';

// Text helper: escapes, and highlights any "[CONFIRM: ...]" note so it is easy to spot.
// Never deploy a page that still contains [CONFIRM] (check: grep -rn CONFIRM).
function t($s) { return preg_replace('/\[CONFIRM[^\]]*\]/', '<mark class="confirm">$0</mark>', e($s)); }

// FAQs grouped by service: [question, answer]. Answers are plain text.
$faqGroups = [
  'Divorce & Family' => [
    ['Can I get a divorce in Tamil Nadu while living abroad?', 'In many cases, yes. We file and conduct the case through a power of attorney, and you join the hearings that need you either in person or by video conferencing where the court permits.'],
    ['How long does a mutual consent divorce take?', 'It depends on the court and the facts of the case. The law provides a waiting period of six months after the first motion, which the court can waive in suitable cases. We give you an estimate for your case after the consultation.'],
    ['My spouse has filed a case against me in Tamil Nadu. What should I do?', 'Do not ignore the notice or summons. Send us the papers on WhatsApp. We review them, tell you the next hearing date and what needs to be filed, and can appear for you.'],
    ['Can you help with child custody when one parent lives abroad?', 'Yes. We handle custody and visitation petitions in Tamil Nadu family courts, including where the parents live in different countries. The court decides based on the welfare of the child.'],
  ],
  'Property' => [
    ['The property documents are in Tamil. Will I understand the report?', 'Yes. We provide English translations of the key property documents and explain the findings to you on a call.'],
    ['Will the report include photographs of the property?', 'Yes. Our local team visits the property, checks who is occupying it and includes photographs in the report.'],
    ['Can you verify ancestral, agricultural or commercial property?', 'Yes. We verify all types of property: ancestral, agricultural, residential and commercial.'],
    ['Can NRIs buy agricultural land in India?', 'No. NRIs can buy residential and commercial property, but not agricultural land, plantation property or farmhouses. NRIs can, however, inherit agricultural land.'],
  ],
  'Power of Attorney' => [
    ['How do I give a power of attorney from abroad?', 'You sign the POA before the Indian Embassy or Consulate, or before a notary with an apostille, depending on your country. Once it reaches India it is stamped and, where needed, registered. We guide you through each step and draft the POA for you.'],
    ['I gave a power of attorney to a relative and suspect misuse. Can you check quietly?', 'Yes. Our property verification reviews the full ownership record, including mutation and transaction entries, without contacting the POA holder. If an unauthorised transfer is found, we advise you on cancelling the POA and challenging the transaction.'],
    ['Can I cancel a power of attorney I gave earlier?', 'Yes. A POA can generally be revoked by a cancellation deed and notice to the holder. We also check whether anything was already done under it.'],
    ['Does the POA have to be stamped or registered in Tamil Nadu?', 'A POA signed abroad has to be adjudicated (stamp duty paid) after it reaches India, within a time limit, and some POAs, such as those relating to property, also need registration. We handle both for you.'],
  ],
  'Legal Heir & Succession' => [
    ['What is the difference between a legal heir certificate and a succession certificate?', 'A legal heir certificate identifies the heirs of the person who has died and is used for things like patta transfer, pension and service benefits. A succession certificate is issued by a civil court and is usually needed to claim bank deposits, shares and other debts and securities.'],
    ['Can I apply for a legal heir certificate while living abroad?', 'Yes. Through a power of attorney, a family member in India or our team can apply on your behalf.'],
    ['Is probate needed for a will in Tamil Nadu?', 'It depends on the will and where the property is. We advise you after reading the will.'],
    ['How is family property divided if one heir lives abroad?', 'If all the heirs agree, by a registered partition deed, which an NRI heir can sign through a power of attorney. If they do not agree, a partition suit can be filed in the civil court.'],
  ],
  'Fees, Travel & Time Zones' => [
    ['Do I need to travel to India for my property or legal matter?', 'In most cases, no. With a properly executed power of attorney we can obtain documents, verify property, register deeds and conduct court cases on your behalf. Consultations happen on video call.'],
    ['How much does a consultation cost?', 'A detailed consultation on video call costs ' . CONSULT_FEE . '. We review your documents and give you our legal opinion, followed by a clear quote for the work, with no hidden charges.'],
    ['Can we talk at a time that suits my time zone?', 'Yes. Consultations are on video call at a time that works for you, whether you are in the Gulf, Europe, North America or Asia-Pacific.'],
    ['Do you handle matters outside Tamil Nadu?', 'No. We handle Tamil Nadu matters only: cases in Tamil Nadu courts, and property and records located in Tamil Nadu.'],
  ],
];
$allFaqs = array_merge(...array_values($faqGroups));
$faqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn($f) => [
  '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $allFaqs)];
$org = ['@context' => 'https://schema.org', '@type' => 'LegalService', 'name' => BRAND, 'url' => SITE_URL . '/',
  'telephone' => PHONE, 'email' => EMAIL, 'image' => SITE_URL . '/assets/img/founder.jpg',
  'address' => ['@type' => 'PostalAddress', 'streetAddress' => '105/51 Rahman Manzil, 1st Floor, Armenian Street, George Town',
    'addressLocality' => 'Chennai', 'addressRegion' => 'Tamil Nadu', 'postalCode' => '600001', 'addressCountry' => 'IN'],
  'founder' => ['@type' => 'Person', 'name' => 'Abirami Radhakrishnan'],
  'areaServed' => ['@type' => 'State', 'name' => 'Tamil Nadu']];

// One full section per service. Each "cta" service must match an option in $SERVICES (inc/config.php).
$sections = [
  ['id' => 'divorce', 'icon' => 'family', 'eyebrow' => 'NRI Divorce & Family',
   'title' => 'Divorce and Family Cases in Tamil Nadu, While You Live Abroad',
   'intro' => 'Family cases are hard enough without flying back for every hearing. We represent NRIs in Tamil Nadu family courts and keep you updated at each stage, in your time zone.',
   'items' => [
     ['Mutual consent divorce', 'joint petition, settlement terms and the court process'],
     ['Contested divorce', 'filing a case, or defending one filed against you in Tamil Nadu'],
     ['Maintenance and alimony', 'claims and replies'],
     ['Child custody and visitation', 'including parents living in different countries'],
     ['NRI marriage issues', 'disputes that arise after one spouse has moved abroad'],
   ],
   'steps' => [
     ['Video consultation', 'We understand your situation and explain the right route: mutual consent or contested.'],
     ['Power of attorney and filing', 'You sign a POA where you live. We draft and file the petition in the right family court in Tamil Nadu.'],
     ['Hearings handled for you', 'We appear for you. Where your presence is needed, we tell you in advance and use video conferencing where the court permits.'],
   ],
   'docs' => 'Documents usually needed: marriage certificate (or proof of marriage), passport and visa copies, address proof, children\'s birth certificates if any, and any notice or court papers you have received.',
   'cta' => ['Discuss your divorce case', 'Divorce / Family']],

  ['id' => 'property', 'icon' => 'home', 'eyebrow' => 'NRI Property',
   'title' => 'Your Property in Tamil Nadu, Checked and Protected',
   'intro' => 'Whether it\'s ancestral land, a flat you bought years ago or property you plan to buy, we tell you in plain English who owns it, who occupies it and whether anything is wrong, and act if it is.',
   'items' => [
     ['Property verification', 'ownership history, encumbrance check, site visit, photos and English translations'],
     ['Property documents', 'certified sale deeds, EC, patta and chitta, FMB sketch and tax receipts'],
     ['Disputes and encroachment', 'illegal possession, boundary disputes and cancellation of fraudulent deeds'],
     ['Tenants', 'rental agreements, unpaid rent and tenants who won\'t vacate'],
     ['Sale and purchase', 'title checks, agreements and registration through POA, with FEMA-compliant payments'],
   ],
   'steps' => [
     ['Send what you have', 'Address, survey number and any old documents, on WhatsApp or email.'],
     ['We check records and visit', 'Certified copies, encumbrance check, and a site visit with photos.'],
     ['Report and action', 'We explain the findings on a call. If there is a problem, we act through your POA.'],
   ],
   'cta' => ['Verify my property', 'Property Verification']],

  ['id' => 'poa', 'icon' => 'key', 'eyebrow' => 'Power of Attorney',
   'title' => 'Power of Attorney, Done Right From the Start',
   'intro' => 'A power of attorney lets a trusted person, or our team, act for you in Tamil Nadu. A badly drafted or wrongly attested POA can be rejected when it is used, or misused. We make sure it works for its purpose.',
   'items' => [
     ['Drafting', 'general or specific POAs for sale, purchase, registration, court cases and other work'],
     ['Attestation abroad', 'at the Indian Embassy or Consulate, or before a notary with an apostille, depending on your country'],
     ['Adjudication and registration in Tamil Nadu', 'stamp duty and, where needed, registration after the POA arrives'],
     ['Revoking a POA', 'cancellation deed and notice to the holder'],
     ['Misused POA', 'checking the records quietly and challenging unauthorised sales'],
   ],
   'steps' => [
     ['Tell us the purpose', 'We draft the POA for exactly what needs to be done and send it to you.'],
     ['Sign where you live', 'We guide you through the embassy, consulate or notary and apostille, and you courier the original.'],
     ['We complete it in Tamil Nadu', 'Adjudication, registration where needed, and then we use it for your work.'],
   ],
   'cta' => ['Get help with a POA', 'Power of Attorney']],

  ['id' => 'documents', 'icon' => 'doc', 'eyebrow' => 'Deeds & Registration',
   'title' => 'Sale, Gift and Settlement Deeds, and Registration in Tamil Nadu',
   'intro' => 'Selling, buying or transferring property in Tamil Nadu while you live abroad? We draft the deed, check the documents and coordinate the registration at the Sub-Registrar office with your POA holder or family.',
   'items' => [
     ['Sale deed', 'for selling or buying property in Tamil Nadu'],
     ['Gift and settlement deeds', 'transferring property to family members'],
     ['Release and partition deeds', 'settling shares in family property'],
     ['Power of attorney', 'drafted for the exact transaction, so it is accepted at registration'],
     ['Title and document check', 'before you sign, so there are no surprises'],
     ['Registration support', 'stamp duty, guideline value and coordination with the Sub-Registrar office'],
   ],
   'steps' => [
     ['Tell us the transaction', 'Share the property details and what you want to do. We tell you the documents and the route.'],
     ['We draft and check', 'We prepare the deed and the POA, and check the title and records.'],
     ['Registration', 'We coordinate registration in Tamil Nadu and send you the registered documents.'],
   ],
   'cta' => ['Get help with a deed', 'Deed / Registration']],

  ['id' => 'heir', 'icon' => 'tree', 'eyebrow' => 'Legal Heir & Succession',
   'title' => 'Legal Heir Certificate, Succession and Family Property',
   'intro' => 'After the loss of a family member, property and bank assets in Tamil Nadu cannot be transferred until the right certificates are in place. We handle the process for the family, including members who live abroad.',
   'items' => [
     ['Legal heir certificate', 'application and follow-up'],
     ['Succession certificate', 'from the civil court, for bank deposits, shares and other securities'],
     ['Probate of a will', 'where required'],
     ['Patta transfer', 'updating revenue records into the heirs\' names'],
     ['Partition of family property', 'by registered partition deed, or through a partition suit'],
   ],
   'steps' => [
     ['Share the family details', 'Death certificate, family tree and property details.'],
     ['We prepare and file', 'Applications, affidavits and petitions, coordinating with family in India and abroad.'],
     ['Certificates and transfer', 'We follow up until the certificates are issued and records are in the heirs\' names.'],
   ],
   'cta' => ['Discuss your inheritance', 'Legal Heir / Succession']],

  ['id' => 'wills-tax', 'icon' => 'receipt', 'eyebrow' => 'Wills & Tax', 'short' => true,
   'title' => 'Wills for Indian Assets, and Tax on Property Sales',
   'intro' => 'Plan ahead for your property in India and stay compliant when you sell.',
   'items' => [
     ['Wills', 'for your assets in India, drafted clearly so they are easy to carry out'],
     ['DTAA', 'guidance on Indian income so you are not taxed twice'],
     ['TDS on property sale', 'by NRIs, including lower-deduction certificates'],
     ['Repatriation', 'of sale proceeds abroad within RBI limits'],
   ],
   'steps' => [
     ['Consultation', 'We understand your assets and what you want to achieve.'],
     ['Draft and plan', 'We draft the will or set out the tax and repatriation steps.'],
     ['Complete', 'Signing, registration where needed, and filings in India.'],
   ],
   'cta' => ['Ask about wills or tax', 'Will / Estate']],
];

page_header($PAGE['title'], $PAGE['desc'], '/', false, [$org, $faqSchema]);
?>

<!-- HERO (text changes with ?service=divorce|property|poa|heir|general, see inc/config.php) -->
<section class="hero hero-home" id="top">
  <div class="wrap">
    <div>
      <div class="hero-tags"><span class="tn-badge"><?= icon('pin') ?>Tamil Nadu cases only</span><span class="eyebrow"><?= e($PAGE['eyebrow']) ?></span></div>
      <h1><?= e($PAGE['h1']) ?> <span class="gold"><?= e($PAGE['h1gold']) ?></span></h1>
      <p class="lead"><?= e($PAGE['lead']) ?></p>
      <div class="kpis">
        <?php if ($svcKey === 'documents'): ?><div><b>From Abroad</b><span>we guide you step by step</span></div><?php else: ?><div><b>No Travel</b><span>we act for you via POA</span></div><?php endif; ?>
        <div><b>10+ Years</b><span>in Chennai courts</span></div>
        <div><b>500+</b><span>cases handled</span></div>
        <div><b>Any Time Zone</b><span>video consultations</span></div>
      </div>
      <ul class="hero-points">
        <?php foreach ($PAGE['points'] as [$b, $rest]): ?><li><span><b><?= e($b) ?></b><?= e($rest) ?></span></li><?php endforeach; ?>
      </ul>
      <div class="ctas">
        <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-wa"><?= icon('wa') ?>WhatsApp Us Now</a>
        <a href="#contact" class="btn btn-gold">Book a Video Consultation</a>
      </div>
      <p class="vc-note"><?= icon('video') ?>Video consultation in your time zone: <?= CONSULT_FEE ?></p>
    </div>
    <div id="contact"><?= lead_form($PAGE['form'], true, $PAGE['service']) ?></div>
  </div>
</section>

<div class="trust-strip">
  <div class="wrap"><?= icon('globe') ?><p><b>Clients in</b> UAE · Saudi Arabia · Kuwait · Qatar · Oman · Bahrain · UK · USA · Canada · Singapore · Malaysia · Australia</p></div>
</div>

<!-- SERVICES OVERVIEW -->
<section id="services" class="svc-overview">
  <div class="wrap">
    <div class="eyebrow">Our Services for NRIs</div>
    <h2 class="sec-title">How We Help, Wherever You Live</h2>
    <p class="sec-sub">Family, property and succession matters in Tamil Nadu, handled end to end by our advocates in Chennai.</p>
    <div class="grid-5 grid-6">
      <a class="pa" href="#divorce"><div class="ic"><?= icon('family') ?></div><h3>Divorce &amp; Family</h3><p>Mutual and contested divorce, maintenance, child custody and NRI marriage issues.</p><span class="more">Divorce &amp; family →</span></a>
      <a class="pa" href="#property"><div class="ic"><?= icon('home') ?></div><h3>Property</h3><p>Verification with photos, documents, disputes, encroachment, tenants, sale and purchase.</p><span class="more">Property →</span></a>
      <a class="pa" href="#poa"><div class="ic"><?= icon('key') ?></div><h3>Power of Attorney</h3><p>Drafting, attestation abroad, use in Tamil Nadu and revoking a misused POA.</p><span class="more">Power of attorney →</span></a>
      <a class="pa" href="#documents"><div class="ic"><?= icon('doc') ?></div><h3>Deeds &amp; Registration</h3><p>Sale, gift, settlement and partition deeds, title checks and registration in Tamil Nadu.</p><span class="more">Deeds &amp; registration →</span></a>
      <a class="pa" href="#heir"><div class="ic"><?= icon('tree') ?></div><h3>Legal Heir &amp; Succession</h3><p>Legal heir and succession certificates, probate, patta transfer and partition.</p><span class="more">Legal heir →</span></a>
      <a class="pa" href="#wills-tax"><div class="ic"><?= icon('receipt') ?></div><h3>Wills &amp; Tax</h3><p>Wills for Indian assets, DTAA, TDS on property sale and repatriation.</p><span class="more">Wills &amp; tax →</span></a>
    </div>
  </div>
</section>

<!-- ONE SECTION PER SERVICE -->
<?php foreach ($sections as $i => $s): ?>
<section class="svc<?= $i % 2 === 0 ? ' alt' : '' ?> svc-detail" id="<?= $s['id'] ?>">
  <div class="wrap">
    <div class="eyebrow"><?= e($s['eyebrow']) ?></div>
    <h2 class="sec-title"><?= e($s['title']) ?></h2>
    <p class="sec-sub"><?= t($s['intro']) ?></p>
    <div class="svc-grid">
      <div class="svc-block">
        <h3>What We Handle</h3>
        <ul class="ticks">
          <?php foreach ($s['items'] as [$b, $rest]): ?><li><b><?= e($b) ?></b>: <?= t($rest) ?></li><?php endforeach; ?>
        </ul>
        <?php if (!empty($s['docs'])): ?><p class="docs-note"><?= t($s['docs']) ?></p><?php endif; ?>
      </div>
      <div class="svc-block">
        <h3>How We Handle It From Abroad</h3>
        <ol class="steps steps-3">
          <?php foreach ($s['steps'] as [$b, $rest]): ?><li><b><?= e($b) ?></b><span><?= t($rest) ?></span></li><?php endforeach; ?>
        </ol>
        <div class="svc-cta">
          <a href="<?= e(wa_link($PAGE_VARIANTS[$s['id']]['wa'] ?? 'a will or tax matter for my assets in India')) ?>" target="_blank" rel="noopener" class="btn btn-wa"><?= icon('wa') ?>WhatsApp Us</a>
          <a href="#contact" class="btn btn-outline" data-service="<?= e($s['cta'][1]) ?>"><?= e($s['cta'][0]) ?></a>
        </div>
      </div>
      <?php if ($s['id'] === 'property'): ?>
      <div class="svc-block" id="verification"><h3>What Your Verification Report Includes</h3>
        <ul class="ticks">
          <li><b>Certified copies</b> of the latest title documents and land records</li>
          <li><b>Ownership history</b>: past transfers, mutation entries and succession</li>
          <li><b>Encumbrance check</b> for loans, liens and claims</li>
          <li><b>On-ground visit</b>: who is occupying the property, and on what terms</li>
          <li><b>Photographs</b> of the property and its current condition</li>
          <li><b>English translations</b> of the key Tamil documents</li>
          <li><b>Market value insight</b> based on current trends</li>
        </ul>
      </div>
      <div class="svc-block"><h3>If We Find a Problem</h3>
        <p>If we discover an illegal transfer, encroachment or misuse of a power of attorney, we tell you immediately and explain your options: cancelling the POA, a police complaint, a suit to cancel the fraudulent deed, or an injunction to stop further sales.</p>
        <p>Many property remedies have strict time limits, so finding problems early matters.</p>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php endforeach; ?>

<!-- PROBLEMS -->
<section class="practice" id="challenges">
  <div class="wrap">
    <div class="eyebrow">Sound Familiar?</div>
    <h2 class="sec-title">Managing Legal Matters in India From Abroad Is Hard</h2>
    <p class="sec-sub">Most NRIs we speak to face the same problems. We were set up to solve exactly these.</p>
    <div class="pain-grid">
      <div class="pain"><?= icon('plane') ?><h3>You can't keep flying down</h3><p>Every visit to a government office, bank or court means leave, flights and lost time.</p></div>
      <div class="pain"><?= icon('users') ?><h3>Relatives can't follow up</h3><p>Cases and paperwork handed to friends or relatives often get delayed or neglected.</p></div>
      <div class="pain"><?= icon('alert') ?><h3>Your property is at risk</h3><p>Vacant or rented property is exposed to encroachment, fraudulent deeds and POA misuse.</p></div>
      <div class="pain"><?= icon('doc') ?><h3>Records you can't read</h3><p>Land records are in Tamil and spread across offices, so it's hard to know where you stand.</p></div>
    </div>
    <div class="benefit-cta">
      <p>We become your legal team on the ground in Tamil Nadu, so you don't have to be here.</p>
      <a href="#contact" class="btn btn-gold">Talk to Us</a>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="process" id="how">
  <div class="wrap">
    <div class="eyebrow">How It Works</div>
    <h2 class="sec-title">Simple, Clear Steps From Anywhere in the World</h2>
    <ol class="steps">
      <li><b>Quick Discussion</b>Message us on WhatsApp or fill in the form. We understand your issue and tell you which documents to send.</li>
      <li><b>Video Consultation</b>A detailed consultation (<?= CONSULT_FEE ?>) where the advocate reviews your documents and gives you a clear legal opinion.</li>
      <li><b>Tailored Quote</b>You get a clear quote for the work, with no hidden charges, before anything starts.</li>
      <li><b>We Act for You</b>Through your POA we visit offices, file applications and appear in court on your behalf.</li>
      <li><b>Regular Updates</b>Updates, scanned documents and orders by WhatsApp and email, plus calls when you need them.</li>
    </ol>
  </div>
</section>

<!-- FOUNDER -->
<section class="about" id="founder">
  <div class="wrap">
    <figure>
      <img src="/assets/img/founder.jpg" alt="Advocate Abirami Radhakrishnan, Founder of Tamil Nadu NRI Legal Services" width="613" height="760" loading="lazy" decoding="async">
      <figcaption>Founder &amp; CEO</figcaption>
    </figure>
    <div>
      <div class="eyebrow">About the Founder</div>
      <h2 class="sec-title">Advocate Abirami Radhakrishnan</h2>
      <p class="founder-quote">Having lived in the USA for over five years, she understands first-hand how hard it is to manage legal matters in India from abroad.</p>
      <p>That personal experience, together with more than a decade of practice before the Madras High Court and Chennai courts, led her to create Tamil Nadu NRI Legal Services: a firm dedicated to giving Indians abroad reliable, tailored legal help in Tamil Nadu.</p>
      <p>She also founded ABI Law Firm in Chennai, and her team of advocates handles property, civil, family and High Court matters from an office directly opposite the Madras High Court.</p>
      <ul class="ticks">
        <li>Lived abroad: understands NRI concerns</li>
        <li>10+ years of litigation</li>
        <li>Madras High Court practice</li>
        <li>Personal attention to every client</li>
      </ul>
      <a href="#contact" class="btn btn-gold">Speak to Our Team</a>
    </div>
  </div>
</section>

<!-- WHY US -->
<section class="benefits" id="why">
  <div class="wrap">
    <div class="eyebrow">Why NRIs Choose Us</div>
    <h2 class="sec-title">Your Trusted Legal Partner in Tamil Nadu</h2>
    <div class="benefit-grid">
      <div class="benefit"><div class="ic"><?= icon('zap') ?></div><h3>Swift Solutions</h3><p>Quick, effective action, because legal problems only grow with time.</p></div>
      <div class="benefit"><div class="ic"><?= icon('receipt') ?></div><h3>Transparent Pricing</h3><p>Clear costs upfront, with no hidden fees.</p></div>
      <div class="benefit"><div class="ic"><?= icon('chat') ?></div><h3>Regular Updates</h3><p>Timely updates on WhatsApp and email, so you're never left wondering.</p></div>
      <div class="benefit"><div class="ic"><?= icon('scale') ?></div><h3>Honest Communication</h3><p>Plain-language explanations of where you stand and what your options are.</p></div>
      <div class="benefit"><div class="ic"><?= icon('video') ?></div><h3>Video Consultations</h3><p>Meet the advocate on video at a time that suits your time zone.</p></div>
      <div class="benefit"><div class="ic"><?= icon('camera') ?></div><h3>Eyes on the Ground</h3><p>Local site visits and photos, so you see what's happening with your property.</p></div>
      <div class="benefit"><div class="ic"><?= icon('globe') ?></div><h3>Court &amp; Out-of-Court</h3><p>From documents and registration to representation in court, all in one place.</p></div>
      <div class="benefit"><div class="ic"><?= icon('lock') ?></div><h3>Strictly Confidential</h3><p>Family and property matters handled with complete discretion.</p></div>
    </div>
  </div>
</section>

<!-- REVIEWS -->
<section class="testimonials" id="reviews">
  <div class="wrap">
    <div class="eyebrow">Client Reviews</div>
    <h2 class="sec-title">What NRI Clients Say</h2>
    <div class="t-grid">
      <figure class="t-card"><div class="stars" aria-hidden="true">★★★★★</div><blockquote>“When our father passed and left us property in Tamil Nadu, we were in the USA. Their team clearly explained the process and guided us every step of the way. They were always professional and responsive. The costs were reasonable for the complex work done, and I've already recommended them to relatives and friends.”</blockquote><figcaption><b>Parthi Subramanian</b><span>USA · Property transfer</span></figcaption></figure>
      <figure class="t-card"><div class="stars" aria-hidden="true">★★★★★</div><blockquote>“As an NRI, finding a trustworthy and straightforward lawyer in India can be incredibly challenging, but Advocate Abirami is a rare find. She listens with great intent and provides a very clear roadmap of how the legal process will unfold.”</blockquote><figcaption><b>Sangeetha S Mani</b><span>NRI client · Google review of ABI Law Firm</span></figcaption></figure>
      <figure class="t-card"><div class="stars" aria-hidden="true">★★★★★</div><blockquote>“The document verification process was easy and trustworthy. As an NRI client, I appreciated how well they understood that I wasn't physically available and handled everything seamlessly.”</blockquote><figcaption><b>Meera A</b><span>NRI client · Google review of ABI Law Firm</span></figcaption></figure>
    </div>
    <p class="t-note">Reviews reflect individual client experiences. Every case is different, and past results do not guarantee a similar outcome.</p>
  </div>
</section>

<!-- FAQ (grouped by service) -->
<section id="faq" class="practice">
  <div class="wrap">
    <div class="eyebrow">FAQs</div>
    <h2 class="sec-title">Questions NRIs Often Ask</h2>
    <div class="faq-list">
      <?php foreach ($faqGroups as $group => $items): ?>
      <h3 class="faq-group"><?= e($group) ?></h3>
      <?php foreach ($items as [$q, $a]): ?><details><summary><?= e($q) ?></summary><p><?= t($a) ?></p></details><?php endforeach; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="cta">
  <div class="wrap">
    <h2>Get Clarity on Your Matter in Tamil Nadu</h2>
    <p>Book a video consultation, wherever you live.</p>
    <div class="btns">
      <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-wa"><?= icon('wa') ?>WhatsApp <?= PHONE_SHOW ?></a>
      <a href="#contact" class="btn btn-dark">Book a Consultation</a>
    </div>
  </div>
</section>

<?php page_footer(); ?>
