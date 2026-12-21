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
  'desc'  => 'Abi Business Legal, the commercial law division of ABI Law Firm, Chennai: company registration and ROC compliance, contracts, real estate & RERA, trademarks, HR & POSH, debt recovery, cheque bounce and business disputes. Monthly legal plans for businesses.',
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
                      'Commercial disputes', 'Commercial litigation', 'Arbitration', 'Writ petitions']],
  ],
];
include __DIR__ . '/inc/header.php';

// [icon, title, "you need this when", [what we do]]
$BL_SERVICES = [
  ['briefcase', 'Company formation &amp; compliance', 'You are starting a company or LLP, or need your yearly MCA filings done on time.',
   ['Private limited, LLP, OPC &amp; partnership', 'Shareholder &amp; founder agreements', 'Annual ROC filings &amp; board minutes']],
  ['doc-check', 'Commercial contracts', 'You are about to sign with a vendor, customer, distributor or partner.',
   ['Vendor, supplier &amp; distribution', 'Franchise, service &amp; SaaS terms', 'NDA, MoU &amp; partnership deeds']],
  ['home', 'Real estate &amp; RERA', 'You are buying, leasing or developing property, or launching a project. <a href="#real-estate">See real estate services</a>',
   ['Title verification &amp; legal opinion', 'Sale, lease &amp; joint development agreements', 'TNRERA registration &amp; compliance']],
  ['user', 'Employment &amp; HR law', 'You are hiring staff, writing policies or dealing with an employee issue.',
   ['Appointment letters &amp; HR policies', 'POSH policy &amp; Internal Committee', 'Employee notices &amp; disputes']],
  ['shield', 'Trademark &amp; brand protection', 'You have a brand name or logo worth protecting, or someone is copying it.',
   ['Trademark search &amp; filing', 'Objection &amp; opposition replies', 'Action against copying']],
  ['wallet', 'Debt recovery &amp; cheque bounce', 'A customer has not paid, or a cheque has bounced.',
   ['Legal demand notices', 'Section 138 cheque bounce cases', 'Recovery suits &amp; settlements']],
  ['scale', 'Business litigation &amp; disputes', 'A contract is broken, money is stuck, or a dispute is heading to court. <a href="#litigation">See litigation services</a>',
   ['Recovery &amp; breach of contract suits', 'Injunctions, writs &amp; NCLT matters', 'Mediation, arbitration &amp; commercial courts']],
  ['handshake', 'Legal retainer for businesses', 'Legal work comes up every month and you want one team on call.',
   ['A dedicated lawyer', 'Contract reviews &amp; notices included', 'Priority response']],
];

// [category, service, deliverables, optional note]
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
  ['litigation', 'Recovery / breach of contract suit', 'Case assessment, pre-litigation mediation, plaint, interim applications and hearings'],
  ['litigation', 'Injunction application', 'Urgent petition for an interim order, argued at the first hearing', 'For a sale, misuse or harm that must be stopped quickly'],
  ['litigation', 'Arbitration petition', 'Interim relief, appointment of an arbitrator, challenge or enforcement of an award'],
  ['litigation', 'Writ petition (High Court)', 'Petition against unfair action by a government authority, with hearings'],
  ['litigation', 'Defending a case against your business', 'Review of the claim, written reply, evidence and hearings'],
];
$BL_TABS = ['all' => 'All', 'company' => 'Company', 'contracts' => 'Contracts', 'property' => 'Real estate', 'hr' => 'HR', 'brand' => 'Trademark', 'recovery' => 'Recovery &amp; disputes', 'litigation' => 'Litigation'];

