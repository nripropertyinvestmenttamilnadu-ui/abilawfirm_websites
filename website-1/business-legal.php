<?php
/**
 * Abi Business Legal: the commercial & corporate law division of ABI Law Firm.
 * Page: /business-legal. Built from the team's draft (Dec 2026), fitted into the site's layout and form.
 * No fee amounts anywhere (firm rule). The enquiry form uses the site's CRM form with "Corporate & Contracts"
 * preselected, because the CRM "Ad name" must match an existing option.
 */
require __DIR__ . '/inc/bootstrap.php';
$page = [
  'title' => 'Abi Business Legal | Commercial & Corporate Lawyers in Chennai | ' . SITE_NAME,
  'desc'  => 'Abi Business Legal, the commercial law division of ABI Law Firm, Chennai: company registration, contracts, real estate & RERA, trademarks, HR, debt recovery, cheque bounce and business disputes. Monthly legal plans for businesses.',
  'path'  => '/business-legal',
  'nav'   => 'business',
  'schema' => [
    breadcrumb_schema(['Home' => '/', 'Abi Business Legal' => '/business-legal']),
    ['@context' => 'https://schema.org', '@type' => 'LegalService', '@id' => SITE_URL . '/business-legal#division',
     'name' => 'Abi Business Legal', 'alternateName' => 'Abi Business Legal – ABI Law Firm',
     'url' => SITE_URL . '/business-legal', 'telephone' => PHONE, 'email' => EMAIL,
     'description' => 'Commercial and corporate legal services division of ABI Law Firm, Chennai.',
     'areaServed' => ['Chennai', 'Tamil Nadu', 'India'],
     'address' => ['@type' => 'PostalAddress', 'streetAddress' => '1st Floor, 105/51, Armenian Street, George Town',
                   'addressLocality' => 'Chennai', 'addressRegion' => 'Tamil Nadu', 'postalCode' => '600001', 'addressCountry' => 'IN'],
     'parentOrganization' => ['@id' => SITE_URL . '/#firm'],
     'knowsAbout' => ['Company incorporation', 'Corporate compliance', 'Commercial contracts', 'Real estate law', 'RERA compliance',
                      'Employment law', 'POSH compliance', 'Trademark registration', 'Debt recovery', 'Cheque bounce cases',
                      'Commercial disputes', 'Arbitration']],
  ],
];
include __DIR__ . '/inc/header.php';

$BL_SERVICES = [
  ['briefcase', 'Company formation &amp; compliance', 'Start right and stay compliant with the MCA every year.',
   ['Private limited, LLP, OPC &amp; partnership', 'Shareholder &amp; founder agreements', 'Annual ROC filings &amp; board minutes']],
  ['doc-check', 'Commercial contracts', 'Clear contracts that protect your money and limit your risk.',
   ['Vendor, supplier &amp; distribution', 'Franchise, service &amp; SaaS terms', 'NDA, MoU &amp; partnership deeds']],
  ['home', 'Real estate &amp; RERA', 'For builders, brokers, investors and businesses buying or leasing property.',
   ['Title verification &amp; legal opinion', 'Sale, lease &amp; joint development agreements', 'TNRERA registration &amp; compliance']],
  ['user', 'Employment &amp; HR law', 'Hire, manage and part with staff without legal trouble.',
   ['Appointment letters &amp; HR policies', 'POSH policy &amp; Internal Committee', 'Employee notices &amp; disputes']],
  ['shield', 'Trademark &amp; brand protection', 'Secure your brand name and logo before someone else does.',
   ['Trademark search &amp; filing', 'Objection &amp; opposition replies', 'Action against copying']],
  ['wallet', 'Debt recovery &amp; cheque bounce', 'Unpaid invoices and bounced cheques followed up legally.',
   ['Legal demand notices', 'Section 138 cheque bounce cases', 'Recovery suits &amp; settlements']],
  ['scale', 'Commercial disputes &amp; arbitration', 'Resolve disputes quickly, preferably out of court.',
   ['Breach of contract', 'Partner &amp; shareholder disputes', 'Mediation, arbitration &amp; commercial courts']],
  ['handshake', 'Legal retainer for businesses', 'Your own legal team on call, every month.',
   ['A dedicated lawyer', 'Contract reviews &amp; notices included', 'Priority response']],
];