// Plan comparison: [feature, Essential, Business, Enterprise]  (true = included, false = not included, string = detail)
$BL_COMPARE = [
  ['Legal advice by phone &amp; WhatsApp', true, true, true],
  ['Contract drafts or reviews each month', 'Up to 3', 'Up to 8', 'Bulk'],
  ['Legal notices each month', 'Up to 2', 'Up to 5', 'Bulk'],
  ['Priority scheduling on other services', true, true, true],
  ['Dedicated lawyer for your company', false, true, true],
  ['Annual ROC compliance', false, true, true],
  ['Monthly status report', false, true, true],
  ['Senior lawyer with a support team', false, false, true],
  ['Quarterly legal health check', false, false, true],
  ['On-site visits when needed', false, false, true],
  ['Response', 'Standard', 'Priority', 'Top priority'],
];
$cell = fn($v) => $v === true ? '<span class="yes" aria-label="Included">✓</span>' : ($v === false ? '<span class="no" aria-label="Not included">–</span>' : $v);
?>

<section class="hero hero-inner bl-hero" id="top">
  <div class="wrap">
    <div>
      <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a> <span>/</span> <span aria-current="page">Abi Business Legal</span></nav>
      <div class="eyebrow">Abi Business Legal · Commercial division of <?= SITE_NAME ?></div>
      <h1>Legal support for your business, from <span class="gold">one dedicated team</span></h1>
      <p class="lead">Company setup and compliance, contracts, property, trademarks, HR, recoveries and disputes, handled by one team in Chennai. You get a written scope and timeline before any work starts.</p>
      <div class="ctas">
        <a href="#contact" class="btn btn-gold">Book a Consultation</a>
        <a href="<?= e(wa_link('Hello Abi Business Legal, I need legal help for my business.')) ?>" target="_blank" rel="noopener" class="btn btn-wa"><?= icon('wa') ?>WhatsApp Us</a>
      </div>
      <ul class="bl-promise">
        <li><?= icon('route') ?><span><b>Written scope before we start</b>What we will do, the documents and the timeline</span></li>
        <li><?= icon('user') ?><span><b>One lawyer who knows your file</b>No repeating your story to new people</span></li>
        <li><?= icon('zap') ?><span><b>Prompt replies</b>Priority response for retainer clients</span></li>
        <li><?= icon('lock') ?><span><b>Confidential</b>Advocate–client privilege, NDA on request</span></li>
      </ul>
    </div>
    <div id="contact"><?= lead_form('Corporate & Contracts', 'Talk to Our Business Lawyers', false, true) ?></div>
  </div>
</section>

<nav class="bl-subnav" aria-label="On this page">
  <div class="wrap">
    <a href="#services">Services</a>
    <a href="#real-estate">Real estate</a>
    <a href="#litigation">Litigation</a>
    <a href="#deadlines">Key deadlines</a>
    <a href="#included">What's included</a>
    <a href="#plans">Monthly plans</a>
    <a href="#how">How it works</a>
    <a href="#faq">FAQs</a>
    <a href="#contact" class="bl-subnav-cta">Enquire</a>
  </div>
</nav>