// [category, service, what you get, optional note]
$BL_INCLUDED = [
  ['company', 'Private limited company registration', 'Name approval, certificate of incorporation, PAN, TAN, MoA &amp; AoA'],
  ['company', 'LLP registration', 'Name approval, incorporation and filing of the LLP agreement'],
  ['company', 'Annual ROC compliance', 'Annual return, financial statement filing, board &amp; AGM minutes'],
  ['company', 'Shareholder / founder agreement', 'Drafting, one review round and a final copy ready to sign'],
  ['contracts', 'Contract drafting', 'Vendor, service, distribution, franchise or similar contract, with two revision rounds'],
  ['contracts', 'Contract review', 'Risk notes, suggested changes and a short call to explain them'],
  ['contracts', 'NDA / MoU', 'Standard or custom agreement'],
  ['property', 'Title verification &amp; legal opinion', 'Document scrutiny, EC check and a written legal opinion', 'Time depends on how many parent documents there are'],
  ['property', 'Sale / lease / JV agreement', 'Drafting, negotiation support and a final copy for registration'],
  ['property', 'TNRERA project registration', 'Document preparation, online filing and follow-up until approval'],
  ['property', 'RERA agent registration', 'Application, documents and follow-up'],
  ['hr', 'Appointment letter &amp; HR policy set', 'Offer and appointment templates, leave and conduct policies'],
  ['hr', 'POSH compliance setup', 'POSH policy, Internal Committee constitution and a staff awareness session'],
  ['brand', 'Trademark search &amp; filing', 'Availability search, filing in one class and your application number'],
  ['brand', 'Trademark objection reply', 'A drafted reply to the examination report'],
  ['recovery', 'Legal notice (recovery / breach)', 'Drafted and sent by registered post and email'],
  ['recovery', 'Cheque bounce (Section 138) case', 'Statutory notice, complaint filing and court appearances', 'Strict legal deadlines apply, so contact us quickly'],
  ['recovery', 'Commercial dispute / arbitration', 'Case review, strategy, notices, then mediation, arbitration or court'],
];
$BL_TABS = ['all' => 'All', 'company' => 'Company', 'contracts' => 'Contracts', 'property' => 'Real estate', 'hr' => 'HR', 'brand' => 'Trademark', 'recovery' => 'Recovery &amp; disputes'];
?>

<section class="hero hero-inner bl-hero" id="top">
  <div class="wrap">
    <div>
      <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a> <span>/</span> <span aria-current="page">Abi Business Legal</span></nav>
      <div class="eyebrow">Abi Business Legal · A division of <?= SITE_NAME ?></div>
      <h1>One trusted legal team for <span class="gold">every part of your business</span></h1>
      <p class="lead">Company setup, contracts, property, trademarks, HR, recoveries and disputes, handled by one team at ABI Law Firm, opposite the Madras High Court. Before we start, you get a clear plan of what we will do and when it will be done.</p>
      <div class="ctas">
        <a href="#contact" class="btn btn-gold">Book a Consultation</a>
        <a href="<?= e(wa_link('Hello Abi Business Legal, I need legal help for my business.')) ?>" target="_blank" rel="noopener" class="btn btn-wa"><?= icon('wa') ?>WhatsApp Us</a>
      </div>
      <ul class="bl-promise">
        <li><?= icon('route') ?><span><b>A clear plan before we start</b>Scope, documents and timeline, explained upfront</span></li>
        <li><?= icon('user') ?><span><b>One lawyer who knows your file</b>No repeating your story to new people</span></li>
        <li><?= icon('zap') ?><span><b>Prompt replies</b>Priority response for retainer clients</span></li>
        <li><?= icon('chat') ?><span><b>Updates at every stage</b>On WhatsApp or email, as you prefer</span></li>
      </ul>
    </div>
    <div id="contact"><?= lead_form('Corporate & Contracts', 'Talk to Our Business Lawyers', false, true) ?></div>
  </div>
</section>

<div class="stats">
  <div class="wrap">
    <div><b>8</b><span>Business practice areas</span></div>
    <div><b>10+ Years</b><span>Practice in Chennai courts</span></div>
    <div><b>Monthly</b><span>Legal plans for businesses</span></div>
    <div><b>Online</b><span>or in person, across Tamil Nadu</span></div>
  </div>
</div>

<section class="practice" id="services">
  <div class="wrap">
    <div class="eyebrow">What we do</div>
    <h2 class="sec-title">Commercial legal services</h2>
    <p class="sec-sub">Every stage of running a business: setting up, signing deals, hiring, growing and protecting what you have built.</p>
    <div class="bl-grid">
      <?php foreach ($BL_SERVICES as [$ic, $t, $p, $pts]): ?>
      <article class="pa bl-card">
        <div class="ic"><?= icon($ic) ?></div>
        <h3><?= $t ?></h3>
        <p><?= $p ?></p>
        <ul><?php foreach ($pts as $pt): ?><li><?= $pt ?></li><?php endforeach; ?></ul>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="bl-alert-sec">
  <div class="wrap">
    <div class="bl-alert">
      <div class="bl-alert-ic"><?= icon('clock') ?></div>
      <div>
        <div class="eyebrow">Cheque bounced? Time matters</div>
        <h2>The Section 138 deadlines you cannot miss</h2>
        <ol class="bl-dates">
          <li><b>30 days</b><span>to send the demand notice, from the day you receive the bank's return memo</span></li>
          <li><b>15 days</b><span>for the drawer to pay, after receiving your notice</span></li>
          <li><b>1 month</b><span>to file the complaint in court, after those 15 days end</span></li>
        </ol>
        <p>Under Section 138 of the Negotiable Instruments Act, 1881, missing a deadline can end your criminal case. Send us the cheque and the return memo as soon as you have them.</p>
      </div>
    </div>
  </div>
</section>

<section class="bl-included" id="included">
  <div class="wrap">
    <div class="eyebrow">Services in detail</div>
    <h2 class="sec-title">What's included</h2>
    <p class="sec-sub">What you get with our most common services. We confirm the exact scope and timeline for your matter in writing before we start.</p>
    <div class="bl-tabs" role="tablist" aria-label="Filter services">
      <?php foreach ($BL_TABS as $k => $label): ?><button type="button" class="bl-tab<?= $k === 'all' ? ' active' : '' ?>" data-f="<?= $k ?>" aria-pressed="<?= $k === 'all' ? 'true' : 'false' ?>"><?= $label ?></button><?php endforeach; ?>
    </div>
    <div class="bl-table-wrap">
      <table class="bl-table">
        <thead><tr><th scope="col">Service</th><th scope="col">What you get</th></tr></thead>
        <tbody>
          <?php foreach ($BL_INCLUDED as $row): ?>
          <tr data-c="<?= $row[0] ?>"><td><?= $row[1] ?></td><td><?= $row[2] ?><?php if (!empty($row[3])): ?><small><?= $row[3] ?></small><?php endif; ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p class="bl-note">Retainer clients get priority scheduling on all of these services.</p>
  </div>
</section>