<section class="practice" id="services">
  <div class="wrap">
    <div class="bl-head">
      <div>
        <div class="eyebrow">What we do</div>
        <h2 class="sec-title">Find the help your business needs</h2>
      </div>
      <p class="sec-sub">Eight areas that cover a business from setting up to signing deals, hiring, getting paid and resolving disputes. Each card says when you need it.</p>
    </div>
    <div class="bl-grid">
      <?php foreach ($BL_SERVICES as $i => [$ic, $t, $when, $pts]): ?>
      <article class="pa bl-card">
        <div class="bl-card-top"><div class="ic"><?= icon($ic) ?></div><span class="bl-num"><?= sprintf('%02d', $i + 1) ?></span></div>
        <h3><?= $t ?></h3>
        <p class="bl-when"><b>You need this when</b><?= $when ?></p>
        <ul><?php foreach ($pts as $pt): ?><li><?= $pt ?></li><?php endforeach; ?></ul>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="bl-re" id="real-estate">
  <div class="wrap">
    <div class="bl-re-head">
      <div>
        <div class="eyebrow">Real estate &amp; RERA</div>
        <h2 class="sec-title">Property law for builders, investors and businesses</h2>
        <p class="sec-sub">From the first title check to registration, RERA filings and disputes, one team handles the legal side of your property deals in Chennai and across Tamil Nadu.</p>
      </div>
      <a href="#contact" class="btn btn-gold" data-plan="real estate legal support">Discuss a property matter</a>
    </div>

    <div class="bl-re-grid">
      <article class="bl-re-card">
        <div class="bl-re-ic"><?= icon('court') ?></div>
        <h3>Builders &amp; developers</h3>
        <p>Launch and sell your project on a clean legal footing.</p>
        <ul>
          <li>Land title due diligence before you buy or sign a JDA</li>
          <li>Joint development agreements &amp; landowner POAs</li>
          <li>TNRERA project registration &amp; quarterly updates</li>
          <li>Agreement for sale, sale deed &amp; allotment templates</li>
          <li>Buyer complaints before RERA &amp; consumer forums</li>
        </ul>
      </article>
      <article class="bl-re-card">
        <div class="bl-re-ic"><?= icon('doc-check') ?></div>
        <h3>Investors &amp; buyers</h3>
        <p>Know exactly what you are buying before money changes hands.</p>
        <ul>
          <li>30-year title search &amp; written legal opinion</li>
          <li>EC, patta, approvals &amp; RERA status checks</li>
          <li>Sale agreement &amp; sale deed drafting</li>
          <li>Registration at the Sub-Registrar office</li>
          <li>Patta transfer &amp; mutation after purchase</li>
        </ul>
      </article>
      <article class="bl-re-card">
        <div class="bl-re-ic"><?= icon('key') ?></div>
        <h3>Businesses leasing premises</h3>
        <p>Offices, shops, warehouses and factories, leased on fair terms.</p>
        <ul>
          <li>Commercial lease &amp; leave and licence agreements</li>
          <li>Lock-in, escalation, fit-out &amp; exit clauses reviewed</li>
          <li>Stamp duty &amp; registration of the lease</li>
          <li>Security deposit recovery &amp; eviction matters</li>
          <li>Disputes with landlords, tenants &amp; neighbours</li>
        </ul>
      </article>
    </div>

    <div class="bl-re-facts">
      <div><b>500 sq m or 8 units</b><span>Projects above either limit must register with TNRERA before advertising or selling</span></div>
      <div><b>70%</b><span>of buyers' payments must be kept in a separate project bank account</span></div>
      <div><b>Every quarter</b><span>promoters update project progress on the RERA portal</span></div>
      <div><b>Over 1 year</b><span>leases for more than a year must be registered to be valid</span></div>
    </div>
    <p class="bl-small bl-re-note">Under the Real Estate (Regulation and Development) Act, 2016 and the Registration Act, 1908. We confirm what applies to your project at the consultation.</p>
  </div>
</section>

<section class="bl-lit" id="litigation">
  <div class="wrap">
    <div class="bl-lit-top">
      <div>
        <div class="eyebrow">Business litigation</div>
        <h2 class="sec-title">When a dispute goes to court, we stand with you</h2>
        <p class="sec-sub">Our litigation team represents businesses from the first notice to the final order, and through to enforcement. We always look for a faster settlement first, and go to court prepared when we must.</p>
        <div class="bl-courts">
          <h3>Where we appear</h3>
          <ul>
            <li>Madras High Court</li><li>Commercial Courts, Chennai</li><li>City Civil Courts, Chennai</li><li>NCLT, Chennai</li>
            <li>Debts Recovery Tribunal</li><li>Consumer Commissions</li><li>Arbitral tribunals</li><li>Labour courts &amp; magistrate courts</li>
          </ul>
        </div>
      </div>
      <div class="bl-lit-grid">
        <article><?= icon('wallet') ?><h3>Money &amp; recovery suits</h3><p>Unpaid invoices, loans and dues, with summary suits where the claim is clear.</p></article>
        <article><?= icon('doc-check') ?><h3>Breach of contract</h3><p>Claims for damages, specific performance or termination when a deal falls apart.</p></article>
        <article><?= icon('shield') ?><h3>Urgent injunctions</h3><p>Court orders to stop a sale, misuse of your brand, or action that harms your business.</p></article>
        <article><?= icon('handshake') ?><h3>Partner &amp; shareholder disputes</h3><p>Deadlock, exit, oppression and mismanagement, before the civil court or NCLT.</p></article>
        <article><?= icon('scale') ?><h3>Arbitration petitions</h3><p>Interim relief, appointment of arbitrators, challenges to awards and enforcement.</p></article>
        <article><?= icon('court') ?><h3>Writs &amp; government matters</h3><p>Writ petitions in the High Court against unfair action by authorities, tenders and licensing bodies.</p></article>
        <article><?= icon('alert') ?><h3>Cheque bounce &amp; criminal complaints</h3><p>Section 138 cases, and complaints for cheating or breach of trust.</p></article>
        <article><?= icon('bag') ?><h3>Consumer &amp; employee claims</h3><p>Defending your business against consumer complaints and employee disputes.</p></article>
      </div>
    </div>

    <ol class="bl-lit-steps">
      <li><b>Case assessment</b><span>We review your documents and tell you honestly about your chances, risks and likely timeline.</span></li>
      <li><b>Notice &amp; settlement</b><span>A strong legal notice, negotiation and mediation. Most commercial suits need pre-litigation mediation first.</span></li>
      <li><b>Filing &amp; urgent relief</b><span>Suit, petition or complaint filed, with interim orders asked for at the first hearing when needed.</span></li>
      <li><b>Hearings to enforcement</b><span>We attend every hearing, report to you after each one, and enforce the order or award you win.</span></li>
    </ol>
  </div>
</section>

<section class="bl-deadlines" id="deadlines">
  <div class="wrap">
    <div class="bl-head">
      <div>
        <div class="eyebrow">Key deadlines</div>
        <h2 class="sec-title">Dates every business should know</h2>
      </div>
      <p class="sec-sub">Missing these leads to penalties or a lost case. We track them for our retainer clients.</p>
    </div>
    <div class="bl-dl-grid">
      <div class="bl-dl-card bl-dl-urgent">
        <div class="bl-dl-tag"><?= icon('clock') ?>Cheque bounce · Section 138, NI Act</div>
        <ol class="bl-dates">
          <li><b>30 days</b><span>to send the demand notice, from the day you receive the bank's return memo</span></li>
          <li><b>15 days</b><span>for the drawer to pay, after receiving your notice</span></li>
          <li><b>1 month</b><span>to file the complaint in court, after those 15 days end</span></li>
        </ol>
        <p>Miss one and the criminal case can be lost. Send us the cheque and the return memo as soon as you have them.</p>
      </div>
      <div class="bl-dl-card">
        <div class="bl-dl-tag"><?= icon('briefcase') ?>Annual company &amp; LLP filings</div>
        <table class="bl-cal">
          <tbody>
            <tr><th scope="row">AGM (companies)</th><td>By 30 September</td></tr>
            <tr><th scope="row">Financial statements (AOC-4)</th><td>Within 30 days of the AGM</td></tr>
            <tr><th scope="row">Annual return (MGT-7)</th><td>Within 60 days of the AGM</td></tr>
            <tr><th scope="row">LLP annual return (Form 11)</th><td>By 30 May</td></tr>
            <tr><th scope="row">LLP accounts (Form 8)</th><td>By 30 October</td></tr>
          </tbody>
        </table>
        <p class="bl-small">For a financial year ending 31 March. Late filing attracts additional fees for each day of delay.</p>
      </div>
    </div>
  </div>
</section>