<section class="practice" id="plans">
  <div class="wrap">
    <div class="bl-center">
      <div class="eyebrow">For businesses with regular legal work</div>
      <h2 class="sec-title">Monthly legal plans</h2>
      <p class="sec-sub">A dedicated legal team for businesses that need help with contracts, notices and compliance every month. You receive a clear quote for your plan after a short consultation.</p>
    </div>
    <div class="bl-plans">
      <div class="bl-plan">
        <h3>Essential</h3>
        <div class="for">For small businesses and startups</div>
        <ul>
          <li>Legal advice by phone &amp; WhatsApp</li>
          <li>Up to 3 contract reviews a month</li>
          <li>Up to 2 legal notices a month</li>
          <li>Priority scheduling on all other services</li>
        </ul>
        <div class="resp"><b>Support:</b> standard response</div>
        <a class="btn btn-outline" href="#contact" data-plan="Essential plan">Ask about Essential</a>
      </div>
      <div class="bl-plan pop">
        <span class="bl-badge">Recommended for growing businesses</span>
        <h3>Business</h3>
        <div class="for">For growing companies, builders &amp; traders</div>
        <ul>
          <li>Everything in Essential</li>
          <li>A dedicated lawyer for your company</li>
          <li>Up to 8 contract drafts or reviews a month</li>
          <li>Up to 5 legal notices a month</li>
          <li>Annual ROC compliance included</li>
          <li>Monthly status report on all matters</li>
        </ul>
        <div class="resp"><b>Support:</b> priority response</div>
        <a class="btn btn-gold" href="#contact" data-plan="Business plan">Ask about Business</a>
      </div>
      <div class="bl-plan">
        <h3>Enterprise</h3>
        <div class="for">For high-volume and multi-location businesses</div>
        <ul>
          <li>Everything in Business</li>
          <li>Bulk contracts, notices &amp; recoveries</li>
          <li>A senior lawyer with a support team</li>
          <li>Quarterly legal health check</li>
          <li>On-site visits when needed</li>
          <li>Priority handling of litigation</li>
        </ul>
        <div class="resp"><b>Support:</b> top-priority response</div>
        <a class="btn btn-outline" href="#contact" data-plan="Enterprise plan">Talk to us</a>
      </div>
    </div>
  </div>
</section>

<section class="process bl-why">
  <div class="wrap">
    <div class="eyebrow">Built for businesses</div>
    <h2 class="sec-title">A legal partner, not just a lawyer</h2>
    <p class="sec-sub">When legal work comes in every month, you need speed, consistency and a team that knows your business.</p>
    <div class="bl-why-grid">
      <div><?= icon('user') ?><h3>Dedicated lawyer</h3><p>One lawyer who knows your business, your contracts and your history.</p></div>
      <div><?= icon('register') ?><h3>Bulk handling</h3><p>Many contracts, notices or property files at once, with one point of contact.</p></div>
      <div><?= icon('doc-check') ?><h3>Your own templates</h3><p>We build your contract and notice templates, so repeat work is faster.</p></div>
      <div><?= icon('chat') ?><h3>Simple language</h3><p>What a clause or a case means for your business, without legal jargon.</p></div>
      <div><?= icon('court') ?><h3>Full firm behind you</h3><p>ABI Law Firm's litigation team steps in when a matter goes to court.</p></div>
      <div><?= icon('lock') ?><h3>Confidential</h3><p>Your documents stay private, and we sign an NDA on request.</p></div>
    </div>
  </div>
</section>

<section class="bl-process">
  <div class="wrap">
    <div class="eyebrow">How it works</div>
    <h2 class="sec-title">From first message to finished work</h2>
    <?= steps([
      ['Tell us what you need', 'WhatsApp, call or fill in the form. Share documents if you have them.'],
      ['Consultation', 'A lawyer understands your requirement and explains your options.'],
      ['A clear plan', 'Scope of work, documents needed and timeline, confirmed in writing.'],
      ['Work done &amp; delivered', 'Regular updates until it is finished, and we stay available for questions afterwards.'],
    ]) ?>
  </div>
</section>