<section class="bl-included" id="included">
  <div class="wrap">
    <div class="bl-head">
      <div>
        <div class="eyebrow">Services in detail</div>
        <h2 class="sec-title">What's included</h2>
      </div>
      <p class="sec-sub">The deliverables for our most common services. We confirm the exact scope and timeline for your matter in writing before we start.</p>
    </div>
    <div class="bl-tabs" role="group" aria-label="Filter services">
      <?php foreach ($BL_TABS as $k => $label): ?><button type="button" class="bl-tab<?= $k === 'all' ? ' active' : '' ?>" data-f="<?= $k ?>" aria-pressed="<?= $k === 'all' ? 'true' : 'false' ?>"><?= $label ?></button><?php endforeach; ?>
    </div>
    <div class="bl-table-wrap">
      <table class="bl-table">
        <thead><tr><th scope="col">Service</th><th scope="col">Deliverables</th></tr></thead>
        <tbody>
          <?php foreach ($BL_INCLUDED as $row): ?>
          <tr data-c="<?= $row[0] ?>"><td><?= $row[1] ?></td><td><?= $row[2] ?><?php if (!empty($row[3])): ?><small><?= $row[3] ?></small><?php endif; ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="practice" id="plans">
  <div class="wrap">
    <div class="bl-center">
      <div class="eyebrow">Ways to work with us</div>
      <h2 class="sec-title">One matter, or a monthly legal team</h2>
      <p class="sec-sub">Choose a single piece of work, or a monthly plan if legal work comes up regularly. Either way, you receive a clear quote after a short consultation.</p>
    </div>

    <div class="bl-modes">
      <div><h3><?= icon('doc-check') ?>One-time matter</h3><p>A contract, a registration, a notice or a case. Fixed scope, written timeline, updates until it is done.</p><span>Best for occasional legal needs</span></div>
      <div><h3><?= icon('handshake') ?>Monthly legal plan</h3><p>A dedicated lawyer and a set amount of work every month, with priority response and compliance tracking.</p><span>Best for regular contracts, notices and filings</span></div>
    </div>

    <div class="bl-plans">
      <div class="bl-plan">
        <h3>Essential</h3>
        <div class="for">Small businesses and startups</div>
        <ul>
          <li>Legal advice by phone &amp; WhatsApp</li>
          <li>Up to 3 contract reviews a month</li>
          <li>Up to 2 legal notices a month</li>
          <li>Priority scheduling on other services</li>
        </ul>
        <a class="btn btn-outline" href="#contact" data-plan="Essential plan">Ask about Essential</a>
      </div>
      <div class="bl-plan pop">
        <span class="bl-badge">Recommended for growing businesses</span>
        <h3>Business</h3>
        <div class="for">Growing companies, builders &amp; traders</div>
        <ul>
          <li>Everything in Essential</li>
          <li>A dedicated lawyer for your company</li>
          <li>Up to 8 contract drafts or reviews a month</li>
          <li>Up to 5 legal notices a month</li>
          <li>Annual ROC compliance included</li>
          <li>Monthly status report on all matters</li>
        </ul>
        <a class="btn btn-gold" href="#contact" data-plan="Business plan">Ask about Business</a>
      </div>
      <div class="bl-plan">
        <h3>Enterprise</h3>
        <div class="for">High-volume and multi-location businesses</div>
        <ul>
          <li>Everything in Business</li>
          <li>Bulk contracts, notices &amp; recoveries</li>
          <li>A senior lawyer with a support team</li>
          <li>Quarterly legal health check</li>
          <li>On-site visits when needed</li>
        </ul>
        <a class="btn btn-outline" href="#contact" data-plan="Enterprise plan">Talk to us</a>
      </div>
    </div>

    <details class="bl-compare">
      <summary>Compare the plans side by side</summary>
      <div class="bl-table-wrap">
        <table class="bl-table bl-matrix">
          <thead><tr><th scope="col">What you get</th><th scope="col">Essential</th><th scope="col">Business</th><th scope="col">Enterprise</th></tr></thead>
          <tbody>
            <?php foreach ($BL_COMPARE as [$f, $a, $b, $c]): ?><tr><td><?= $f ?></td><td><?= $cell($a) ?></td><td><?= $cell($b) ?></td><td><?= $cell($c) ?></td></tr><?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </details>
  </div>
</section>

<section class="process bl-why" id="how">
  <div class="wrap">
    <div class="eyebrow">How it works</div>
    <h2 class="sec-title">From first message to finished work</h2>
    <?= steps([
      ['Tell us what you need', 'WhatsApp, call or fill in the form. Share documents if you have them.'],
      ['Consultation', 'A lawyer understands your requirement and explains your options.'],
      ['Written scope &amp; quote', 'What we will do, the documents needed and the timeline, confirmed in writing.'],
      ['Work done &amp; delivered', 'Regular updates until it is finished, and we stay available for questions afterwards.'],
    ]) ?>
    <div class="bl-why-grid">
      <div><?= icon('user') ?><h3>Dedicated lawyer</h3><p>One lawyer who knows your business, your contracts and your history.</p></div>
      <div><?= icon('register') ?><h3>Bulk handling</h3><p>Many contracts, notices or property files at once, with one point of contact.</p></div>
      <div><?= icon('doc-check') ?><h3>Your own templates</h3><p>We build your contract and notice templates, so repeat work is faster.</p></div>
      <div><?= icon('chat') ?><h3>Plain language</h3><p>What a clause or a case means for your business, without legal jargon.</p></div>
      <div><?= icon('court') ?><h3>Full firm behind you</h3><p>ABI Law Firm's litigation team steps in when a matter goes to court.</p></div>
      <div><?= icon('lock') ?><h3>Confidential</h3><p>Your documents stay private, and we sign an NDA on request.</p></div>
    </div>
  </div>
</section>

<section class="practice bl-industries">
  <div class="wrap bl-two">
    <div>
      <div class="eyebrow">Who we work with</div>
      <h2 class="sec-title">Industries we serve</h2>
      <div class="bl-chips">
        <?php foreach (['Startups &amp; SMEs', 'Private limited companies &amp; LLPs', 'Builders, developers &amp; brokers', 'Property investors &amp; landowners', 'Manufacturers &amp; traders',
          'Retail &amp; franchise', 'IT &amp; service companies', 'Hospitals, clinics &amp; schools', 'Restaurants &amp; hospitality',
          'Logistics &amp; transport', 'Banks, NBFCs &amp; lenders', 'NRI business owners'] as $c): ?><span><?= $c ?></span><?php endforeach; ?>
      </div>
      <h3 class="bl-gloss-title">Legal terms, in plain words</h3>
      <dl class="bl-gloss">
        <div><dt>ROC</dt><dd>Registrar of Companies, where companies and LLPs file their yearly returns.</dd></div>
        <div><dt>MoA &amp; AoA</dt><dd>A company's founding documents: what it does, and how it is run.</dd></div>
        <div><dt>POSH</dt><dd>The law on preventing sexual harassment at work. Employers with 10 or more staff must set up an Internal Committee.</dd></div>
        <div><dt>TNRERA</dt><dd>Tamil Nadu's real estate regulator. Most projects and agents must register with it.</dd></div>
      </dl>
    </div>
    <div class="bl-docs">
      <h3>Have these ready for a faster response</h3>
      <?= ticks(['Company name and type (Pvt Ltd, LLP, partnership or proprietorship)', 'Any existing contract, notice or document involved',
        'For property: the address and the title documents you have', 'For a bounced cheque: the cheque and the bank\'s return memo', 'Your deadline, if there is one']) ?>
      <div class="bl-contact">
        <a href="tel:<?= PHONE ?>"><?= icon('phone') ?><?= PHONE_SHOW ?></a>
        <a href="mailto:<?= EMAIL ?>"><?= icon('mail') ?><?= EMAIL ?></a>
        <span><?= icon('clock') ?><?= HOURS ?></span>
        <a href="<?= e(MAPS_URL) ?>" target="_blank" rel="noopener"><?= icon('pin') ?><?= e(ADDRESS) ?></a>
      </div>
      <?= office_map('map-bl') ?>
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
      ['Do you handle court cases for businesses?', 'Yes. Our litigation team represents businesses before the Madras High Court, the Commercial Courts and City Civil Courts in Chennai, NCLT, the Debts Recovery Tribunal, Consumer Commissions and arbitral tribunals. We try for a settlement first and go to court prepared when we must.'],
      ['Do commercial disputes have to go to mediation before a suit?', 'In most cases, yes. Under Section 12A of the Commercial Courts Act, 2015, a commercial suit that does not ask for urgent interim relief must first go through pre-institution mediation. When urgent relief is needed, we file directly and ask the court for it.'],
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
    document.querySelectorAll('.bl-included tbody tr').forEach(function (r) {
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