<section class="practice bl-industries">
  <div class="wrap bl-two">
    <div>
      <div class="eyebrow">Who we work with</div>
      <h2 class="sec-title">Industries we serve</h2>
      <div class="bl-chips">
        <?php foreach (['Startups &amp; SMEs', 'Private limited companies &amp; LLPs', 'Builders, developers &amp; brokers', 'Manufacturers &amp; traders',
          'Retail &amp; franchise', 'IT &amp; service companies', 'Hospitals, clinics &amp; schools', 'Restaurants &amp; hospitality',
          'Logistics &amp; transport', 'Banks, NBFCs &amp; lenders', 'NRI business owners'] as $c): ?><span><?= $c ?></span><?php endforeach; ?>
      </div>
    </div>
    <div class="bl-docs">
      <h3>Have these ready for a faster response</h3>
      <?= ticks(['Company name and type (Pvt Ltd, LLP, partnership or proprietorship)', 'Any existing contract, notice or document involved',
        'For property: the address and the title documents you have', 'For a bounced cheque: the cheque and the bank\'s return memo', 'Your deadline, if there is one']) ?>
      <div class="bl-contact">
        <a href="tel:<?= PHONE ?>"><?= icon('phone') ?><?= PHONE_SHOW ?></a>
        <a href="mailto:<?= EMAIL ?>"><?= icon('mail') ?><?= EMAIL ?></a>
        <span><?= icon('clock') ?><?= HOURS ?></span>
        <span><?= icon('pin') ?>George Town, Chennai · <?= ADDRESS_NOTE ?></span>
      </div>
    </div>
  </div>
</section>

<section class="svc alt" id="faq">
  <div class="wrap">
    <div class="eyebrow">FAQs</div>
    <h2 class="sec-title">Questions from businesses</h2>
    <?= faq([
      ['Is Abi Business Legal part of ABI Law Firm?', 'Yes. Abi Business Legal is the commercial law division of ABI Law Firm, Chennai, led by Advocate Abirami Radhakrishnan. The same team of lawyers handles your work.'],
      ['Will I know the scope and timeline before work starts?', 'Yes. Before we begin, we confirm the scope, the documents needed and the expected timeline in writing, with a clear quote.'],
      ['Do you offer monthly legal retainers?', 'Yes. Businesses with regular legal work can choose a monthly plan with a dedicated lawyer and priority support. The plan is tailored after a short consultation.'],
      ['What should I do when a customer\'s cheque bounces?', 'Act quickly. Under Section 138 of the Negotiable Instruments Act, the demand notice must be sent within 30 days of receiving the bank\'s return memo. If the amount is not paid within 15 days of the notice, the complaint must be filed within the following month.'],
      ['Do you work with clients outside Chennai?', 'Yes. We work with businesses across Tamil Nadu and with NRI business owners abroad. Most work can be done online, with meetings by video call.'],
      ['What if a timeline is delayed?', 'Some steps depend on government portals or courts. If anything is delayed, we tell you straight away with the reason and a revised date.'],
      ['Can you handle a large number of contracts or notices?', 'Yes. Our Business and Enterprise plans are built for regular, high-volume work, with standard templates and a dedicated team.'],
      ['Is my information kept confidential?', 'Yes. Everything you share is protected by advocate–client confidentiality, and we can sign an NDA if you need one.'],
    ]) ?>
  </div>
</section>

<?= related_services(['corporate-commercial', 'money-recovery-banking', 'arbitration-mediation'], 'Related Practice Areas') ?>
<?= cta_band('Talk to Abi Business Legal Today', 'Tell us what your business needs and a lawyer will call you back.') ?>

<script>
// "What's included" filter and plan buttons (pre-fill the enquiry message)
document.querySelectorAll('.bl-tab').forEach(function (t) {
  t.addEventListener('click', function () {
    document.querySelectorAll('.bl-tab').forEach(function (x) { x.classList.remove('active'); x.setAttribute('aria-pressed', 'false'); });
    t.classList.add('active'); t.setAttribute('aria-pressed', 'true');
    var f = t.getAttribute('data-f');
    document.querySelectorAll('.bl-table tbody tr').forEach(function (r) {
      r.hidden = !(f === 'all' || r.getAttribute('data-c') === f);
    });
  });
});
document.querySelectorAll('[data-plan]').forEach(function (b) {
  b.addEventListener('click', function () {
    var m = document.querySelector('#contact textarea[name="message"]');
    if (m && !m.value) m.value = 'I would like to know more about the ' + b.getAttribute('data-plan') + '.';
  });
});
</script>

<?php include __DIR__ . '/inc/footer.php'; ?>
